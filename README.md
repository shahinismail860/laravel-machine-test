# 🤖 Laravel Senior Machine Test — AI-Assisted Task Management System

> Built by: Shahin Ismail
> Stack: Laravel 12, MySQL, Blade, Tailwind CSS, Repository Pattern, AI Integration (Mock + Real)
> Submission for: Adivinar Catalyst IT Solutions — Laravel Developer Position

---

## 📸 Screenshots

> Screenshots available in the `/screenshots` folder of this repository.

---

## 🏗️ Architecture

This application follows a strict **Clean Architecture** pattern with Repository Pattern, Service Layers, Policies, and Enums.

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── TaskController.php            ← Web CRUD controller (delegates to TaskService)
│   │   ├── DashboardController.php       ← Dashboard metrics controller
│   │   └── Api/
│   │       └── TaskApiController.php     ← REST API controller
│   ├── Requests/
│   │   ├── StoreTaskRequest.php          ← Validate task creation (Admin only)
│   │   ├── UpdateTaskRequest.php         ← Validate task update (role-aware rules)
│   │   └── UpdateTaskStatusRequest.php   ← Validate status-only update for API
│   └── Resources/
│       ├── TaskResource.php              ← API JSON response formatter
│       └── TaskCollection.php            ← API collection formatter
├── Models/
│   ├── Task.php                          ← Fillable fields, enum casts, filter scopes
│   └── User.php                          ← Role-aware methods, tasks relationship
├── Repositories/
│   ├── Contracts/
│   │   └── TaskRepositoryInterface.php   ← Defines all repository methods
│   ├── Eloquent/
│   │   └── TaskRepository.php            ← Eloquent implementation
│   └── Cached/
│       └── CachedTaskRepository.php      ← Decorator: caches all reads, flushes on write
├── Services/
│   ├── TaskService.php                   ← Business logic, transactions, AI job dispatch
│   └── AIService.php                     ← AI prompt creation, API calls, mock fallback
├── Policies/
│   └── TaskPolicy.php                    ← Gate-based authorization (Admin vs User)
├── Enums/
│   ├── TaskPriority.php                  ← low | medium | high
│   └── TaskStatus.php                    ← pending | in_progress | completed
├── Jobs/
│   └── ProcessTaskAISummary.php          ← Queued job for async AI processing
└── Providers/
    └── RepositoryServiceProvider.php     ← Binds interface → CachedTaskRepository
```

### Data Flow
```
HTTP Request
  → FormRequest (validation)
  → Controller (authorize + delegate)
    → TaskService (business logic + transactions)
      → TaskRepositoryInterface (data contract)
        → CachedTaskRepository (cache layer)
          → TaskRepository (Eloquent queries)
      → ProcessTaskAISummary::dispatch() (async)
        → AIService::generateSummary() (AI call)
          → TaskRepository::update() (save result)
```

---

## 🤖 AI Integration

### How It Works

The `AIService` is responsible for generating a **natural language summary** and determining **AI-suggested priority** for any task.

**Prompt sent to AI:**
```
System: You are an AI assistant. Analyze the task title and description provided.
Generate a concise, professional summary (1-2 sentences).
Determine priority (low/medium/high) based on urgency and impact keywords.
Respond ONLY with valid JSON: { "ai_summary": "...", "ai_priority": "low|medium|high" }

User: Task Title: {title}
      Task Description: {description}
```

### Supported Providers (configure via `.env`)

| Provider | ENV Variable | Model Default |
|----------|-------------|---------------|
| OpenAI   | `AI_PROVIDER=openai` | `gpt-4o-mini` |
| Gemini   | `AI_PROVIDER=gemini` | `gemini-1.5-flash` |
| Claude   | `AI_PROVIDER=claude` | `claude-3-5-sonnet-20241022` |
| **Mock** | `AI_PROVIDER=mock` (default) | Heuristic analysis |

### Mock Fallback

When no API key is configured (`AI_PROVIDER=mock` or empty `AI_API_KEY`), the system automatically uses a **heuristic mock fallback** that:
- Analyses task title and description for urgency keywords (`critical`, `urgent`, `asap`, `blocker` → `high` priority)
- Generates a realistic, context-aware summary sentence from the task content
- Always produces a valid response without requiring internet access

### Queue Processing

AI generation is dispatched as a **background queue job** (`ProcessTaskAISummary`) to keep HTTP responses fast:

```
POST /tasks → task saved to DB → job dispatched → HTTP response (fast)
                                    ↓ (async, via queue worker)
                              AIService::generateSummary()
                                    ↓
                              task.ai_summary + task.ai_priority updated
```

Run the queue worker: `php artisan queue:work`

---

## 🔒 Security

### Policies (`TaskPolicy`)

| Action | Admin | User |
|--------|-------|------|
| `viewAny` | ✅ All tasks | ✅ Own tasks only |
| `view` | ✅ Any task | ✅ Own tasks only |
| `create` | ✅ | ❌ Forbidden |
| `update` | ✅ Any field | ✅ Status only |
| `delete` | ✅ | ❌ Forbidden |

### Validation
- All inputs validated via dedicated `FormRequest` classes
- Enums enforced at validation layer using `Illuminate\Validation\Rules\Enum`
- API endpoints use Laravel Sanctum authentication

---

## 📊 Repository Caching

The `CachedTaskRepository` wraps the base `TaskRepository` using the **Decorator pattern**:

- `all()` → cached for 10 minutes per unique filter/page combination
- `find()` → cached for 10 minutes per task ID
- `getMetrics()` → cached for 10 minutes
- `create()` / `update()` / `delete()` → **flush cache automatically**

Configure: `REPOSITORY_CACHE_ENABLED=true` in `.env`

---

## 🚀 API Endpoints

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/tasks` | Sanctum | List tasks (filtered) |
| POST | `/api/tasks` | Sanctum (Admin) | Create a new task |
| PATCH | `/api/tasks/{id}/status` | Sanctum | Update task status |
| GET | `/api/tasks/{id}/ai-summary` | Sanctum | Refresh & return AI summary |

---

## 🛠️ Setup Instructions

### Prerequisites
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js 20+ (for asset compilation, optional)

### 1. Clone & Install

```bash
git clone <your-repo-url>
cd laravel-machine-test
composer install
```

### 2. Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_machine_test
DB_USERNAME=root
DB_PASSWORD=
```

Optional — Configure AI provider:
```env
AI_PROVIDER=mock        # mock | openai | gemini | claude
AI_API_KEY=             # Your API key
AI_MODEL=               # Optional: override the default model
QUEUE_AI_JOBS=true      # true = async queue | false = synchronous
REPOSITORY_CACHE_ENABLED=true
```

### 3. Run Migrations & Seed

```bash
php artisan migrate --seed
```

This creates:
- **Admin**: `admin@taskmanager.com` / `password`
- **User 1**: `jane@taskmanager.com` / `password`
- **User 2**: `john@taskmanager.com` / `password`
- 6 sample tasks with AI summaries pre-populated

### 4. Start the Application

```bash
# Terminal 1: Web server
php artisan serve

# Terminal 2: Queue worker (for async AI jobs)
php artisan queue:work
```

Visit: http://localhost:8000

---

## 🐳 Docker Setup

```bash
# Build and start all services
docker-compose up -d --build

# Run migrations inside container
docker-compose exec app php artisan migrate --seed
```

Services:
- **app** → Laravel web server on port `8000`
- **queue** → Queue worker for AI jobs
- **db** → MySQL 8.0 on port `3307`

---

## 🧪 Running Tests

```bash
php artisan test
```

Test coverage includes:
- ✅ Guest redirect enforcement
- ✅ Admin vs User policy enforcement
- ✅ Task CRUD authorization
- ✅ API authentication guards
- ✅ API response structure validation
- ✅ Form validation error handling

---

## ✅ Submission Checklist

- [x] **Git repository** — Clean commits with descriptive messages
- [x] **README** — Architecture + AI explanation (this file)
- [x] **Screenshots** — Available in `/screenshots` folder
- [x] **.env.example** — Pre-configured with all required variables

### Mandatory Requirements
- [x] Repository Pattern (`TaskRepositoryInterface`, `TaskRepository`)
- [x] No direct Eloquent calls in controllers
- [x] Service layer (`TaskService`, `AIService`)
- [x] AI integration (Mock fallback + real API support)
- [x] Policies (`TaskPolicy`) with Gate checks
- [x] Clean folder structure (as per spec)
- [x] Laravel Breeze authentication
- [x] Admin & User roles
- [x] Task fields: title, description, priority (enum), status (enum), due_date, assigned_to, ai_summary, ai_priority
- [x] API Endpoints (GET /api/tasks, POST /api/tasks, PATCH status, GET ai-summary)
- [x] Form Request validation
- [x] API Resources

### Bonus Features
- [x] **Queued AI Job** (`ProcessTaskAISummary`)
- [x] **Repository Caching** (`CachedTaskRepository` decorator)
- [x] **Feature Tests** (`tests/Feature/TaskTest.php`)
- [x] **Docker** (`Dockerfile` + `docker-compose.yml`)
- [x] **Clean commits**

---

## 📁 Auto-Reject Check

| Rule | Status |
|------|--------|
| No repository layer | ✅ Repository layer fully implemented |
| Direct model usage in controller | ✅ All data access via TaskService → Repository |
| No AI integration | ✅ AIService with mock + real API support |
| No policies | ✅ TaskPolicy registered and enforced |
| Poor folder structure | ✅ Exactly matches required architecture |
