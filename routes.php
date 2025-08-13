<?php

$router->get('/php-pet-proj/', 'controllers/index.php');

$router->get('/php-pet-proj/about', 'controllers/about.php');
$router->get('/php-pet-proj/contact', 'controllers/contact.php');

$router->get('/php-pet-proj/notes', 'controllers/notes/index.php')->only('auth');
$router->get('/php-pet-proj/note', 'controllers/notes/show.php');
$router->delete('/php-pet-proj/note', 'controllers/notes/destroy.php');

$router->get('/php-pet-proj/note/edit', 'controllers/notes/edit.php');
$router->patch('/php-pet-proj/note', 'controllers/notes/update.php');

$router->get('/php-pet-proj/notes/create', 'controllers/notes/create.php');
$router->post('/php-pet-proj/notes', 'controllers/notes/store.php');

$router->get('/php-pet-proj/register', 'controllers/registration/create.php')->only('guest');
$router->post('/php-pet-proj/register', 'controllers/registration/store.php')->only('guest');

$router->get('/php-pet-proj/login', 'controllers/session/create.php')->only('guest');
$router->post('/php-pet-proj/session', 'controllers/session/store.php')->only('guest');
$router->delete('/php-pet-proj/session', 'controllers/session/destroy.php')->only('auth');

