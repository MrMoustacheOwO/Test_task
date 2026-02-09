<?php

class TaskController
{
    public function __construct(private TaskRepository $repository) {}

    public function index(): void
    {
        echo json_encode($this->repository->findAll());
    }

    public function show(int $id): void
    {
        $task = $this->repository->findById($id);

        if (!$task) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            return;
        }

        echo json_encode($task);
    }

    public function store(): void
    {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $errors = TaskValidator::validate($data);

        if ($errors) {
            http_response_code(422);
            echo json_encode(['errors' => $errors]);
            return;
        }

        $task = Task::fromArray($data);
        $this->repository->create($task);

        http_response_code(201);
        echo json_encode(['message' => 'Task created']);
    }

    public function update(int $id): void
    {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $errors = TaskValidator::validate($data);

        if ($errors) {
            http_response_code(422);
            echo json_encode(['errors' => $errors]);
            return;
        }

        $task = Task::fromArray($data);

        if (!$this->repository->update($id, $task)) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            return;
        }

        echo json_encode(['message' => 'Task updated']);
    }

    public function delete(int $id): void
    {
        if (!$this->repository->delete($id)) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            return;
        }

        echo json_encode(['message' => 'Task deleted']);
    }
}
