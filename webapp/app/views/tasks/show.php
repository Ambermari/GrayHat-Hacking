<?php
/** @var array $task */
?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="mb-0"><?= htmlspecialchars($task['title']) ?></h1>
  <div>
    <a href="<?= url('/tasks/' . (int)$task['id'] . '/edit') ?>" class="btn btn-primary">Edit</a>
    <form method="post" action="<?= url('/tasks/' . (int)$task['id'] . '/delete') ?>" class="d-inline" onsubmit="return confirm('Delete this task?');">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-danger">Delete</button>
    </form>
  </div>
</div>

<?php if (!empty($task['description'])): ?>
  <p class="text-muted"><?= nl2br(htmlspecialchars($task['description'])) ?></p>
<?php endif; ?>

<p><strong>Status:</strong> <?= htmlspecialchars($task['status']) ?></p>
<p><small class="text-muted">Created at: <?= htmlspecialchars($task['created_at']) ?></small></p>
<?php if (!empty($task['updated_at'])): ?>
  <p><small class="text-muted">Updated at: <?= htmlspecialchars($task['updated_at']) ?></small></p>
<?php endif; ?>

<a href="<?= url('/tasks') ?>" class="btn btn-secondary">Back</a>
