# 🚀 Laravel Training

<p align="center">
  <strong>Practical Laravel Development Journey</strong>
</p>

<p align="center">
  A collection of practical Laravel projects, exercises, APIs, testing, authentication, integrations, background jobs, and backend development work.
</p>

---

## 👩🏻‍💻 About This Repository

This repository contains my practical Laravel training work, organized into weekly projects and milestones.

The training focuses on applying Laravel concepts through practical development tasks and real-world backend scenarios.

Throughout the training, I worked with:

- 🧩 PHP & Object-Oriented Programming
- 🌐 RESTful APIs
- 🔐 Authentication & Authorization
- 🗄️ Database Design & Eloquent ORM
- ⚡ Laravel Queues & Background Jobs
- 🔄 External API Integration
- 🛡️ Webhook Security & HMAC Verification
- 🧪 Automated Testing
- 📊 Blade Dashboards
- 📝 Structured Logging
- 🔁 Retry & Failure Handling
- 🌿 Git & GitHub Workflow

---

## 📚 Training Progress

| Week | Project | Main Focus |
|------|---------|------------|
| Week 1 | PHP OOP | Object-Oriented Programming |
| Week 2 | Laravel Development & Multi-Channel Catalog Sync | Laravel, APIs, Queues, Integration & Testing |

---

## 🏆 Featured Project — Multi-Channel Catalog Sync

One of the main practical projects in this repository is a Laravel-based catalog synchronization system.

The system synchronizes products with two independent mock external channels while keeping failures isolated between them.

### 🔥 Key Features

- 🔌 Two mock Channel APIs with different response formats
- 🔄 Catalog synchronization orchestration
- ⚙️ Independent synchronization Jobs
- 🛡️ Per-channel failure isolation
- 🔁 Retry with exponential backoff
- 📝 Structured synchronization logging
- 🗄️ Database synchronization status tracking
- 📊 Blade synchronization dashboard
- 🧪 Automated testing

### 🏗️ Architecture

```text
                    Product Catalog
                           |
                           v
                  +-----------------+
                  | SyncCatalogJob  |
                  +--------+--------+
                           |
              +------------+------------+
              |                         |
              v                         v
     +------------------+      +------------------+
     | SyncChannelAJob  |      | SyncChannelBJob  |
     +--------+---------+      +--------+---------+
              |                         |
              v                         v
        Channel A API             Channel B API
              |                         |
              +------------+------------+
                           |
                           v
                 Sync Status Database
                           |
                           v
                    Blade Dashboard
```

### 🧪 Testing

The project includes automated tests covering the synchronization system and dashboard.

The final test suite passes with:

```text
55 tests passed
127 assertions
```

Tests cover:

- Channel failure isolation
- Retry configuration
- Exponential backoff
- Structured logging
- Database synchronization status
- Channel A synchronization
- Channel B synchronization
- Catalog synchronization
- Dashboard status display
- Dashboard empty state
- Dashboard syncing state
- Multiple products

### 📊 Dashboard

The synchronization dashboard displays:

- Total synchronization records
- Successful synchronizations
- Failed synchronizations
- Currently syncing products
- Product name
- Channel
- Synchronization status
- Status message
- Last synchronization time

Full documentation for the project is available in:

👉 [Week2 README](Week2/README.md)

---

## 🛠️ Technologies

```text
PHP
Laravel
Laravel Queue
Eloquent ORM
Blade
REST APIs
HTTP Client
SQLite
Pest
Git
GitHub
```

---

## 🎯 Training Goals

This repository reflects practical experience with:

- Designing backend services
- Building and consuming APIs
- Working with databases and Eloquent ORM
- Handling external service failures
- Working with asynchronous jobs
- Implementing retry strategies
- Writing automated tests
- Tracking application state
- Building maintainable Laravel applications
- Using Git and GitHub for incremental development

---

## 📈 Skills Covered

| Area | Topics |
|------|--------|
| Backend | PHP, Laravel, MVC |
| Database | Eloquent, Migrations, Relationships |
| APIs | REST APIs, HTTP Client, External Integrations |
| Security | Authentication, Authorization, HMAC Webhooks |
| Background Processing | Queues, Jobs, Retry, Backoff |
| Testing | Unit Tests, Feature Tests, API Tests |
| Frontend | Blade, Dashboard Development |
| Monitoring | Structured Logging, Sync Status Tracking |
| Version Control | Git, GitHub |

---

## 📌 Repository Structure

```text
LaravelTraining/
│
├── Week1/
│   └── PHP OOP
│
└── Week2/
    ├── app/
    ├── database/
    ├── resources/
    ├── routes/
    ├── tests/
    └── README.md
```

---

## ⭐ Project Highlight

The Multi-Channel Catalog Sync project brings multiple backend concepts together into one practical system:

```text
Product Catalog
      ↓
Multiple Independent Channels
      ↓
Failure Isolation
      ↓
Retry & Backoff
      ↓
Structured Logging
      ↓
Database Status Tracking
      ↓
Blade Dashboard
      ↓
Automated Tests
```

This demonstrates how individual Laravel concepts can be combined to build a more reliable integration system.

---

## 📈 Development Approach

The projects in this repository were developed incrementally using Git.

Each major feature or milestone was committed separately to keep the development history organized and traceable.

The repository therefore shows the progression from individual Laravel concepts to a complete integration-focused project.

---

## 👩🏻‍💻 Developer

**Renad AlAli**

Software Engineering Graduate

Practical Laravel Training Repository
