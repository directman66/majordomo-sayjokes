<?php
/*
	Default language file for sayjokes module
*/

$dictionary = array(
	'SAYJOKES_TITLE'            => 'SayJokes',
	'SAYJOKES_ADULT'            => '18+',
	'SAYJOKES_TAB_JOKES'        => 'Jokes',
	'SAYJOKES_TAB_HELP'         => 'Help',

	'SAYJOKES_CAT_1'            => 'Joke',
	'SAYJOKES_CAT_2'            => 'Story',
	'SAYJOKES_CAT_3'            => 'Verse',
	'SAYJOKES_CAT_4'            => 'Aphorism',
	'SAYJOKES_CAT_5'            => 'Internet fun',
	'SAYJOKES_CAT_6'            => 'Toast',
	'SAYJOKES_CAT_7'            => 'Leisure reading',
	'SAYJOKES_CAT_8'            => 'Status',

	'SAYJOKES_PRETEXT_1'        => 'Listen|Here is a joke|One more joke',
	'SAYJOKES_PRETEXT_2'        => 'Listen to a story',
	'SAYJOKES_PRETEXT_3'        => 'Listen to a verse',
	'SAYJOKES_PRETEXT_4'        => 'Listen to an aphorism',
	'SAYJOKES_PRETEXT_5'        => 'Listen',
	'SAYJOKES_PRETEXT_6'        => 'Listen to a toast',
	'SAYJOKES_PRETEXT_7'        => 'Listen to a story',
	'SAYJOKES_PRETEXT_8'        => 'Listen to a status',

	'SAYJOKES_SOURCE_AUTO'      => 'rzhunemogu.ru, anekdot.ru on failure',
	'SAYJOKES_SOURCE_RZHUNEMOGU'=> 'rzhunemogu.ru only',
	'SAYJOKES_SOURCE_ANEKDOT'   => 'anekdot.ru (RSS) only',
	'SAYJOKES_CHUNK_LEN'        => 'Speech fragment length, characters',
	'SAYJOKES_CHUNK_LEN_HINT'   => '0 — do not split text',
	'SAYJOKES_MAX_LEN'          => 'Maximum text length, characters',
	'SAYJOKES_MAX_LEN_HINT'     => '0 — unlimited. Longer text is cut at a sentence boundary',
	'SAYJOKES_SAY_LEVEL'        => 'Message level',

	'SAYJOKES_TG_PROMPT'        => 'Say...',
	'SAYJOKES_TG_DESCRIPTION'   => 'SayJokes module menu',

	'SAYJOKES_HELP_INFO'        => 'Information',
	'SAYJOKES_HELP_INFO_TEXT'   => 'The module speaks jokes, stories, verses and other texts from rzhunemogu.ru. If the site is unavailable, the anekdot.ru RSS is used (it has no 18+ categories, toasts or statuses). Long texts are split into fragments by sentences.',
	'SAYJOKES_HELP_SCRIPTS'     => 'Usage in scripts',
	'SAYJOKES_HELP_SAY'         => 'Speak and return the text:',
	'SAYJOKES_HELP_QUEUE'       => 'Speak in background via cycle_scheduler, without waiting (if the cycle is not running — immediately, with an entry in the sayjokes log):',
	'SAYJOKES_HELP_TEXT_ONLY'   => 'Get the text only, without speaking:',
	'SAYJOKES_HELP_CATEGORY'    => 'category',
	'SAYJOKES_HELP_CATEGORIES'  => 'Categories:',
	'SAYJOKES_HELP_CONTACTS'    => 'Contacts',
	'SAYJOKES_HELP_REPO'        => 'Repository',
	'SAYJOKES_HELP_FORUM'       => 'Forum topic',
	'SAYJOKES_HELP_DONATE'      => 'Support development',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
