<p align="center">
  <img src="https://img.shields.io/badge/PitchFlow-Deal%20Flow%20Terminal-0a1628?style=for-the-badge&labelColor=0d2137&color=1e6fa8" alt="PitchFlow" />
</p>

<h1 align="center">PitchFlow — Institutional Deal Flow Terminal</h1>

<p align="center">
  A professional-grade deal memorandum platform for institutional investors and high-growth startups.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat-square&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/License-MIT-green?style=flat-square" />
</p>

---

## Overview

**PitchFlow** is a dark-themed, premium deal-flow management platform that bridges the gap between ambitious entrepreneurs and institutional-grade investors. Built on Laravel, it provides a structured environment where startups can submit professional investment memoranda and investors can analyze, track, and communicate about deals in real-time.

---

## ✨ Key Features

### For Entrepreneurs
- **Professional Deal Entry** — Multi-section pitch creation with company details, financial targets, key growth milestones, and capital deployment strategy
- **Target Valuation Setting** — Define the valuation basis that drives real-time equity calculations for investors
- **Use of Funds Breakdown** — Clearly communicate capital allocation strategy to investors

### For Investors
- **Institutional Deal Feed** — Clean, full-width pipeline view showing all active deal memoranda
- **Dynamic Allocation Simulator** — Real-time equity stake and projected exit value calculations based on startup valuation
- **Watchlist Management** — Save and track high-interest deals across sessions
- **Direct Messaging** — Real-time in-app chat between investors and entrepreneurs, scoped per pitch

### Platform
- **Premium Navy-Black UI** — Deep bluish-black aesthetic with subtle grain texture, designed for focused deal analysis
- **Role-Based Access Control** — Separate entrepreneur and investor flows with strict server-side authorization
- **Session-Based Authentication** — Secure login with "Remember Me" functionality using long-lived tokens

---

## 🗄️ Database Schema

| Table | Purpose |
|---|---|
| `users` | Authenticated users with `role` (entrepreneur / investor) |
| `pitches` | Deal memoranda with valuation, highlights, and fund allocation data |
| `watchlist` | Investor-to-pitch bookmarks |
| `messages` | Per-pitch direct messaging between users |

### Pitches Table — Key Fields

| Column | Type | Description |
|---|---|---|
| `title` | string | Company / startup name |
| `industry` | string | Sector / vertical |
| `funding_required` | decimal | Capital raise target (USD) |
| `target_valuation` | decimal | Pre-money valuation used for equity simulation |
| `description` | text | Full pitch narrative |
| `key_highlights` | JSON | Up to 3 key growth milestones or traction points |
| `use_of_funds` | text | Capital allocation breakdown |
| `website_url` | string | Company website |

---

## 🚀 Installation

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL 8.0+
- Node.js & NPM (for asset compilation)
- XAMPP / Laravel Valet / any local PHP environment

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/nexus-laravel.git
cd nexus-laravel
```

**2. Install PHP dependencies**
```bash
composer install
```

**3. Install Node dependencies**
```bash
npm install
```

**4. Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nexus_laravel
DB_USERNAME=root
DB_PASSWORD=
```

**5. Run database migrations**
```bash
php artisan migrate
```

**6. Serve the application**
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`.

---

## 🏗️ Architecture

```
nexus-laravel/
├── app/
│   └── Http/
│       └── Controllers/
│           └── NexusController.php     # Core application controller
├── database/
│   └── migrations/                     # All DB schema migrations
├── resources/
│   └── views/
│       ├── welcome.blade.php           # Landing page
│       ├── auth-portal.blade.php       # Login / Registration
│       ├── dashboard.blade.php         # Main deal pipeline feed
│       ├── create-pitch.blade.php      # Professional pitch submission form
│       └── pitch-detail.blade.php      # Deal detail + allocation simulator + chat
└── routes/
    └── web.php                         # All application routes
```

---

## 🔌 API / Routes Reference

| Method | Route | Description |
|---|---|---|
| `GET` | `/` | Landing page |
| `GET` | `/portal-auth` | Login & registration portal |
| `POST` | `/portal-auth/signin` | Authenticate user |
| `POST` | `/portal-auth/signup` | Register new user |
| `GET` | `/dashboard` | Main deal feed (auth required) |
| `GET` | `/pitch/create` | New pitch form (entrepreneur only) |
| `POST` | `/pitch/store` | Submit new pitch (entrepreneur only) |
| `GET` | `/pitch/{id}` | View pitch detail & simulator |
| `POST` | `/pitch/{id}/watchlist` | Toggle watchlist (investor only) |
| `GET` | `/chat/conversations` | List all user conversations |
| `GET` | `/chat/messages/{pitch_id}/{user_id}` | Fetch messages for a conversation |
| `POST` | `/chat/send` | Send a message |
| `GET` | `/chat/unread-count` | Get unread message count |
| `POST` | `/chat/mark-read` | Mark conversation as read |
| `GET` | `/logout` | Destroy session and logout |

---

## 🔒 Security

- Passwords are hashed using **bcrypt** via Laravel's `Hash` facade
- All authenticated routes check `Session::has('user_id')` server-side
- Role-based authorization enforced at the controller level (not just UI)
- CSRF protection enabled on all POST routes via Laravel's default middleware

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
