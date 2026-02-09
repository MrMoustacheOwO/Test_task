# Task REST API (PHP + Docker + MySQL)

Тестовое задание: реализация REST API для управления задачами (CRUD)  
Стек: **PHP 8.2, MySQL 8, Docker, Docker Compose**

---

## 📌 Функциональность

Реализовано REST API для сущности `Task` со следующими операциями:

- Создание задачи
- Получение списка задач
- Получение одной задачи
- Обновление задачи
- Удаление задачи

Каждая задача содержит поля:
- `id`
- `title`
- `description`
- `status` (`new`, `in_progress`, `done`)
- `created_at`

Добавлена базовая валидация входных данных.


---

## 🐳 Запуск проекта (через Docker)

### 1. Требования

- Docker Desktop
- Git
- Свободный порт `8000`

---

### 2. Клонирование репозитория

```bash
git clone https://github.com/MrMoustacheOwO/Test_task.git
cd Test_task
```
### 3. Создание таблицы в PowerShell

```bash
docker exec -it php_tasks_db mysql -uroot -proot
```
```sql
USE tasks_api;

CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  status ENUM('new','in_progress','done') DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 4. Проверка работоспособности

Проверка списка задач

```bash
Invoke-RestMethod http://localhost:8000/tasks
```

Создание задачи

```bash
Invoke-RestMethod -Uri http://localhost:8000/tasks `
-Method POST `
-Headers @{ "Content-Type" = "application/json" } `
-Body '{ "title": "First task", "description": "Test task", "status": "new" }'
```

Получение задачи по ID

```bash
Invoke-RestMethod http://localhost:8000/tasks/1
```

Обновление задачи

```bash
Invoke-RestMethod -Uri http://localhost:8000/tasks/1 `
-Method PUT `
-Headers @{ "Content-Type" = "application/json" } `
-Body '{ "title": "Updated task", "status": "done" }'
```
Удаление задачи

```bash
Invoke-RestMethod -Uri http://localhost:8000/tasks/1 `
-Method DELETE
```
