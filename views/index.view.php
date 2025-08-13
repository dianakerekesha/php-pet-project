<?php 
require('partials/head.php');
require('partials/nav.php');
require('partials/banner.php');
?>
<main>
  <div class="mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8">
    <p>Hello, <?php
    if (isset($_SESSION['user'])) {
        echo is_array($_SESSION['user']) 
            ? ($_SESSION['user']['email'] ?? 'No email in array')
            : $_SESSION['user'];
    } else {
        echo 'Guest (no session)';
    }
  ?>.
    Welcome to the Home page!</p>
  </div>
</main>
<?php
require('partials/footer.php');
?>