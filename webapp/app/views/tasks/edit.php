<?php
/** @var array $task */
?>
<h1 class="mb-3">Edit Task</h1>
<form method="post" action="<?= url('/tasks/' . (int)$task['id']) ?>">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
  </div>
  <div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
  </div>
  <div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select class="form-select" id="status" name="status">
      <?php foreach (['pending','in_progress','done'] as $status): ?>
        <option value="<?= $status ?>" <?= $status === ($task['status'] ?? 'pending') ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ', $status)) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button type="submit" class="btn btn-primary">Save</button>
  <a href="<?= url('/tasks/' . (int)$task['id']) ?>" class="btn btn-secondary">Cancel</a>
</form>
