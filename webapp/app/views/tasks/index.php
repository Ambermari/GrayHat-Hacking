<?php
/** @var array $tasks */
?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="mb-0">My Tasks</h1>
  <a href="<?= url('/tasks/new') ?>" class="btn btn-success">New Task</a>
</div>

<?php if (empty($tasks)): ?>
  <div class="alert alert-info">No tasks yet. Create your first task.</div>
<?php else: ?>
  <div class="list-group">
    <?php foreach ($tasks as $task): ?>
      <a href="<?= url('/tasks/' . (int)$task['id']) ?>" class="list-group-item list-group-item-action">
        <div class="d-flex w-100 justify-content-between">
          <h5 class="mb-1"><?= htmlspecialchars($task['title']) ?></h5>
          <small><?= htmlspecialchars($task['status']) ?></small>
        </div>
        <?php if (!empty($task['description'])): ?>
          <p class="mb-1 text-muted"><?= nl2br(htmlspecialchars($task['description'])) ?></p>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
