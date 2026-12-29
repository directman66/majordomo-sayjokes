<?php
/**
* @package project
* @author Wizard <sergejey@gmail.com>
* @copyright http://smartliving.ru (c)
* @version 0.6 (fixed RSS path)
*/
include_once(dirname(__FILE__) . '/sayjokes_text.inc.php');
class sayjokes extends module {

    function __construct() {
        $this->name = "sayjokes";
        $this->title = $this->t('SAYJOKES_TITLE', 'SayJokes');
        $this->module_category = "<#LANG_SECTION_APPLICATIONS#>";
        $this->checkInstalled();
    }

    /**
     * Localized module text with English fallback.
     *
     * @access public
     */
    function t($key, $default = '')
    {
        return sayjokes_text($key, $default);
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
        global $session;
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

        if ($this->view_mode == 'say') {
            $ctype = isset($this->id) ? intval($this->id) : 1;
            $this->getjoke($ctype);
        }
    }

    function admin(&$out) {
        // Панель управления модуля
    }

    function fetchUrl($url) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
        $res = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        if ($err) {
            DebMes(sprintf($this->t('SAYJOKES_LOG_CURL_ERROR', 'SayJokes cURL error: %s'), $err));
        }
        return $res;
    }

    function getjoke($ctype = 1, $attempt = 0) {
        $pretext = array(
            $this->t('SAYJOKES_PRETEXT_LISTEN', 'Listen'),
            $this->t('SAYJOKES_PRETEXT_JOKE', 'Listen to a joke'),
            $this->t('SAYJOKES_PRETEXT_ANECDOTE', 'Listen to an anecdote'),
            $this->t('SAYJOKES_PRETEXT_FUNNY', 'Here is a funny joke'),
            $this->t('SAYJOKES_PRETEXT_ANOTHER', 'Another joke'),
        );
        $rss_file = 'export_j.xml';

        if ($ctype == 2 || $ctype == 7 || $ctype == 9 || $ctype == 10 || $ctype == 12) {
            $pretext = array($this->t('SAYJOKES_PRETEXT_STORY', 'Listen to a story'));
            $rss_file = 'export_o.xml';
        } elseif ($ctype == 3 || $ctype == 13) {
            $pretext = array($this->t('SAYJOKES_PRETEXT_POEM', 'Listen to a poem'));
            $rss_file = 'export_c.xml';
        } elseif ($ctype == 4 || $ctype == 5 || $ctype == 14 || $ctype == 15) {
            $pretext = array(
                $this->t('SAYJOKES_PRETEXT_APHORISM', 'Listen to an aphorism'),
                $this->t('SAYJOKES_PRETEXT_QUOTE', 'Listen to a quote'),
            );
            $rss_file = 'export_a.xml';
        }

        $number = mt_rand(0, count($pretext) - 1);
        
        $url = implode('/', array('https://anekdot.ru', 'rss', $rss_file));
        $res = $this->fetchUrl($url);
        
        if (!$res) {
            DebMes(sprintf($this->t('SAYJOKES_LOG_EMPTY_RESPONSE', 'SayJokes: empty response from %s'), $url));
            return false;
        }

        if (preg_match_all('/<item>.*?<description><!\[CDATA\[(.*?)\]\]><\/description>.*?<\/item>/is', $res, $matches) && !empty($matches[1])) {
            $items = $matches[1];
            $short_jokes = array();

            foreach ($items as $item) {
                $clean = str_replace(array('<br>', '<br/>', '<br />'), ' ', $item);
                $clean = html_entity_decode($clean, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $clean = trim(preg_replace('/\s{2,}/', ' ', strip_tags($clean)));
                if (mb_strlen($clean, 'UTF-8') > 10 && mb_strlen($clean, 'UTF-8') <= 500) {
                    $short_jokes[] = $clean;
                }
            }

            if (empty($short_jokes)) {
                DebMes($this->t('SAYJOKES_LOG_NO_SHORT_JOKES', 'SayJokes: no jokes shorter than 500 characters found'));
                return false;
            }

            $joke = $short_jokes[mt_rand(0, count($short_jokes) - 1)];
            say($pretext[$number], 1);
            say($joke, 3);
            return $joke;
        } else {
            DebMes(sprintf($this->t('SAYJOKES_LOG_RSS_PARSE_FAILED', 'SayJokes: failed to parse RSS. Response start: %s'), mb_substr($res, 0, 200)));
            return false;
        }
    }

    function usual(&$out) {
        if ($this->owner->action == 'apps') {
            $this->redirect(ROOTHTML . "module/" . $this->name . ".html");
        } else {
            $this->admin($out);
        }
    }

    function install($data = '') {
        parent::install();

        $check = SQLSelectOne("CHECK TABLE tlg_cmd");
        if (isset($check['Msg_text']) && $check['Msg_text'] == 'OK') {
            $code = <<<'EOD'
$this->sendAction($chat_id);
$option = array(
    $this->buildInlineKeyboardButton($text="Анекдот", "", $callback_data="Callback_say_SayJokes1"),
    $this->buildInlineKeyboardButton($text="Рассказ", "", $callback_data="Callback_say_SayJokes2"),
    $this->buildInlineKeyboardButton($text="Афоризм", "", $callback_data="Callback_say_SayJokes4"),
    $this->buildInlineKeyboardButton($text="Цитату", "", $callback_data="Callback_say_SayJokes5"),
    $this->buildInlineKeyboardButton($text="Стишок", "", $callback_data="Callback_say_SayJokes3")
);
$count_row = 3;
$option = array_chunk($option, $count_row);
$keyb = $this->buildInlineKeyBoard($option);
$content = array('chat_id' => $chat_id, 'text' => "Скажи...", 'reply_markup' => $keyb, 'parse_mode' => 'HTML');
$res = $this->sendContent($content);
EOD;

            $code1 = <<<'EOD'
if (substr($callback, 13, 8) == 'SayJokes') {
    include_once(DIR_MODULES . 'sayjokes/sayjokes.class.php');
    $sj = new sayjokes();
    $sj->getjoke(intval(substr($callback, 21)));
}
EOD;

            $rec = SQLSelect("SELECT * FROM tlg_cmd WHERE TITLE = 'Ржунемогу'");
            if (count($rec) == 0) {
                $rec = SQLSelectOne("SELECT max(ID)+1 AS id FROM tlg_cmd");
                $cmdid = $rec['id'] ? $rec['id'] : 1;
                $par = array();
                $par['ID'] = $cmdid;
                $par['TITLE'] = 'Ржунемогу';
                $par['DESCRIPTION'] = 'Ветка модуля Ржунемогу';
                $par['ACCESS'] = 3;
                $par['SHOW_MODE'] = 1;
                $par['CONDITION'] = 1;
                $par['PRIORITY'] = 0;
                $par['CODE'] = $code;
                SQLInsert('tlg_cmd', $par);

                $rec = SQLSelectOne("SELECT max(ID)+1 AS id FROM tlg_event");
                $eventid = $rec['id'] ? $rec['id'] : 1;
                $par = array();
                $par['ID'] = $eventid;
                $par['TITLE'] = 'sayjokes_callback';
                $par['DESCRIPTION'] = 'Ветка модуля Ржунемогу';
                $par['TYPE_EVENT'] = 9;
                $par['ENABLE'] = 1;
                $par['CODE'] = $code1;
                SQLInsert('tlg_event', $par);
            }
        }
    }

    function dbInstall($data) {
        parent::dbInstall($data);
    }

    function uninstall() {
        parent::uninstall();
    }
}



