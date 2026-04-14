<?php

return [
    'GET' => [
        '/' => ['core\Controllers\Home@load'],
        '/login' => ['core\Controllers\Login@load_login_page'],
        '/signup' => ['core\Controllers\SingUp@load_SignUp_page'],
        '/app'=>['core\Controllers\dashboard_pages\@load'],
    ],

    'POST' => [
        '/login' => ['core\Controllers\connection_pages\login@login'],
        '/signup' => ['core\Controllers\connection_pages\SignUp@SingUp'],
    ]
];


?>