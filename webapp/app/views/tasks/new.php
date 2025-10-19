<?php
?>
<h1 class="mb-3">New Task</h1>
<form method="post" action="<?= url('/tasks') ?>">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" class="form-control" id="title" name="title" required>
  </div>
  <div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control" id="description" name="description" rows="4"></textarea>
  </div>
  <button type="submit" class="btn btn-success">Create</button>
  <a href="<?= url('/tasks') ?>" class="btn btn-secondary">Cancel</a>
</form>
