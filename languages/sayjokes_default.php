<?php

$dictionary = array(
    'SAYJOKES_TITLE' => 'SayJokes',
    'SAYJOKES_TAB_JOKES' => 'Jokes',
    'SAYJOKES_TAB_HELP' => 'Help',
    'SAYJOKES_TELL_JOKE' => 'Tell a joke',
    'SAYJOKES_TELL_JOKE_18' => 'Tell a joke 18+',
    'SAYJOKES_TELL_STORY' => 'Tell a story',
    'SAYJOKES_TELL_STORY_18' => 'Tell a story 18+',
    'SAYJOKES_TELL_POEM' => 'Recite a poem',
    'SAYJOKES_TELL_POEM_18' => 'Recite a poem 18+',
    'SAYJOKES_TELL_APHORISM' => 'Tell an aphorism',
    'SAYJOKES_TELL_APHORISM_18' => 'Tell an aphorism 18+',
    'SAYJOKES_TELL_QUOTE' => 'Tell a quote',
    'SAYJOKES_TELL_QUOTE_18' => 'Tell a quote 18+',
    'SAYJOKES_TELL_TOAST' => 'Tell a toast',
    'SAYJOKES_TELL_CONGRATS_18' => 'Tell a greeting 18+',
    'SAYJOKES_HELP_INFO_TITLE' => 'Information',
    'SAYJOKES_HELP_INFO' => 'The module fetches jokes and anecdotes from anekdot.ru.',
    'SAYJOKES_HELP_SCRIPTS_TITLE' => 'Running from scripts',
    'SAYJOKES_HELP_SCRIPTS' => 'To voice a joke from a script, add the following code:',
    'SAYJOKES_HELP_NUMBERS_TITLE' => 'The number can be one of the following:',
    'SAYJOKES_HELP_NUMBER_PLACEHOLDER' => 'number',
    'SAYJOKES_HELP_NUMBERS' => '1 - Joke;<br>2 - Stories;<br>3 - Poems;<br>4 - Aphorisms;<br>5 - Quotes;<br>6 - Toasts;<br>8 - Statuses;<br>11 - Joke (+18);<br>12 - Stories (+18);<br>13 - Poems (+18);<br>14 - Aphorisms (+18);<br>15 - Quotes (+18);<br>16 - Greetings (+18);<br>18 - Statuses (+18);',
    'SAYJOKES_HELP_CONTACTS_TITLE' => 'Contact information',
    'SAYJOKES_HELP_REPOSITORY' => 'Repository link',
    'SAYJOKES_HELP_FORUM_LINK' => 'Forum topic',
    'SAYJOKES_HELP_SUPPORT_TITLE' => 'Support development',
    'SAYJOKES_REKV_TITLE' => 'Support the development of the module:',
    'SAYJOKES_REKV_CARD' => 'Bank card:',
    'SAYJOKES_REKV_YANDEX' => 'Yandex.Money:',
    'SAYJOKES_REKV_OTHER' => 'Other methods by agreement (Sberbank, GPB).',
    'SAYJOKES_REKV_SIGNATURE' => 'Best regards, directman66.',
    'SAYJOKES_LOG_CURL_ERROR' => 'SayJokes cURL error: %s',
    'SAYJOKES_LOG_EMPTY_RESPONSE' => 'SayJokes: empty response from %s',
    'SAYJOKES_LOG_NO_SHORT_JOKES' => 'SayJokes: no jokes shorter than 500 characters found',
    'SAYJOKES_LOG_RSS_PARSE_FAILED' => 'SayJokes: failed to parse RSS. Response start: %s',
    'SAYJOKES_PRETEXT_LISTEN' => 'Listen',
    'SAYJOKES_PRETEXT_JOKE' => 'Listen to a joke',
    'SAYJOKES_PRETEXT_ANECDOTE' => 'Listen to an anecdote',
    'SAYJOKES_PRETEXT_FUNNY' => 'Here is a funny joke',
    'SAYJOKES_PRETEXT_ANOTHER' => 'Another joke',
    'SAYJOKES_PRETEXT_STORY' => 'Listen to a story',
    'SAYJOKES_PRETEXT_POEM' => 'Listen to a poem',
    'SAYJOKES_PRETEXT_APHORISM' => 'Listen to an aphorism',
    'SAYJOKES_PRETEXT_QUOTE' => 'Listen to a quote',
);

foreach ($dictionary as $key => $value) {
    if (!defined('LANG_' . $key)) {
        define('LANG_' . $key, $value);
    }
}
