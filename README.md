# 📐 Laravel Desmos Tutor — AI SAT Math Tutor

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Claude](https://img.shields.io/badge/AI-Claude-D97757?style=flat-square&logo=anthropic&logoColor=white)
![Desmos](https://img.shields.io/badge/Graphs-Desmos-2F8F46?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> 🎯 An AI tutor for the **Digital SAT Math** section that explains every problem step by step **and draws it on a live Desmos graph**.

A student types a problem or uploads a photo of it. The AI tutor answers with short steps, a final answer, a Desmos tip and ready-to-plot expressions that appear on an embedded Desmos calculator. Around the tutor there is a full study system: a diagnostic test, a personal weekly roadmap, a topic practice bank, an AI chat, XP and streaks, a leaderboard, subscription plans with daily AI quotas and an admin panel.

![Desmos AI landing page](./screenshots/home.png)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How It Works](#-how-it-works)
- [👥 Roles and Plans](#-roles-and-plans)
- [🚀 Getting Started](#-getting-started)
- [⚙️ Configuration](#️-configuration)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 🤖 **AI Desmos Tutor** — paste a problem or upload a PNG/JPG (up to 5 MB) and get clear steps, the final answer and a Desmos tip.
- 📈 **Live Desmos graph** — expressions from the answer are plotted in an embedded Desmos calculator and can be saved to your history.
- 🎯 **Diagnostic test** — a placement test estimates your current SAT Math score and shows weak domains.
- 🗺️ **Personal roadmap** — a weekly plan with tickable tasks and monthly score milestones, built from the diagnostic result.
- 📚 **Practice bank** — 7 SAT Math topics with easy, medium and hard questions (multiple choice and free response).
- 💬 **AI chat tutor** — ask about concepts, formulas or Desmos tricks in a normal conversation.
- 🕘 **History** — every AI session and saved graph in one place.
- 🏆 **Gamification** — XP, levels, daily streaks, achievements and a podium leaderboard.
- 💳 **Plans and AI quotas** — Free and Premium plans; the Free plan has a daily AI limit.
- 🔐 **Accounts** — email sign-up, password reset and **Sign in with Google**; roles and permissions via Spatie.
- 🛠️ **Admin panel** — analytics, question bank, plans, reports, users, roles and a system status page.
- 🌗 **Dark and light themes** and a fully responsive layout.
- 🛡️ **Rate limiting** — login, registration, password reset and AI routes are throttled.
- 🧪 **Offline mode** — a `mock` AI driver lets you try the whole app without any API key.

## 📸 Screenshots

### 🎓 Student

| Dashboard | AI Desmos Tutor |
| :---: | :---: |
| ![Dashboard](./screenshots/dashboard.png) | ![AI Tutor](./screenshots/ai-tutor.png) |
| **Step-by-step solution with a Desmos graph** | **History and saved graphs** |
| ![Tutor solution](./screenshots/tutor-solution.png) | ![History](./screenshots/history.png) |
| **Diagnostic test** | **Diagnostic results** |
| ![Diagnostic](./screenshots/diagnostic.png) | ![Diagnostic results](./screenshots/diagnostic-results.png) |
| **Study roadmap** | **Practice bank** |
| ![Roadmap](./screenshots/roadmap.png) | ![Practice bank](./screenshots/practice-bank.png) |
| **Practice quiz** | **AI chat tutor** |
| ![Practice quiz](./screenshots/practice-quiz.png) | ![Chat](./screenshots/chat.png) |
| **Leaderboard** | **Plans and AI quota** |
| ![Leaderboard](./screenshots/leaderboard.png) | ![Billing](./screenshots/billing.png) |
| **Profile** | **Light theme** |
| ![Profile](./screenshots/profile.png) | ![Light theme](./screenshots/dashboard-light.png) |

### 🛠️ Admin

| Analytics | Question bank |
| :---: | :---: |
| ![Admin analytics](./screenshots/admin-analytics.png) | ![Question bank](./screenshots/admin-questions.png) |
| **Plans** | **Reports** |
| ![Plans](./screenshots/admin-plans.png) | ![Reports](./screenshots/admin-reports.png) |
| **Users** | **Roles and permissions** |
| ![Users](./screenshots/admin-users.png) | ![Roles](./screenshots/admin-roles.png) |

<p align="center"><b>System status</b><br><img src="./screenshots/admin-system-status.png" alt="System status" width="49%"></p>

### 🔐 Sign in and sign up

| Sign in | Sign up |
| :---: | :---: |
| ![Login](./screenshots/login.png) | ![Register](./screenshots/register.png) |

### 📱 Mobile

| Landing | Dashboard | AI Tutor |
| :---: | :---: | :---: |
| <img src="./screenshots/mobile-home.png" alt="Mobile landing" width="240"> | <img src="./screenshots/mobile-dashboard.png" alt="Mobile dashboard" width="240"> | <img src="./screenshots/mobile-tutor.png" alt="Mobile AI tutor" width="240"> |

## 🧭 How It Works

1. 📝 **Sign up** with email or Google. Every new account starts on the Free plan.
2. 🎯 **Take the diagnostic test.** You get a score estimate and a breakdown by domain.
3. 🗺️ **Generate a roadmap.** Weak domains come first: each week has a focus topic and three tasks (theory review, a practice set, reviewing mistakes with the AI tutor). Monthly milestones step the score up to your goal.
4. 📚 **Practise** in the practice bank to earn XP and keep the daily streak going.
5. 🤖 **Stuck? Ask the AI.** The tutor explains the solution and draws it on a Desmos graph; the chat answers follow-up questions.
6. 📊 **Track progress** on the dashboard and climb the leaderboard.

## 👥 Roles and Plans

| Role | Access |
| --- | --- |
| 🎓 **Student** | Dashboard, AI tutor, history, diagnostic, roadmap, practice bank, chat, leaderboard, plan and profile |
| 👑 **Superadmin** | Everything above plus analytics, question bank, plans, reports, users, roles and system status |

| Plan | Price | AI tutor |
| --- | --- | --- |
| 🆓 **Free** | $0 | 3 AI requests per day |
| 💎 **Premium** | $19 / month | Unlimited AI tutoring |

The admin edits plans, prices and limits in **Admin → Plans**.

## 🚀 Getting Started

### Requirements

- PHP **8.3+** with the usual Laravel extensions
- Composer
- Node.js **20+** and npm
- MySQL, MariaDB or SQLite

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/laravel-desmos-tutor.git
cd laravel-desmos-tutor
```

### 2️⃣ Install and configure

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set your database in `.env` (or use SQLite with `DB_CONNECTION=sqlite`). To try the app without an API key, set `AI_TUTOR_DRIVER=mock`. Then create the tables with demo data and build the assets:

```bash
php artisan migrate --seed
npm install
npm run build
```

### 3️⃣ Run it

```bash
composer run dev   # server + queue + logs + Vite together
# or simply
php artisan serve
```

Open <http://localhost:8000>.

### 🔑 Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Superadmin | `admin@vexa.uz` | `i2345678` |
| Student | `student@vexa.uz` | `i2345678` |
| Demo students | `talaba1@desmosai.test` … `talaba20@desmosai.test` | `i2345678` |

> ⚠️ Change these passwords before you put the app on a public server.

### 🧪 Tests

```bash
php artisan test
```

## ⚙️ Configuration

| Variable | Purpose |
| --- | --- |
| `AI_TUTOR_DRIVER` | `claude` for real AI answers, `mock` for offline demo answers (no API key needed) |
| `AI_TUTOR_MODEL` | Claude model id, default `claude-sonnet-5-6` |
| `ANTHROPIC_API_KEY` | Your Claude API key from the [Claude Console](https://platform.claude.com) |
| `DESMOS_API_KEY` | Desmos API key for the embedded graphing calculator |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` | Google OAuth app for "Sign in with Google" |
| `GOOGLE_REDIRECT_URI` | Defaults to `${APP_URL}/auth/google/callback` |

## 🗂 Structure

```
laravel-desmos-tutor/
├── app/
│   ├── Http/Controllers/      # Tutor, practice, diagnostic, roadmap, chat, billing, admin…
│   ├── Http/Middleware/       # EnsureAiQuota: daily AI limit per plan
│   ├── Models/                # User, Plan, Topic, Question, Roadmap, ChatThread…
│   ├── Providers/             # AiTutorServiceProvider picks the claude / mock driver
│   └── Services/
│       ├── AiTutor/           # ClaudeAiTutorService, MockAiTutorService, DTOs
│       ├── Gamification/      # XP, streaks and achievements
│       └── Roadmap/           # RoadmapService builds the weekly and monthly plan
├── database/
│   ├── migrations/
│   └── seeders/               # Plans, roles, users, topics, questions, demo activity
├── resources/
│   ├── css/theme.css          # All colour tokens for the dark and light themes
│   └── views/                 # Blade pages (Tailwind CSS 4)
├── routes/web.php             # All routes, with rate limits
├── screenshots/               # Images used in this README
└── tests/
```

## 🛠 Tech Stack

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=black)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Claude](https://img.shields.io/badge/Claude-D97757?style=for-the-badge&logo=anthropic&logoColor=white)
![Desmos](https://img.shields.io/badge/Desmos-2F8F46?style=for-the-badge&logoColor=white)

- **Backend:** Laravel 13, PHP 8.3, Spatie Laravel Permission, Google OAuth 2.0 over Laravel's HTTP client
- **Frontend:** Blade, Tailwind CSS 4, Alpine.js, Lucide icons, Vite
- **AI:** Claude Messages API (text and image input), with a mock driver for offline use
- **Graphs:** Desmos Graphing Calculator API

## 🤝 Contributing

Contributions are welcome! A few ideas:

- ➕ more practice questions for each topic;
- ⏱️ a full-length timed SAT Math mock test;
- 🌍 Uzbek and Russian interface translations;
- 📈 progress charts over time on the dashboard.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open source under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
