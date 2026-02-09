<?php

class TaskRepository
{
    public function __construct(private PDO $pdo) {}

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM tasks");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

        return $task ?: null;
    }

    public function create(Task $task): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $task->title,
            $task->description,
            $task->status
        ]);
    }

    public function update(int $id, Task $task): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE tasks SET title = ?, description = ?, status = ? WHERE id = ?"
        );

        $stmt->execute([
            $task->title,
            $task->description,
            $task->status,
            $id
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }
}
