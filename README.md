PHP Pet Project


A learning PHP project built with MVC architecture and custom routing system.

**Description**
This is a pet project for learning and practicing PHP development from scratch. The project includes authentication system, CRUD operations for notes, and clean MVC architecture without using any frameworks.

**Technologies**

PHP 8+ - main programming language
MySQL - database
Tailwind CSS - utility-first CSS framework for styling
HTML - markup
Apache - web server (XAMPP)

**Architecture**
The project is built on custom MVC architecture.

**Installation 
Requirements**

XAMPP (or LAMP/MAMP)
PHP 8.0+
MySQL 5.7+

**Installation Steps**

Clone the repository:
bashgit clone https://github.com/dianakerekesha/php-pet-project.git
cd php-pet-project

Setup web server:

Place project in htdocs folder (XAMPP)
Or configure Virtual Host to public/ directory

Create database:
sqlCREATE DATABASE php_pet_proj CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

Configure database connection:
Check settings in config.php:

phpreturn [

    'database' => [
        'host' => 'localhost',
        'port' => 3306,
        'dbname' => 'php_pet_proj',
        'charset' => 'utf8mb4'
    ]
];


Create required tables:

sql 

CREATE TABLE users (

    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    
);
  
CREATE TABLE notes (

    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    body TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    
);


Open in browser:
http://localhost/php-pet-project/public



Note: Tailwind CSS is loaded via CDN, so internet connection is required for proper styling.



**Pages**

/ -
Homepage with Tailwind styling

/about - About page

/contact - Contact page

/notes - Notes list (authenticated users only)

/notes/create - Create new note

/notes/{id} - View note details

/notes/{id}/edit - Edit note

/register - User registration with styled forms

/login - Login page with modern design




**Implementation Features**


Custom Router with parameter support and middleware

Dependency Injection Container for managing dependencies

Session-based Authentication with secure password hashing

Protected Routes through middleware system

Server-side Validation with custom validator class

Security - password hashing, SQL injection protection

Modern UI - Tailwind CSS utility classes for styling

Component-based Views - reusable partials (nav, footer, head)


