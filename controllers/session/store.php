<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use Core\App;
use Core\Database;
use Core\Validator;

$email = $_POST['email'];
$password = $_POST['password'];

$db = App::resolve(Database::class);

$errorsForm = [];

if (! Validator::email($email)) {
    $errorsForm['email'] = 'Please provide a valid email address.';
}

if (! Validator::string($password)) {
    $errorsForm['password'] = 'Please provide a valid password.';
}

if (! empty($errorsForm)) {
    return view('session/create.view.php', [
        'errorsForm' => $errorsForm
    ]);
}

$user = $db->query('select * from users where email = :email', [
    'email' => $email
])->find();

if ($user) {
    if (password_verify($password, $user['password'])) {
        login($user);

        header('location: /php-pet-proj/');
        exit();
    }
}

$errorsForm['login'] = 'No matching account found for that email and password.';

return view('session/create.view.php', [
    'errorsForm' => $errorsForm
]);