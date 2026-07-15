# Laravel Personal Journal

This is a Laravel project I built to better understand authentication, relationships, and multi-user applications in Laravel.

The application is a personal journal where users can register, log in, create journal entries, update them, delete them, and view only their own entries.

---

## Project Purpose

The main goal of this project is learning by practice. It focuses on how Laravel handles user authentication, ownership, and relationships between models.

The project covers:

- user authentication with Laravel Breeze
- one-to-many relationships
- foreign keys and ownership
- protecting user data
- searching records
- sorting records
- paginating results
- using factories for generating test data
- building authenticated CRUD applications

---

## Features

- User registration
- User login and logout
- View personal journal entries
- Create a new journal entry
- View a single journal entry
- Edit an existing journal entry
- Delete a journal entry
- Search journal entries
- Sort journal entries
- Pagination
- Mood tracking for journal entries
- User ownership and access control

---

## Journal Entry Fields

Each journal entry contains:

- Title
- Content
- Mood
- Created timestamp
- Updated timestamp
- User ownership

Supported moods include:

- 😊 Happy
- 😐 Neutral
- 😔 Sad
- 🤩 Excited
- 😫 Stressed

---

## Tech Stack

- Laravel
- PHP
- Laravel Breeze
- Blade
- Eloquent ORM
- SQLite
- Tailwind CSS
- Vite

---

## Main Files

- `routes/web.php` - defines the application routes
- `app/Http/Controllers/JournalEntryController.php` - handles journal entry CRUD operations
- `app/Models/JournalEntry.php` - represents the journal entry model
- `app/Models/User.php` - defines the user relationship with journal entries
- `database/migrations/*create_journal_entries_table.php` - creates the journal entries table
- `database/factories/JournalEntryFactory.php` - generates test journal data
- `resources/views/entries/` - contains the journal pages
- `resources/views/layouts/` - contains Breeze layout files

---

## Database Relationships

This project introduces Laravel relationships.

A user can have many journal entries:

```php
$user->journalEntries();
```

A journal entry belongs to a single user:

```php
$entry->user();
```

This relationship automatically handles ownership and data access throughout the application.

---

## Getting Started

Clone the project and install dependencies:

```bash
composer install
npm install
```

Create your environment file:

```bash
cp .env.example .env
php artisan key:generate
```

Run the database migrations:

```bash
php artisan migrate
```

Start the development server:

```bash
php artisan serve
```

In a separate terminal, start Vite:

```bash
npm run dev
```

Then visit:

```text
http://127.0.0.1:8000
```

---

## Creating a User

Register a new account from:

```text
http://127.0.0.1:8000/register
```

Once logged in, users can create and manage their own journal entries.

---

## Generating Test Data

This project uses Laravel Factories to generate realistic test data.

Open Tinker:

```bash
php artisan tinker
```

Generate entries for a user:

```php
$user = App\Models\User::first();

$user->journalEntries()->createMany(
    App\Models\JournalEntry::factory()
        ->count(100)
        ->make()
        ->toArray()
);
```

This creates 100 journal entries belonging to the selected user.

---

## What I Practiced

Through this project, I practiced several important Laravel concepts.

### Authentication

- User registration
- User login and logout
- Protected routes
- Session management

### Relationships

- One-to-many relationships
- Foreign keys
- Model ownership

### CRUD Operations

- **Create** - creating new journal entries
- **Read** - viewing journal entries
- **Update** - editing existing entries
- **Delete** - removing entries

### Data Retrieval

- Searching entries
- Sorting entries
- Pagination
- Query string preservation

### Authorization

- Restricting users to their own entries
- Preventing unauthorized access to other users' data

---

## Learning Outcome

This project serves as a hands-on introduction to building authenticated, database-backed, multi-user Laravel applications and provides a strong foundation for more advanced concepts such as:

- Policies
- Middleware
- Notifications
- Queues
- Roles and Permissions
- SaaS Applications
- API Development

---