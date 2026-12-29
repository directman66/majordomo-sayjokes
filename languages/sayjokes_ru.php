<?php

$dictionary = array(
    'SAYJOKES_TITLE' => 'Ржунемогу',
    'SAYJOKES_TAB_JOKES' => 'Шутки',
    'SAYJOKES_TAB_HELP' => 'Помощь',
    'SAYJOKES_TELL_JOKE' => 'Рассказать анекдот',
    'SAYJOKES_TELL_JOKE_18' => 'Рассказать анекдот 18+',
    'SAYJOKES_TELL_STORY' => 'Рассказать рассказ',
    'SAYJOKES_TELL_STORY_18' => 'Рассказать рассказ 18+',
    'SAYJOKES_TELL_POEM' => 'Рассказать стишок',
    'SAYJOKES_TELL_POEM_18' => 'Рассказать стишок 18+',
    'SAYJOKES_TELL_APHORISM' => 'Рассказать афоризм',
    'SAYJOKES_TELL_APHORISM_18' => 'Рассказать афоризм 18+',
    'SAYJOKES_TELL_QUOTE' => 'Рассказать цитату',
    'SAYJOKES_TELL_QUOTE_18' => 'Рассказать цитату 18+',
    'SAYJOKES_TELL_TOAST' => 'Рассказать тост',
    'SAYJOKES_TELL_CONGRATS_18' => 'Рассказать поздравления 18+',
    'SAYJOKES_HELP_INFO_TITLE' => 'Информация',
    'SAYJOKES_HELP_INFO' => 'Модуль получает шутки и анекдоты с сайта anekdot.ru.',
    'SAYJOKES_HELP_SCRIPTS_TITLE' => 'Запуск из сценариев',
    'SAYJOKES_HELP_SCRIPTS' => 'Для проговаривания шутки из сценариев добавьте следующий код:',
    'SAYJOKES_HELP_NUMBERS_TITLE' => 'Где номер может быть следующим:',
    'SAYJOKES_HELP_NUMBER_PLACEHOLDER' => 'номер',
    'SAYJOKES_HELP_NUMBERS' => '1 - Анекдот;<br>2 - Рассказы;<br>3 - Стишки;<br>4 - Афоризмы;<br>5 - Цитаты;<br>6 - Тосты;<br>8 - Статусы;<br>11 - Анекдот (+18);<br>12 - Рассказы (+18);<br>13 - Стишки (+18);<br>14 - Афоризмы (+18);<br>15 - Цитаты (+18);<br>16 - Поздравления (+18);<br>18 - Статусы (+18);',
    'SAYJOKES_HELP_CONTACTS_TITLE' => 'Контактная информация',
    'SAYJOKES_HELP_REPOSITORY' => 'Ссылка на репозиторий',
    'SAYJOKES_HELP_FORUM_LINK' => 'Тема на форуме',
    'SAYJOKES_HELP_SUPPORT_TITLE' => 'Поддержать разработку',
    'SAYJOKES_REKV_TITLE' => 'Поддержать разработку и развитие модуля:',
    'SAYJOKES_REKV_CARD' => 'Банковская карта:',
    'SAYJOKES_REKV_YANDEX' => 'Yandex деньги:',
    'SAYJOKES_REKV_OTHER' => 'Другие способы по договоренности (Сбербанк, ГПБ).',
    'SAYJOKES_REKV_SIGNATURE' => 'С уважением, directman66.',
    'SAYJOKES_LOG_CURL_ERROR' => 'Ошибка cURL SayJokes: %s',
    'SAYJOKES_LOG_EMPTY_RESPONSE' => 'SayJokes: пустой ответ от %s',
    'SAYJOKES_LOG_NO_SHORT_JOKES' => 'SayJokes: не найдено шуток короче 500 символов',
    'SAYJOKES_LOG_RSS_PARSE_FAILED' => 'SayJokes: не удалось распарсить RSS. Начало ответа: %s',
    'SAYJOKES_PRETEXT_LISTEN' => 'Слушай',
    'SAYJOKES_PRETEXT_JOKE' => 'Слушайте шутку',
    'SAYJOKES_PRETEXT_ANECDOTE' => 'Слушай анекдот',
    'SAYJOKES_PRETEXT_FUNNY' => 'Вот шутка смешная',
    'SAYJOKES_PRETEXT_ANOTHER' => 'Еще шутка',
    'SAYJOKES_PRETEXT_STORY' => 'Слушай рассказ',
    'SAYJOKES_PRETEXT_POEM' => 'Слушай стишок',
    'SAYJOKES_PRETEXT_APHORISM' => 'Слушай афоризм',
    'SAYJOKES_PRETEXT_QUOTE' => 'Слушай цитату',
);

foreach ($dictionary as $key => $value) {
    if (!defined('LANG_' . $key)) {
        define('LANG_' . $key, $value);
    }
}
