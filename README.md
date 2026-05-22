# Synapse — College Knowledge Platform

A full-stack knowledge-sharing platform built for college students. Share articles, ask questions, upload documents, run polls, and follow peers across subjects like DSA, DBMS, OS, and ML.

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 13 (PHP 8.3+) |
| Database | PostgreSQL 14+ |
| Frontend | Blade, Alpine.js v3, Tailwind CSS v3 |
| Rich Text | TipTap v3 |
| File Storage | Cloudinary |
| Auth | Laravel Breeze + Google OAuth (Socialite) |
| Build Tool | Vite 6 |
| Node | v18+ (tested on v24) |

---

## Prerequisites

Install these before starting:

- **PHP 8.3+** with extensions: `pdo_pgsql`, `pgsql`, `gd`, `mbstring`, `xml`, `zip`, `fileinfo`
- **Composer** v2 — https://getcomposer.org
- **PostgreSQL 14+** — https://www.postgresql.org/download
- **Node.js 18+** — https://nodejs.org
- **Git**

---

## Quick Setup (5 steps)

### 1. Clone & install dependencies

```bash
git clone https://github.com/your-username/synapse.git
cd synapse

composer install
npm install
```

### 2. Environment file

```bash
cp .env.example .env
php artisan key:generate
```

Then open `.env` and fill in the values described below.

### 3. Create the database

Open your PostgreSQL client (psql, pgAdmin, TablePlus, etc.) and run:

```sql
CREATE DATABASE synapse_dev;
```

### 4. Run migrations + seed demo data

```bash
php artisan migrate
php artisan db:seed
```

This seeds 8 subjects, 6 users, 6 articles, 7 questions, 4 documents, votes, bookmarks, follows, badges, and notifications.

### 5. Build assets and start the server

```bash
npm run build          # production build
php artisan serve      # http://127.0.0.1:8000
```

**Or for development (hot reload):**

```bash
npm run dev &
php artisan serve
```

---

## Environment Configuration

Full `.env` reference — copy `.env.example`, then fill these in:

### App

```env
APP_NAME=Synapse
APP_ENV=local
APP_KEY=                          # auto-filled by: php artisan key:generate
APP_DEBUG=true
APP_URL=http://localhost:8000     # must match Google OAuth redirect URI
```

### Database (PostgreSQL)

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=synapse_dev           # the database you created above
DB_USERNAME=postgres              # your PostgreSQL username
DB_PASSWORD=your_password         # your PostgreSQL password
DB_SSLMODE=disable                # 'disable' for local, 'require' for production
```

### Google OAuth (for "Sign in with Google")

1. Go to https://console.cloud.google.com
2. Create a project → APIs & Services → Credentials → Create OAuth Client ID
3. Application type: **Web application**
4. Authorised redirect URI: `http://localhost:8000/auth/google/callback`
5. Copy the Client ID and Secret

```env
GOOGLE_CLIENT_ID=your-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

> **Note:** Google OAuth is optional. Email/password login works without it. Just leave these blank and the "Sign in with Google" button will redirect to the login page instead.

### Cloudinary (for file/document uploads)

Used for PDFs, DOCXs, PPTs, etc. uploaded to the Documents section.

1. Sign up at https://cloudinary.com (free tier is enough)
2. Dashboard → Settings → API Keys → Copy Cloud Name, API Key, API Secret

```env
CLOUDINARY_CLOUD_NAME=your-cloud-name
CLOUDINARY_API_KEY=your-api-key
CLOUDINARY_API_SECRET=your-api-secret
CLOUDINARY_URL=cloudinary://your-api-key:your-api-secret@your-cloud-name
```

> **Note:** Cloudinary is only required for uploading new documents. The demo data uses publicly hosted PDFs, so the seeded documents will preview fine without Cloudinary configured.

### Mail (optional — for email verification)

For local development, use the `log` driver — emails are written to `storage/logs/laravel.log` instead of actually sent:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@synapse.dev"
MAIL_FROM_NAME="Synapse"
```

For real email, swap to `smtp` and fill in host/port/credentials.

### Sessions & Cache

These defaults work out-of-the-box with no extra services:

```env
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

---

## Demo Data

After running `php artisan db:seed`, the database contains:

### Users (all passwords: `password`)

| Email | Name | Role | Rep |
|-------|------|------|-----|
| `admin@synapse.dev` | Admin User | Admin | 1200 |
| `priya@synapse.dev` | Priya Singh | Moderator | 840 |
| `rahul@synapse.dev` | Rahul Verma | Moderator | 620 |
| `sneha@synapse.dev` | Sneha Patel | User | 510 |
| `ankit@synapse.dev` | Ankit Sharma | User | 390 |
| `aditya@synapse.dev` | Aditya Kumar | User | 140 |

### Subjects seeded

`DSA` · `WEB` · `DBMS` · `OS` · `NET` · `ML` · `SDE` · `PLAC`

### Content seeded

- **6 published articles** (+ 1 draft) — covering BSTs, React Hooks, DB normalization, CPU scheduling, neural networks, placement tips
- **7 questions** (5 answered, 2 unanswered) — with full threaded answers and accepted-answer markers
- **4 PDF documents** — using publicly hosted demo PDFs
- **28 tags** — binary search, trees, DP, React, SQL, NLP, etc.
- **User follows** — pre-wired follow relationships between all 6 users
- **Subject follows** — each user follows 3–4 subjects
- **Votes** — upvotes on articles, questions, and answers
- **Bookmarks** — across all three content types
- **Comments** — on articles and questions
- **Notifications** — votes, follows, answer accepted
- **Badges** — Gold / Silver / Bronze Scholar awarded based on reputation

---

## Re-seeding / Fresh Start

To wipe the database and start clean with fresh demo data:

```bash
php artisan migrate:fresh --seed
```

> ⚠️ This **drops all tables** and re-runs migrations from scratch. Use only in development.

To run only the seeder again (without wiping):

```bash
php artisan db:seed
```

The seeders use `updateOrCreate` / `firstOrCreate` so they're idempotent — safe to run multiple times.

---

## Common Commands

```bash
# Start dev server
php artisan serve

# Start Vite dev server (hot reload)
npm run dev

# Build frontend assets for production
npm run build

# Migrate only (no seed)
php artisan migrate

# Wipe DB and re-seed from scratch
php artisan migrate:fresh --seed

# Run just the subject seeder
php artisan db:seed --class=SubjectSeeder

# Run just the demo data seeder
php artisan db:seed --class=DemoSeeder

# Clear all caches
php artisan optimize:clear

# View all routes
php artisan route:list

# Open interactive REPL (Tinker)
php artisan tinker
```

---

## Project Structure

```
synapse/
├── app/
│   ├── Http/Controllers/       # Route handlers
│   │   ├── ArticleController.php
│   │   ├── QuestionController.php
│   │   ├── DocumentController.php
│   │   ├── PollController.php
│   │   ├── BookmarkController.php
│   │   ├── DashboardController.php
│   │   ├── UserFollowController.php
│   │   └── VoteController.php
│   └── Models/                 # Eloquent models
│       ├── User.php
│       ├── Article.php
│       ├── Question.php
│       ├── Answer.php
│       ├── Document.php
│       ├── Poll.php / PollOption.php / PollVote.php
│       ├── Vote.php
│       ├── Bookmark.php
│       ├── Tag.php
│       ├── Subject.php
│       └── Notification.php
│
├── database/
│   ├── migrations/             # All DB schema migrations
│   └── seeders/
│       ├── SubjectSeeder.php   # The 8 subjects (DSA, WEB, etc.)
│       └── DemoSeeder.php      # All demo users, content & interactions
│
├── resources/
│   ├── js/
│   │   ├── app.js              # Alpine.js bootstrap + global synapse helpers
│   │   └── editor.js           # TipTap rich text editor (article create/edit)
│   ├── css/app.css             # Tailwind directives + custom utilities
│   └── views/
│       ├── welcome.blade.php   # Public homepage (Latest / Trending / Top / Unanswered)
│       ├── dashboard.blade.php # Auth'd homepage (For You / My Posts tabs)
│       ├── articles/
│       ├── questions/
│       ├── documents/
│       ├── polls/
│       ├── bookmarks/
│       ├── people/
│       ├── profile/
│       └── components/layouts/synapse.blade.php   # Main layout + toast system
│
├── routes/web.php              # All web routes
├── .env.example                # Environment variable template
└── vite.config.js              # Vite / Tailwind build config
```

---

## Features

| Feature | Description |
|---------|-------------|
| **Articles** | Rich text editor (TipTap) with H1/H2, bold, code blocks, images, word count |
| **Q&A** | Ask questions, post answers, accept best answer, inline answer previews on feed |
| **Documents** | Upload PDFs/DOCX/PPT/XLS via Cloudinary, in-browser preview via Google Docs Viewer |
| **Polls** | Create multi-option polls, live vote counts, results after voting |
| **For You Feed** | Personalised feed: content from followed subjects + followed users, excludes own posts |
| **Homepage Tabs** | Latest / Trending (all-time votes) / Top this week / Unanswered — all paginated |
| **Voting** | Upvote/downvote on articles, questions, documents, and answers |
| **Bookmarks** | Save any content type, manage from `/bookmarks` |
| **Follow System** | Follow/unfollow users, follow subjects |
| **Reputation** | Points earned by upvotes and accepted answers |
| **Badges** | Bronze / Silver / Gold based on reputation milestones |
| **Notifications** | In-app notifications for votes, follows, answers, accepted answers |
| **Dark Mode** | Full dark mode via Tailwind dark: classes |
| **Google OAuth** | Optional "Sign in with Google" via Laravel Socialite |
| **Toast Notifications** | Global flash message system for all form actions |

---

## Troubleshooting

**`SQLSTATE[08006]` — could not connect to server**
→ PostgreSQL isn't running. Start it: `sudo service postgresql start` (Linux) or via pgAdmin/Services on Windows.

**`php artisan migrate` fails with "database does not exist"**
→ Create the database first: `CREATE DATABASE synapse_dev;` in psql.

**`npm run build` fails**
→ Run `npm install` first. Make sure Node ≥ 18.

**Page is blank / 500 error after setup**
→ Run `php artisan optimize:clear` then `php artisan serve` again.

**"Sign in with Google" redirects to login page**
→ `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` are not set. Configure them in `.env` (see above). Email login works fine without it.

**Documents show "Preview not available"**
→ Cloudinary is not configured, or the file URL is not publicly accessible. Demo seeded documents use public W3C PDFs and should preview fine regardless.

**Uploads fail with "Invalid Cloudinary credentials"**
→ Double-check `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, `CLOUDINARY_API_SECRET` in `.env`. Values must match your Cloudinary dashboard exactly.

---

## License

MIT — free to use, fork, and build on.
