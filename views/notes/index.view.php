<?php
require base_path('views/partials/head.php');
require base_path('views/partials/nav.php');
require base_path('views/partials/banner.php');
?>
<main>
  <div class="mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8">
    <?php foreach ($notes as $note) : ?>
      <ul>
        <li>
          <a href="/php-pet-proj/note?id=
            <?= $note['id'] ?>" class="text-blue-500 hover:underline"
          >
            <?= htmlspecialchars($note['body']) ?>
          </a>
        </li>
      </ul>      
    <?php endforeach; ?>
    <p class="mt-6">
        <a href="/php-pet-proj/notes/create" class="text-blue-500 hover:underline">
          Create Note
        </a>
      </p>
  </div>
</main>
<?php
require base_path('views/partials/footer.php');
?>