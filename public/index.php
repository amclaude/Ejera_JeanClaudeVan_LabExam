<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap/app.php';

use App\Support\Session;

redirect(Session::isLoggedIn() ? 'home.php' : 'login.php');
