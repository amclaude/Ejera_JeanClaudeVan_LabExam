<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap/app.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Support\Session;
use App\Validators\LoginValidator;

if (Session::isLoggedIn()) {
    redirect('home.php');
}

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'email' => is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '',
    ];

    if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        $validator = new LoginValidator();

        if (!$validator->validate($_POST)) {
            $errors = $validator->errors();
        } else {
            $users = new UserRepository(Database::connect());
            $user = $users->verifyCredentials($old['email'], $_POST['password']);

            if ($user === null) {
                $errors['form'] = 'Email or password is incorrect.';
            } else {
                Session::login((int) $user['id'], (string) $user['name']);
                redirect('home.php');
            }
        }
    }
}

render('login', ['errors' => $errors, 'old' => $old]);
