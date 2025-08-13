<?php
use Core\Validator;
use Core\App;
use Core\Database;

$currentUserId = getCurrentUserId();
$db = App::resolve(Database::class);

$errorsForm = [];

if (! Validator::string($_POST['body'], 1, 500)) {
  $errorsForm['body'] = 'A body of no more than 500 chars';
}

if (! empty($errorsForm)) {
  return view("notes/create.view.php", [
    'heading' => 'Create Note',
    'errorsForm' => $errorsForm
  ]);
}

$db->query('INSERT INTO notes(body, user_id) VALUES(:body, :user_id)', [
  'body' => $_POST['body'],
  'user_id' => $currentUserId
]);

header('location: /php-pet-proj/notes');
exit();