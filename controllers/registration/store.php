<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
use Core\App;
use Core\Database;
use Core\Validator;

$email = $_POST['email'];
$password = $_POST['password'];

$errorsForm = [];
if (!Validator::email($email)) {
   $errorsForm['email'] = 'Please provide a valid email address.';
}

if (!Validator::string($password, 7, 255)) {
    $errorsForm['password'] = 'Please provide a password of at least seven characters.';
}


if (! empty($errorsForm)) {
    return view('registration/create.view.php', [
        'errorsForm' => $errorsForm
    ]);
}

$db = App::resolve(Database::class);

$user = $db->query('select * from users where email = :email', [
    'email' => $email
])->find();

if ($user) {
     $errorsForm['email'] = 'An account with this email already exists. Please log in.';
    return view('registration/create.view.php', [
        'errorsForm' => $errorsForm
    ]);
} else {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $db->query('INSERT INTO users(email, password) VALUES(:email, :password)', [
        'email' => $email,
        'password' => $hashedPassword
    ]);

   login([
        'email' => $email
    ]);

    header('location: /php-pet-proj/');
    exit();
}