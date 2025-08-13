<?php

use Core\App;
use Core\Database;
use Core\Validator;

$db = App::resolve(Database::class);

$currentUserId = getCurrentUserId();

$note = $db->query('select * from notes where id = :id', [
    'id' => $_POST['id']
])->findOrFail();

authorize($note['user_id'] === $currentUserId);

$errorsForm = [];

if (! Validator::string($_POST['body'], 1, 300)) {
    $errorsForm['body'] = 'A body of no more than 1,000 characters is required.';
}

if (count($errorsForm)) {
    return view('notes/edit.view.php', [
        'heading' => 'Edit Note',
        'errorsForm' => $errorsForm,
        'note' => $note
    ]);
}

$db->query('update notes set body = :body where id = :id', [
    'id' => $_POST['id'],
    'body' => $_POST['body']
]);

header('location: /php-pet-proj/notes');
die();