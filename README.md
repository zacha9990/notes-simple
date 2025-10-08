# 📝 Notepad App - Collaborative Note Taking Application

A modern, feature-rich note-taking web application built with Laravel 8 and PostgreSQL. Create, share, and collaborate on notes with granular permission controls.

![Laravel](https://img.shields.io/badge/Laravel-8.75-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.3|8.0-777BB4?style=flat-square&logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Database-336791?style=flat-square&logo=postgresql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.1.0-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)

## ✨ Features

### 🔐 Authentication
- User registration and login
- Secure password hashing
- Session management with "Remember Me" option
- Built with Laravel Breeze

### 📄 Note Management
- **Create** notes with title and content
- **Read** notes with markdown support
- **Update** notes with rich text editing
- **Delete** notes (soft delete with recovery option)
- Markdown rendering for formatted content

### 🤝 Collaboration Features
- **Share notes** with specific users via email
- **Granular permissions**: View-only or Edit access
- **Track sharing**: See who shared the note
- **Revoke access** anytime
- **Public sharing**: Generate shareable public links

### 💬 Comments System
- Add comments to any note you can view
- Delete your own comments
- Note owners can moderate all comments
- Real-time timestamps with human-readable format

### 🔒 Security & Authorization
- Policy-based authorization
- Owner-only operations (delete, share management)
- Permission-based editing
- Protected routes with middleware
- CSRF protection

## 🛠️ Tech Stack

### Backend
- **Laravel 8.75** - PHP Framework
- **PostgreSQL** - Primary Database
- **Laravel Breeze** - Authentication scaffolding
- **Laravel Sanctum** - API authentication
- **Eloquent ORM** - Database interactions

### Frontend
- **Tailwind CSS 3.1.0** - Utility-first CSS framework
- **Alpine.js 3.4.2** - Lightweight JavaScript framework
- **Blade Templates** - Laravel templating engine
- **@tailwindcss/forms** - Form styling plugin
- **@tailwindcss/typography** - Prose/markdown styling

### Build Tools
- **Laravel Mix 6.0.6** - Asset compilation
- **PostCSS & Autoprefixer** - CSS processing
- **Webpack** - Module bundler

## 📋 Prerequisites

- PHP >= 7.3 or 8.0
- Composer
- Node.js >= 14.x & NPM
- PostgreSQL >= 12.x

## 🚀 Installation

### 1. Clone the repository
```bash
git clone <repository-url>
cd notepad-app
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Install Node dependencies
```bash
npm install
```

### 4. Environment setup
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configure database
Edit `.env` file:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=noteapp_db
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

### 6. Create database
```bash
createdb noteapp_db
# or use PostgreSQL client
psql -U postgres -c "CREATE DATABASE noteapp_db;"
```

### 7. Run migrations
```bash
php artisan migrate
```

### 8. Compile assets
```bash
# Development
npm run dev

# Production
npm run prod

# Watch mode (auto-compile on changes)
npm run watch
```

### 9. Start development server
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 📁 Project Structure

```
notepad-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CommentController.php
│   │   │   ├── NoteController.php
│   │   │   ├── NoteShareController.php
│   │   │   └── PublicNoteController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Comment.php
│   │   ├── Note.php
│   │   └── User.php
│   ├── Policies/
│   │   └── NotePolicy.php
│   └── Providers/
│       └── AuthServiceProvider.php
├── database/
│   └── migrations/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php
│   │   │   ├── guest.blade.php
│   │   │   ├── navigation.blade.php
│   │   │   └── flash.blade.php
│   │   ├── notes/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   └── public/
│   │       └── show.blade.php
│   └── css/
├── routes/
│   ├── web.php
│   └── auth.php
├── tailwind.config.js
├── package.json
└── composer.json
```

## 🗄️ Database Schema

### Tables

#### `users`
- User authentication and profile information
- Email must be unique

#### `notes`
- Stores note title, content, and metadata
- Supports soft deletes
- UUID for public sharing

#### `note_user` (Pivot Table)
- Many-to-many relationship between users and notes
- Permissions: `view` or `edit`
- Tracks who shared the note

#### `comments`
- Comments on notes
- Linked to user and note
- Cascade delete with parent note

### Relationships
- **User → Notes**: One-to-Many (ownership)
- **User ↔ Notes**: Many-to-Many (sharing)
- **Note → Comments**: One-to-Many
- **User → Comments**: One-to-Many

## 🎯 Usage Guide

### Creating a Note
1. Click "Tambah Catatan" button
2. Enter title and content
3. Click "Simpan"

### Sharing a Note
1. Open note detail page
2. Scroll to "Bagikan catatan ini" section
3. Enter recipient's email
4. Select permission (View or Edit)
5. Click "Bagikan"

### Making Note Public
1. Open note detail page
2. Click "🌐 Bagikan ke Publik" button
3. Copy the generated public URL
4. Share URL with anyone (no login required)

### Adding Comments
1. View any note you have access to
2. Scroll to comments section
3. Write your comment
4. Click "Kirim"

## 🔐 Permission System

| Action | Owner | Shared (View) | Shared (Edit) | Public |
|--------|-------|---------------|---------------|--------|
| View   | ✅    | ✅            | ✅            | ✅     |
| Edit   | ✅    | ❌            | ✅            | ❌     |
| Delete | ✅    | ❌            | ❌            | ❌     |
| Share  | ✅    | ❌            | ❌            | ❌     |
| Comment| ✅    | ✅            | ✅            | ❌     |

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test --filter=NoteTest

# With coverage
php artisan test --coverage
```

## 📝 Available Scripts

```bash
# Development
npm run dev          # Compile assets for development
npm run watch        # Watch and auto-compile on changes
npm run hot          # Hot module replacement

# Production
npm run prod         # Compile and minify for production

# Laravel
php artisan serve    # Start development server
php artisan migrate  # Run migrations
php artisan tinker   # Laravel REPL
```

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Author

Created with ❤️ by Zacharias Hendrik

## 🐛 Bug Reports

If you discover any bugs, please create an issue on GitHub with:
- Description of the bug
- Steps to reproduce
- Expected behavior
- Screenshots (if applicable)

## 📧 Contact

For questions or support, please contact: [your-email@example.com]

## 🙏 Acknowledgments

- Laravel Framework Team
- Tailwind CSS Team
- Alpine.js Team
- All contributors

---

**Note**: This application is for educational/demonstration purposes. Please ensure proper security measures before deploying to production.
