<?php
/** @var string $content */
/** @var array $params */
$flashes = get_flashes();
$userEmail = $_SESSION['user_email'] ?? null;
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>"><?= htmlspecialchars(APP_NAME) ?></a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <?php if ($userEmail): ?>
              <li class="nav-item"><span class="navbar-text me-3"><?= htmlspecialchars($userEmail) ?></span></li>
              <li class="nav-item"><a class="nav-link" href="<?= url('/logout') ?>">Logout</a></li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link" href="<?= url('/login') ?>">Login</a></li>
              <li class="nav-item"><a class="nav-link" href="<?= url('/register') ?>">Register</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>

    <main class="container">
      <?php foreach ($flashes as $type => $messages): ?>
        <?php foreach ($messages as $message): ?>
          <div class="alert alert-<?= htmlspecialchars($type) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endforeach; ?>
      <?php endforeach; ?>

      <?= $content ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
