<?php
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h1 class="mb-3">Login</h1>
    <form method="post" action="<?= url('/login') ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary">Login</button>
      <a href="<?= url('/register') ?>" class="btn btn-link">Create account</a>
    </form>
  </div>
</div>
