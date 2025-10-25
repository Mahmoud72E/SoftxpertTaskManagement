# 🧾 Task Management System API

A **Laravel-based RESTful backend API** for managing **tasks**, **dependencies**, and **role-based permissions**.
Built with best practices for scalability, clean architecture, and testability — following a **service–repository pattern** and **policy-based authorization**.

---

## 🚀 Features

* 🔐 JWT Authentication (Login / Logout)
* 👥 Role-based access control (Manager / User)
* 📝 CRUD for Tasks
* 🔁 Task dependencies (a task cannot be completed until all dependencies are completed)
* 📅 Filter tasks by status, due date range, or assigned user
* 🧩 Service and Repository architecture
* ⚙️ Comprehensive Request Validation
* 🧠 Authorization via Policies
* 🧪 PHPUnit unit and feature tests
* 🐳 Docker-ready containerization setup (optional)

---

## 🛠️ Tech Stack

| Layer                | Tool                       |
| -------------------- | -------------------------- |
| **Framework**        | Laravel 12                 |
| **Language**         | PHP 8.3+                   |
| **Database**         | MySQL / MariaDB            |
| **Auth**             | JWT (tymon/jwt-auth)       |
| **Testing**          | PHPUnit                    |
| **Architecture**     | Service–Repository Pattern |
| **Authorization**    | Laravel Policies           |

---

## 📦 Installation

### 1. Clone the repository

```bash
git clone https://github.com/Mahmoud72E/SoftxpertTaskManagement.git
cd SoftxpertTaskManagement
```

### 2. Install dependencies

```bash
composer install
```

### 3. Copy environment file and configure

```bash
cp .env.example .env
```

Update `.env`:

```dotenv
APP_NAME="Task Management API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management_db
DB_USERNAME=root
DB_PASSWORD=

JWT_SECRET=
```

### 4. Generate keys

```bash
php artisan key:generate
php artisan jwt:secret
```

### 5. Run migrations and seeders

```bash
php artisan migrate --seed
```

✅ A default manager and users will be seeded automatically:

```
Manager: manager@example.com / password
User: user1@example.com / password
```

---

## ⚙️ Core Models

| Model            | Description                                                           |
| ---------------- | --------------------------------------------------------------------- |
| `User`           | Application user (either manager or user)                             |
| `Task`           | A task entity with title, description, status, due date, and assignee |
| `TaskDependency` | Pivot table representing dependencies between tasks                   |

---

## 🔑 Authentication Flow

1. **Login (JWT):**

   * Endpoint: `POST /api/auth/login`
   * Body:

     ```json
     {
       "email": "manager@example.com",
       "password": "password"
     }
     ```
   * Returns JWT token.

2. **Use token for further requests:**

   ```http
   Authorization: Bearer <token>
   ```

3. **Logout:**

   * `POST /api/auth/logout`

---

## 🧭 API Endpoints Overview

| Method | Endpoint                       | Description                                                  | Role               |
| ------ | ------------------------------ | ------------------------------------------------------------ | ------------------ |
| POST   | `/api/auth/login`                   | User login                                                   | All                |
| POST   | `/api/tasks`                   | Create new task                                              | Manager            |
| GET    | `/api/tasks`                   | List all tasks (with filters)                                | Manager / User     |
| GET    | `/api/tasks/{id}`              | Get specific task details                                    | Manager / Assignee |
| PUT    | `/api/tasks/{id}`              | Update task (title, description, due date, assignee, status) | Manager / Assignee |
| GET    | `/api/tasks/{id}/dependencies` | Get task dependencies                                        | Manager / Assignee |
| DELETE   | `/api/tasks/{id}/dependencies/{id}` | delete task dependencies                                        | Manager |

---

## 🧩 Key Business Rules

| Rule                | Description                                                                       |
| ------------------- | --------------------------------------------------------------------------------- |
| 🧍 **Managers**     | Can create, update, and assign tasks.                                             |
| 👨‍💼 **Users**     | Can view only their assigned tasks and update only the status.                    |
| 🔗 **Dependencies** | A task cannot be marked as `completed` until all dependent tasks are `completed`. |
| 📅 **Filters**      | Tasks can be filtered by status, due date range, or assigned user.                |

---

## 🧠 Architecture

```
app/
 ├─ Http/
 │   ├─ Controllers/
 │   │   ├─ AuthController.php
 │   │   └─ Api/
 │   │       ├─ TaskController.php
 │   │       └─ TaskDependencyController.php
 │   ├─ Middleware/
 │   │   └─ EnsureUserHasRole.php
 │   └─ Requests/
 │       ├─ LoginRequest.php
 │       ├─ StoreTaskRequest.php
 │       └─ UpdateTaskRequest.php
 │
 ├─ Models/
 │   ├─ Scopes
 │   │   └─ UserTaskScope.php
 │   ├─ User.php
 │   └─ Task.php
 │
 ├─ Services/
 │   └─ TaskService.php
 │
 ├─ Repositories/
 │   ├─ Contracts/
 │   │   └─ TaskRepositoryInterface.php
 │   └─ Eloquent/
 │       └─ TaskRepository.php
 │
 ├─ Policies/
 │   └─ TaskPolicy.php
 │
 ├─ Events/
 │   └─ TaskCompleted.php
 │
 ├─ Listeners/
 │   └─ CheckDependentTasksListener.php
 │
 └─ Rules/
     └─ DependenciesAreCompleted.php
```

---

## 🧩 Example: Task Flow

1. **Manager creates task**

   * `POST /api/tasks`
2. **Manager assigns task to user**

   * `PUT /api/tasks/{id}` with `"assignee_id": 3`
3. **User updates task status**

   * `PUT /api/tasks/{id}` with `"status": "completed"`
   * `DependenciesAreCompleted` Rule ensures dependencies are satisfied
4. **Event fired:** `TaskCompleted`
5. **Listener executed:** `CheckDependentTasksListener` → automatically checks if dependent tasks can be unlocked

---

## 🧪 Testing

### Run All Tests

```bash
php artisan test
```

### Focused Tests

| Test File                  | Purpose                                                      |
| -------------------------- | ------------------------------------------------------------ |
| `TaskServiceTest.php`      | Validates service-level logic for create/update/dependencies |
| `AuthTest.php`             | Verifies JWT authentication flow                             |
| `TaskCrudTest.php`         | Full CRUD test flow for Manager and User roles               |


---

## 📊 ERD Summary

```text
users ───< tasks >───< task_dependencies >─── tasks
```

See the full [ERD.png](./ERD.png) file for a detailed diagram.

---

## 📦 Postman Collection

See the full [TaskManagement.json](./SoftxpertTaskManagement.postman_collection.json) file for testing.

---

## 🧱 Example Seed Data

| Role    | Email                                             | Password |
| ------- | ------------------------------------------------- | -------- |
| Manager | [manager@example.com](mailto:manager@example.com) | password |
| User    | [user1@example.com](mailto:user1@example.com)     | password |

---

## 🧰 Useful Artisan Commands

```bash
php artisan migrate:fresh --seed
php artisan serve
php artisan tinker
```

---

## 💡 Contributing

1. Fork this repository
2. Create a new branch (`feature/new-module`)
3. Commit your changes
4. Push and open a Pull Request

---

## 🧑‍💻 Author

**Mahmoud Mohamed**
Senior Backend Developer — PHP / Laravel
🇪🇬 Egypt
[LinkedIn](https://www.linkedin.com/in/mahmoud-electron/) • [GitHub](https://github.com/Mahmoud72E)

---

> **“Clean code, clean mind — test always.”**
