<?php
/*
	Russian language file for sayjokes module
*/

$dictionary = array(
	'SAYJOKES_TITLE'            => 'Ржунемогу',
	'SAYJOKES_ADULT'            => '18+',
	'SAYJOKES_TAB_JOKES'        => 'Шутки',
	'SAYJOKES_TAB_HELP'         => 'Помощь',

	'SAYJOKES_CAT_1'            => 'Анекдот',
	'SAYJOKES_CAT_2'            => 'Рассказ',
	'SAYJOKES_CAT_3'            => 'Стишок',
	'SAYJOKES_CAT_4'            => 'Афоризм',
	'SAYJOKES_CAT_5'            => 'Интернет-прикол',
	'SAYJOKES_CAT_6'            => 'Тост',
	'SAYJOKES_CAT_7'            => 'Почитать на досуге',
	'SAYJOKES_CAT_8'            => 'Статус',

	'SAYJOKES_PRETEXT_1'        => 'Слушай|Слушайте шутку|Слушай анекдот|Вот шутка смешная|Еще шутка',
	'SAYJOKES_PRETEXT_2'        => 'Слушай рассказ',
	'SAYJOKES_PRETEXT_3'        => 'Слушай стишок',
	'SAYJOKES_PRETEXT_4'        => 'Слушай афоризм',
	'SAYJOKES_PRETEXT_5'        => 'Слушай прикол',
	'SAYJOKES_PRETEXT_6'        => 'Слушай тост',
	'SAYJOKES_PRETEXT_7'        => 'Слушай рассказ',
	'SAYJOKES_PRETEXT_8'        => 'Слушай статус',

	'SAYJOKES_SOURCE_AUTO'      => 'rzhunemogu.ru, при ошибке anekdot.ru',
	'SAYJOKES_SOURCE_RZHUNEMOGU'=> 'Только rzhunemogu.ru',
	'SAYJOKES_SOURCE_ANEKDOT'   => 'Только anekdot.ru (RSS)',
	'SAYJOKES_CHUNK_LEN'        => 'Длина фрагмента озвучки, символов',
	'SAYJOKES_CHUNK_LEN_HINT'   => '0 — не разбивать текст',
	'SAYJOKES_MAX_LEN'          => 'Максимальная длина текста, символов',
	'SAYJOKES_MAX_LEN_HINT'     => '0 — без ограничения. Более длинный текст обрезается по границе предложения',
	'SAYJOKES_SAY_LEVEL'        => 'Уровень сообщения',

	'SAYJOKES_TG_PROMPT'        => 'Скажи...',
	'SAYJOKES_TG_DESCRIPTION'   => 'Ветка модуля Ржунемогу',

	'SAYJOKES_HELP_INFO'        => 'Информация',
	'SAYJOKES_HELP_INFO_TEXT'   => 'Модуль озвучивает анекдоты, рассказы, стишки и другие тексты с сайта rzhunemogu.ru. Если сайт недоступен, используется RSS anekdot.ru (в нём нет категорий 18+, тостов и статусов). Длинные тексты разбиваются на фрагменты по предложениям.',
	'SAYJOKES_HELP_SCRIPTS'     => 'Запуск из сценариев',
	'SAYJOKES_HELP_SAY'         => 'Озвучить и вернуть текст:',
	'SAYJOKES_HELP_QUEUE'       => 'Озвучить в фоне через cycle_scheduler, без ожидания (если цикл не запущен — сразу, с записью в журнал sayjokes):',
	'SAYJOKES_HELP_TEXT_ONLY'   => 'Только получить текст, без озвучки:',
	'SAYJOKES_HELP_CATEGORY'    => 'категория',
	'SAYJOKES_HELP_CATEGORIES'  => 'Категории:',
	'SAYJOKES_HELP_CONTACTS'    => 'Контактная информация',
	'SAYJOKES_HELP_REPO'        => 'Ссылка на репозиторий',
	'SAYJOKES_HELP_FORUM'       => 'Тема на форуме',
	'SAYJOKES_HELP_DONATE'      => 'Поддержать разработку',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
