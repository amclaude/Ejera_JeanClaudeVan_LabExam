<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap/app.php';

use App\Support\Session;

if (!Session::isLoggedIn()) {
    redirect('login.php');
}

render('home', ['name' => Session::userName()]);
