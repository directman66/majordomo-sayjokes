<?php
/**
* @package project
* @author Wizard <sergejey@gmail.com>
* @copyright http://smartliving.ru (c)
* @version 0.7 (rzhunemogu.ru API, long text splitting)
*/
class sayjokes extends module {

    const API_URL = 'https://rzhunemogu.ru/api/randjson?CType=';
    const RSS_URL = 'https://www.anekdot.ru/rss/';
    const FETCH_ATTEMPTS = 3;
    // must stay well below the 45 s getURL() timeout of cycle_scheduler
    const FETCH_BUDGET = 20;
    const JOB_TITLE = 'sayjokes_say';
    const JOB_EXPIRE = 60;
    // heartbeat is written every 5 s, a running job delays it up to FETCH_BUDGET + speech
    const SCHEDULER_TIMEOUT = 60;
    // gives the TTS of the previous fragment a head start to keep the order
    const CHUNK_PAUSE_MS = 1000;
    // no pauses after this, so the job still answers within the scheduler timeout
    const SPEAK_BUDGET = 15;

    var $last_errno = 0;
    var $deadline = 0;

    function __construct() {
        $this->name = "sayjokes";
        $this->loadLanguage();
        $this->title = $this->lang('TITLE', $this->name);
        $this->module_category = "<#LANG_SECTION_APPLICATIONS#>";
        $this->checkInstalled();
    }

    function loadLanguage() {
        if (defined('SETTINGS_SITE_LANGUAGE') && file_exists(ROOT . 'languages/' . $this->name . '_' . SETTINGS_SITE_LANGUAGE . '.php')) {
            include_once(ROOT . 'languages/' . $this->name . '_' . SETTINGS_SITE_LANGUAGE . '.php');
        }
        if (file_exists(ROOT . 'languages/' . $this->name . '_default.php')) {
            include_once(ROOT . 'languages/' . $this->name . '_default.php');
        }
    }

    function lang($key, $default = '') {
        $const = 'LANG_SAYJOKES_' . $key;
        return defined($const) ? constant($const) : $default;
    }

    function saveParams($data = 0) {
        $p = array();
        if (isset($this->id)) $p["id"] = $this->id;
        if (isset($this->view_mode)) $p["view_mode"] = $this->view_mode;
        if (isset($this->edit_mode)) $p["edit_mode"] = $this->edit_mode;
        if (isset($this->tab)) $p["tab"] = $this->tab;
        return parent::saveParams($p);
    }

    function getParams() {
        global $id, $mode, $view_mode, $edit_mode, $tab;
        if (isset($id)) $this->id = $id;
        if (isset($mode)) $this->mode = $mode;
        if (isset($view_mode)) $this->view_mode = $view_mode;
        if (isset($edit_mode)) $this->edit_mode = $edit_mode;
        if (isset($tab)) $this->tab = $tab;
    }

    function run() {
        if ($this->view_mode == 'say') {
            $ctype = isset($this->id) ? intval($this->id) : 1;
            $this->queueJoke($ctype);
            // explicit empty view_mode, otherwise saved params repeat the joke
            $this->redirect("?view_mode=&id=&tab=");
        }

        $out = array();
        if ($this->action == 'admin') {
            $this->admin($out);
        } else {
            $this->usual($out);
        }
        if (isset($this->owner->action)) $out['PARENT_ACTION'] = $this->owner->action;
        if (isset($this->owner->name)) $out['PARENT_NAME'] = $this->owner->name;

        $out['VIEW_MODE'] = $this->view_mode;
        $out['EDIT_MODE'] = $this->edit_mode;
        $out['MODE'] = $this->mode;
        $out['ACTION'] = $this->action;
        $out['TAB'] = $this->tab;
        $this->data = $out;

        $p = new parser(DIR_TEMPLATES . $this->name . "/" . $this->name . ".html", $this->data, $this);
        $this->result = $p->result;
    }

    function getSettings() {
        $this->getConfig();
        if (!is_array($this->config)) $this->config = array();
        $defaults = array(
            'SOURCE' => 'auto',
            'CHUNK_LEN' => 250,
            'MAX_LEN' => 1500,
            'SAY_LEVEL' => 3,
        );
        foreach ($defaults as $key => $value) {
            if (!isset($this->config[$key]) || $this->config[$key] === '') {
                $this->config[$key] = $value;
            }
        }
        return $this->config;
    }

    function admin(&$out) {
        $cfg = $this->getSettings();

        if ($this->action == 'admin' && $this->view_mode == 'update_settings') {
            $source = gr('source');
            $this->config['SOURCE'] = in_array($source, array('auto', 'rzhunemogu', 'anekdot')) ? $source : 'auto';
            $this->config['CHUNK_LEN'] = max(0, gr('chunk_len', 'int'));
            $this->config['MAX_LEN'] = max(0, gr('max_len', 'int'));
            $this->config['SAY_LEVEL'] = max(0, gr('say_level', 'int'));
            $this->saveConfig();
            $this->redirect("?view_mode=&tab=settings&ok=1");
        }

        $out['SOURCE'] = $cfg['SOURCE'];
        $out['CHUNK_LEN'] = (int)$cfg['CHUNK_LEN'];
        $out['MAX_LEN'] = (int)$cfg['MAX_LEN'];
        $out['SAY_LEVEL'] = (int)$cfg['SAY_LEVEL'];
        if (gr('ok')) $out['OK'] = 1;
    }

    function fetchUrl($url) {
        $res = $this->curlGet($url, true);
        if ($res === false && in_array($this->last_errno, array(51, 60, 77)) && !$this->budgetExceeded()) {
            // old CA bundles on some installs: retry without peer verification
            DebMes("SSL verify failed for $url, retrying without verification", $this->name);
            $res = $this->curlGet($url, false);
        }
        return $res;
    }

    function budgetExceeded() {
        return $this->deadline > 0 && microtime(true) >= $this->deadline;
    }

    function curlGet($url, $verify) {
        $timeout = 10;
        if ($this->deadline > 0) {
            $timeout = max(1, min($timeout, (int)ceil($this->deadline - microtime(true))));
        }
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $verify);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $verify ? 2 : 0);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, min(5, $timeout));
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
        $res = curl_exec($ch);
        $this->last_errno = curl_errno($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($this->last_errno) {
            DebMes("cURL error " . $this->last_errno . ": " . curl_error($ch) . " ($url)", $this->name);
            $res = false;
        } elseif ($code != 200) {
            DebMes("HTTP $code from $url", $this->name);
            $res = false;
        }
        // curl_close() is a no-op since PHP 8.0 and deprecated in 8.5
        if (PHP_VERSION_ID < 80000) {
            curl_close($ch);
        }
        return $res;
    }

    function cleanText($text) {
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = strip_tags($text);
        $text = str_replace(array("\r\n", "\r"), "\n", $text);
        $lines = array();
        foreach (explode("\n", $text) as $line) {
            $line = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $line));
            if ($line !== '') $lines[] = $line;
        }
        return implode("\n", $lines);
    }

    function fetchRzhunemogu($ctype) {
        $res = $this->fetchUrl(self::API_URL . intval($ctype));
        if ($res === false || $res === '') return '';
        $data = json_decode($res, true);
        if (!is_array($data) || !isset($data['content']) || !is_string($data['content'])) {
            DebMes("rzhunemogu.ru: unexpected response: " . mb_substr($res, 0, 200, 'UTF-8'), $this->name);
            return '';
        }
        $text = $this->cleanText($data['content']);
        if ($text === '') {
            DebMes("rzhunemogu.ru: empty content for CType=" . intval($ctype), $this->name);
        }
        return $text;
    }

    function getRssFile($ctype) {
        if ($ctype == 2 || $ctype == 7 || $ctype == 9 || $ctype == 10 || $ctype == 12) return 'export_o.xml';
        if ($ctype == 3 || $ctype == 13) return 'export_c.xml';
        if ($ctype == 4 || $ctype == 5 || $ctype == 14 || $ctype == 15) return 'export_a.xml';
        return 'export_j.xml';
    }

    function fetchAnekdot($ctype, $max_len) {
        $url = self::RSS_URL . $this->getRssFile($ctype);
        $res = $this->fetchUrl($url);
        if ($res === false || $res === '') return '';

        $items = array();
        if (function_exists('simplexml_load_string')) {
            $xml = @simplexml_load_string($res, 'SimpleXMLElement', LIBXML_NOCDATA);
            if ($xml && isset($xml->channel->item)) {
                foreach ($xml->channel->item as $item) {
                    $items[] = (string)$item->description;
                }
            }
        }
        if (!$items && preg_match_all('/<item>.*?<description>(?:<!\[CDATA\[)?(.*?)(?:\]\]>)?<\/description>.*?<\/item>/is', $res, $m)) {
            $items = $m[1];
        }
        if (!$items) {
            DebMes("anekdot.ru: cannot parse RSS: " . mb_substr($res, 0, 200, 'UTF-8'), $this->name);
            return '';
        }

        $fit = array();
        $shortest = '';
        foreach ($items as $item) {
            $clean = $this->cleanText($item);
            $len = mb_strlen($clean, 'UTF-8');
            if ($len <= 10) continue;
            if ($max_len <= 0 || $len <= $max_len) $fit[] = $clean;
            if ($shortest === '' || $len < mb_strlen($shortest, 'UTF-8')) $shortest = $clean;
        }
        if ($fit) return $fit[mt_rand(0, count($fit) - 1)];
        return $shortest;
    }

    function getJokeText($ctype = 1) {
        $ctype = intval($ctype);
        $cfg = $this->getSettings();
        $max_len = (int)$cfg['MAX_LEN'];
        $sources = $cfg['SOURCE'] == 'auto' ? array('rzhunemogu', 'anekdot') : array($cfg['SOURCE']);

        $this->deadline = microtime(true) + self::FETCH_BUDGET;
        $best = '';
        foreach ($sources as $source) {
            $attempts = ($source == 'rzhunemogu') ? self::FETCH_ATTEMPTS : 1;
            for ($i = 0; $i < $attempts; $i++) {
                if ($this->budgetExceeded()) break 2;
                $text = ($source == 'anekdot') ? $this->fetchAnekdot($ctype, $max_len) : $this->fetchRzhunemogu($ctype);
                if (!is_string($text) || $text === '') break;
                if ($best === '' || mb_strlen($text, 'UTF-8') < mb_strlen($best, 'UTF-8')) $best = $text;
                if ($max_len <= 0 || mb_strlen($best, 'UTF-8') <= $max_len) break 2;
            }
            if ($best !== '') break;
        }

        $this->deadline = 0;
        if ($best === '') {
            DebMes("No text received for CType=$ctype", $this->name);
            return false;
        }
        return $this->truncateText($best, $max_len);
    }

    function getjoke($ctype = 1, $attempt = 0) {
        $joke = $this->getJokeText($ctype);
        if ($joke === false) return false;
        $this->speak($joke, intval($ctype));
        return $joke;
    }

    function queueJoke($ctype = 1) {
        $ctype = intval($ctype);
        if (!function_exists('addScheduledJob')) {
            return $this->getjoke($ctype);
        }
        if (!$this->schedulerAlive()) {
            DebMes("cycle_scheduler is not running, speaking synchronously (CType=$ctype)", $this->name);
            return $this->getjoke($ctype);
        }
        $code = "include_once(DIR_MODULES . 'sayjokes/sayjokes.class.php');\n"
            . '$sj = new sayjokes();' . "\n"
            . '$sj->getjoke(' . $ctype . ');';
        $job_id = addScheduledJob(self::JOB_TITLE, $code, time(), self::JOB_EXPIRE);
        if (!$job_id) {
            DebMes("Cannot add scheduled job, speaking synchronously (CType=$ctype)", $this->name);
            return $this->getjoke($ctype);
        }
        return $job_id;
    }

    function schedulerAlive() {
        if (!function_exists('getGlobal')) return false;
        $ts = getGlobal('cycle_schedulerRun');
        if ($ts && !is_numeric($ts)) $ts = strtotime($ts);
        return $ts && (time() - (int)$ts) <= self::SCHEDULER_TIMEOUT;
    }

    function getPretext($ctype) {
        $base = ($ctype > 10) ? $ctype - 10 : $ctype;
        if ($ctype == 9 || $ctype == 10) $base = 2;
        $list = $this->lang('PRETEXT_' . $base, $this->lang('PRETEXT_1'));
        if ($list === '') return '';
        $variants = explode('|', $list);
        return trim($variants[mt_rand(0, count($variants) - 1)]);
    }

    function prepareSpeech($text) {
        $lines = explode("\n", $text);
        $last = count($lines) - 1;
        foreach ($lines as $i => $line) {
            // keep a pause where a line break was
            if ($i < $last && !preg_match('/[.!?…,;:\-–—]$/u', $line)) {
                $lines[$i] = $line . ',';
            }
        }
        return implode(' ', $lines);
    }

    function packPieces($pieces, $limit) {
        $chunks = array();
        $cur = '';
        foreach ($pieces as $piece) {
            if ($cur === '') {
                $cur = $piece;
            } elseif (mb_strlen($cur . ' ' . $piece, 'UTF-8') <= $limit) {
                $cur .= ' ' . $piece;
            } else {
                $chunks[] = $cur;
                $cur = $piece;
            }
        }
        if ($cur !== '') $chunks[] = $cur;
        return $chunks;
    }

    function splitPiece($text, $limit) {
        if (mb_strlen($text, 'UTF-8') <= $limit) return array($text);

        $clauses = preg_split('/(?<=[,;:])\s+|\s+(?=[–—-]\s)/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if (count($clauses) < 2) {
            $clauses = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        }
        if (count($clauses) < 2) {
            $parts = array();
            for ($pos = 0, $len = mb_strlen($text, 'UTF-8'); $pos < $len; $pos += $limit) {
                $parts[] = mb_substr($text, $pos, $limit, 'UTF-8');
            }
            return $parts;
        }

        $pieces = array();
        foreach ($clauses as $clause) {
            foreach ($this->splitPiece($clause, $limit) as $piece) {
                $pieces[] = $piece;
            }
        }
        return $this->packPieces($pieces, $limit);
    }

    function splitText($text, $limit) {
        $text = trim($text);
        if ($text === '') return array();
        if ($limit <= 0 || mb_strlen($text, 'UTF-8') <= $limit) return array($text);

        $pieces = array();
        foreach (preg_split('/(?<=[.!?…])\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) as $sentence) {
            foreach ($this->splitPiece($sentence, $limit) as $piece) {
                $pieces[] = $piece;
            }
        }
        return $this->packPieces($pieces, $limit);
    }

    function truncateText($text, $max_len) {
        if ($max_len <= 0 || mb_strlen($text, 'UTF-8') <= $max_len) return $text;

        $result = '';
        foreach (preg_split('/(?<=[.!?…])(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE) as $part) {
            if (mb_strlen($result . $part, 'UTF-8') > $max_len) break;
            $result .= $part;
        }
        $result = rtrim($result);
        if ($result === '') {
            $result = mb_substr($text, 0, $max_len - 1, 'UTF-8');
            $space = mb_strrpos($result, ' ', 0, 'UTF-8');
            if ($space !== false && $space > $max_len / 2) $result = mb_substr($result, 0, $space, 'UTF-8');
            $result = rtrim($result, " ,;:-–—") . '…';
        }
        return $result;
    }

    function speak($text, $ctype = 1) {
        $cfg = $this->getSettings();
        $limit = (int)$cfg['CHUNK_LEN'];
        $level = (int)$cfg['SAY_LEVEL'];

        $chunks = $this->splitText($this->prepareSpeech($text), $limit);
        if (!$chunks) return;

        $pretext = $this->getPretext($ctype);
        if ($pretext !== '') {
            $first = $pretext . ': ' . $chunks[0];
            if ($limit <= 0 || mb_strlen($first, 'UTF-8') <= $limit) {
                $chunks[0] = $first;
            } else {
                array_unshift($chunks, $pretext);
            }
        }

        $started = microtime(true);
        $budget_logged = false;
        foreach ($chunks as $i => $chunk) {
            if ($i > 0) {
                if (microtime(true) - $started < self::SPEAK_BUDGET) {
                    usleep(self::CHUNK_PAUSE_MS * 1000);
                } elseif (!$budget_logged) {
                    DebMes("Speech time budget exceeded, remaining " . (count($chunks) - $i) . " fragments without pause", $this->name);
                    $budget_logged = true;
                }
            }
            say($chunk, $level, 0, $this->name);
        }
    }

    function usual(&$out) {
        if (isset($this->owner->action) && $this->owner->action == 'apps') {
            $this->redirect(ROOTHTML . "module/" . $this->name . ".html");
        } else {
            $this->admin($out);
        }
    }

    function tlgTablesExist() {
        $cmd = SQLSelect("SHOW TABLES LIKE 'tlg_cmd'");
        $event = SQLSelect("SHOW TABLES LIKE 'tlg_event'");
        return !empty($cmd) && !empty($event);
    }

    function install($data = '') {
        parent::install();

        if (!$this->tlgTablesExist()) return;

        $buttons = array();
        foreach (array(1, 2, 4, 5, 3) as $ctype) {
            $buttons[] = '    $this->buildInlineKeyboardButton(' . var_export($this->lang('CAT_' . $ctype, (string)$ctype), true)
                . ', "", "Callback_say_SayJokes' . $ctype . '")';
        }
        $code = '$this->sendAction($chat_id);' . "\n"
            . '$option = array(' . "\n" . implode(",\n", $buttons) . "\n" . ');' . "\n"
            . '$count_row = 3;' . "\n"
            . '$option = array_chunk($option, $count_row);' . "\n"
            . '$keyb = $this->buildInlineKeyBoard($option);' . "\n"
            . '$content = array(\'chat_id\' => $chat_id, \'text\' => ' . var_export($this->lang('TG_PROMPT', '...'), true)
            . ', \'reply_markup\' => $keyb, \'parse_mode\' => \'HTML\');' . "\n"
            . '$res = $this->sendContent($content);';

        $code1 = <<<'EOD'
if (substr($callback, 13, 8) == 'SayJokes') {
    include_once(DIR_MODULES . 'sayjokes/sayjokes.class.php');
    $sj = new sayjokes();
    $sj->queueJoke(intval(substr($callback, 21)));
}
EOD;

        $rec = SQLSelectOne("SELECT ID FROM tlg_cmd WHERE CODE LIKE '%Callback_say_SayJokes%'");
        if (empty($rec['ID'])) {
            $par = array();
            $par['TITLE'] = $this->lang('TITLE', $this->name);
            $par['DESCRIPTION'] = $this->lang('TG_DESCRIPTION');
            $par['ACCESS'] = 3;
            $par['SHOW_MODE'] = 1;
            $par['CONDITION'] = 1;
            $par['PRIORITY'] = 0;
            $par['CODE'] = $code;
            SQLInsert('tlg_cmd', $par);
        }

        $rec = SQLSelectOne("SELECT ID FROM tlg_event WHERE TITLE = 'sayjokes_callback'");
        if (!empty($rec['ID'])) {
            // one-time migration of the callback created by older versions
            SQLExec('UPDATE tlg_event SET CODE = REPLACE(CODE, \'$sj->getjoke(\', \'$sj->queueJoke(\')'
                . ' WHERE ID = ' . (int)$rec['ID'] . ' AND CODE LIKE \'%$sj->getjoke(%\'');
        } else {
            $par = array();
            $par['TITLE'] = 'sayjokes_callback';
            $par['DESCRIPTION'] = $this->lang('TG_DESCRIPTION');
            $par['TYPE_EVENT'] = 9;
            $par['ENABLE'] = 1;
            $par['CODE'] = $code1;
            SQLInsert('tlg_event', $par);
        }
    }

    function dbInstall($data) {
        parent::dbInstall($data);
    }

    function uninstall() {
        if ($this->tlgTablesExist()) {
            SQLExec("DELETE FROM tlg_cmd WHERE CODE LIKE '%Callback_say_SayJokes%'");
            SQLExec("DELETE FROM tlg_event WHERE TITLE = 'sayjokes_callback'");
        }
        parent::uninstall();
    }
}
