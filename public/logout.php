<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap/app.php';

use App\Support\Session;

Session::logout();
Session::start();
Session::flash('success', 'You have been logged out.');

redirect('login.php');
