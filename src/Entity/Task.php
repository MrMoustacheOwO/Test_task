<?php

class Task
{
    public ?int $id;
    public string $title;
    public ?string $description;
    public string $status;

    public function __construct(
        ?int $id,
        string $title,
        ?string $description,
        string $status
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->status = $status;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? null,
            $data['title'],
            $data['description'] ?? null,
            $data['status'] ?? 'new'
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
        ];
    }
}
