<?php
declare(strict_types=1);

class TasksController {
    private static function requireAuth(): int {
        if (!isset($_SESSION['user_id'])) {
            set_flash('danger', 'Please log in');
            redirect('/login');
        }
        return (int)$_SESSION['user_id'];
    }

    public static function index(): void {
        $userId = self::requireAuth();
        $pdo = get_pdo();
        $stmt = $pdo->prepare('SELECT id, title, description, status, created_at FROM tasks WHERE user_id = :uid ORDER BY id DESC');
        $stmt->execute([':uid' => $userId]);
        $tasks = $stmt->fetchAll();
        render('tasks/index', compact('tasks'));
    }

    public static function show(int $id): void {
        $userId = self::requireAuth();
        $pdo = get_pdo();
        $stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = :id AND user_id = :uid');
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        $task = $stmt->fetch();
        if (!$task) {
            http_response_code(404);
            set_flash('danger', 'Task not found');
            redirect('/tasks');
        }
        render('tasks/show', compact('task'));
    }

    public static function createForm(): void {
        self::requireAuth();
        render('tasks/new');
    }

    public static function create(): void {
        $userId = self::requireAuth();
        verify_csrf();
        $title = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        if ($title === '') {
            set_flash('danger', 'Title is required');
            redirect('/tasks/new');
        }
        $pdo = get_pdo();
        $stmt = $pdo->prepare('INSERT INTO tasks (user_id, title, description) VALUES (:uid, :title, :description)');
        $stmt->execute([':uid' => $userId, ':title' => $title, ':description' => $description]);
        set_flash('success', 'Task created');
        redirect('/tasks');
    }

    public static function editForm(int $id): void {
        $userId = self::requireAuth();
        $pdo = get_pdo();
        $stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = :id AND user_id = :uid');
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        $task = $stmt->fetch();
        if (!$task) {
            set_flash('danger', 'Task not found');
            redirect('/tasks');
        }
        render('tasks/edit', compact('task'));
    }

    public static function update(int $id): void {
        $userId = self::requireAuth();
        verify_csrf();
        $title = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $status = trim((string)($_POST['status'] ?? 'pending'));
        if ($title === '') {
            set_flash('danger', 'Title is required');
            redirect('/tasks/' . $id . '/edit');
        }
        if (!in_array($status, ['pending','in_progress','done'], true)) {
            $status = 'pending';
        }
        $pdo = get_pdo();
        $stmt = $pdo->prepare('UPDATE tasks SET title = :title, description = :description, status = :status, updated_at = datetime("now") WHERE id = :id AND user_id = :uid');
        $stmt->execute([':title' => $title, ':description' => $description, ':status' => $status, ':id' => $id, ':uid' => $userId]);
        set_flash('success', 'Task updated');
        redirect('/tasks/' . $id);
    }

    public static function delete(int $id): void {
        $userId = self::requireAuth();
        verify_csrf();
        $pdo = get_pdo();
        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = :id AND user_id = :uid');
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        set_flash('success', 'Task deleted');
        redirect('/tasks');
    }
}
