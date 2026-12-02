<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap/app.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Support\Session;
use App\Validators\RegisterValidator;

if (Session::isLoggedIn()) {
    redirect('home.php');
}

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'name' => is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '',
        'email' => is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '',
    ];

    if (!Session::verifyCsrf($_POST['csrf'] ?? null)) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        $validator = new RegisterValidator();

        if (!$validator->validate($_POST)) {
            $errors = $validator->errors();
        } else {
            $users = new UserRepository(Database::connect());

            if ($users->emailExists($old['email'])) {
                $errors['email'] = 'This email is already registered.';
            } else {
                try {
                    $users->create($old['name'], $old['email'], $_POST['password']);
                    Session::flash('success', 'Account created. Please log in.');
                    redirect('login.php');
                } catch (PDOException) {
                    $errors['form'] = 'Could not create the account. Please try again.';
                }
            }
        }
    }
}

render('register', ['errors' => $errors, 'old' => $old]);
