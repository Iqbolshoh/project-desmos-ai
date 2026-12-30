# 📐 Desmos AI — SAT Math Tutor

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Claude](https://img.shields.io/badge/AI-Claude-D97757?style=flat-square&logo=anthropic&logoColor=white)
![Version](https://img.shields.io/badge/version-2.1-blue?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**Desmos AI** is a web platform for preparing for the **Digital SAT Math** section. A student types a problem (or uploads a photo of it), and the AI tutor returns a step-by-step solution together with **live Desmos graphing expressions** that can be plotted right on the page. Around the tutor sits a full study system: a diagnostic test, a personal weekly roadmap, a topic practice bank, XP and streaks, a leaderboard and subscription plans with daily AI quotas.

![Desmos AI home page](./screenshots/home.png)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How It Works](#-how-it-works)
- [Roles and Plans](#-roles-and-plans)
- [Getting Started](#️-getting-started)
- [Configuration](#️-configuration)
- [Project Structure](#-project-structure)
- [Technologies Used](#-technologies-used)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## 🚀 Features

- 🤖 **AI Desmos Tutor** — paste a problem or upload a PNG/JPG (up to 5 MB); get 2–4 clear steps and ready-to-plot Desmos expressions.
- 📈 **Live Desmos graph** — the expressions from the answer are drawn in an embedded Desmos calculator.
- 🎯 **Diagnostic test** — a short placement test estimates the current score and finds weak domains.
- 🗺️ **Personal roadmap** — a weekly plan with tickable tasks and monthly score milestones, built from the diagnostic result.
- 📚 **Practice bank** — 7 SAT Math topics (Algebra, Advanced Math, Problem Solving & Data Analysis, Geometry, Trigonometry, Functions, Statistics).
- 💬 **AI chat tutor** — ask about concepts, formulas or Desmos tricks in a normal conversation.
- 🏆 **Gamification** — XP, levels, daily streaks, achievements and a podium leaderboard.
- 💳 **Plans and AI quotas** — Free and Premium plans; the free plan has a daily AI-solve limit.
- 🔐 **Accounts** — email sign-up, password reset and **Sign in with Google**; roles and permissions via Spatie.
- 🛠️ **Admin panel** — analytics, question bank, plans, reports, users, roles and a system status page.
- 🌗 **Dark and light themes**, fully responsive layout.
- 🛡️ **Rate limiting** — login, registration and AI routes are throttled.

## 👀 Screenshots

| Student dashboard | AI Desmos Tutor |
| :---: | :---: |
| ![Dashboard](./screenshots/dashboard.png) | ![AI Tutor](./screenshots/ai-tutor.png) |
| **Study roadmap** | **Practice bank** |
| ![Roadmap](./screenshots/roadmap.png) | ![Practice bank](./screenshots/practice-bank.png) |
| **Diagnostic test** | **AI chat tutor** |
| ![Diagnostic](./screenshots/diagnostic.png) | ![Chat](./screenshots/chat.png) |
| **Leaderboard** | **Admin analytics** |
| ![Leaderboard](./screenshots/leaderboard.png) | ![Admin analytics](./screenshots/admin-analytics.png) |
| **Admin question bank** | **Mobile** |
| ![Question bank](./screenshots/admin-questions.png) | <img src="./screenshots/mobile-dashboard.png" alt="Mobile dashboard" width="260"> |

## 🧭 How It Works

1. **Sign up** with email or Google — every new account starts on the Free plan.
2. **Take the diagnostic test.** The result gives a current score estimate and a breakdown by domain.
3. **Get a roadmap.** Weak domains come first: each week has a focus topic and three tasks (theory review, a practice set, reviewing mistakes with the AI tutor). Monthly milestones step the score up to the goal.
4. **Practise.** Solve questions from the practice bank to earn XP and keep the daily streak going.
5. **Stuck? Ask the AI.** The tutor explains the solution step by step and shows it on a Desmos graph; the chat answers follow-up questions.
6. **Track progress** on the dashboard and climb the leaderboard.

## 👥 Roles and Plans

| Role | Access |
| --- | --- |
| **Student** | Dashboard, AI tutor, history, diagnostic, roadmap, practice bank, chat, leaderboard, plan and profile |
| **Superadmin** | Everything above plus analytics, question bank, plans, reports, users, roles and system status |

| Plan | Price | AI tutor |
| --- | --- | --- |
| **Free** | $0 | 3 AI solves per day |
| **Premium** | $19 / month | Unlimited AI tutoring |

Plans, prices and limits are edited by the admin in **Admin → Plans**.

## 🛠️ Getting Started

### Requirements

- PHP **8.3+** with the usual Laravel extensions
- Composer
- Node.js **20+** and npm
- MySQL, MariaDB or SQLite

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/project-desmos-ai.git
cd project-desmos-ai
```

### 2️⃣ Install and set up

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set your database in `.env` (or use SQLite), then create the tables with demo data:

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

> Change these passwords before you put the app on a public server.

### 🧪 Tests

```bash
php artisan test
```

## ⚙️ Configuration

| Variable | Purpose |
| --- | --- |
| `AI_TUTOR_DRIVER` | `claude` for real AI answers, `mock` for offline demo answers (no API key needed) |
| `AI_TUTOR_MODEL` | Claude model id, default `claude-sonnet-5-6` |
| `ANTHROPIC_API_KEY` | Your Claude API key (from the [Claude Console](https://platform.claude.com)) |
| `DESMOS_API_KEY` | Desmos API key for the embedded graphing calculator |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` | Google OAuth app for "Sign in with Google" |
| `GOOGLE_REDIRECT_URI` | Defaults to `${APP_URL}/auth/google/callback` |

Tip: start with `AI_TUTOR_DRIVER=mock` to try the whole app without any API keys.

## 📂 Project Structure

```
project-desmos-ai/
├── app/
│   ├── Http/Controllers/      # Tutor, practice, diagnostic, roadmap, chat, admin…
│   ├── Http/Middleware/       # EnsureAiQuota — daily AI limit per plan
│   ├── Models/                # User, Plan, Topic, Question, Roadmap, ChatThread…
│   ├── Providers/             # AiTutorServiceProvider picks the claude / mock driver
│   └── Services/
│       ├── AiTutor/           # ClaudeAiTutorService, MockAiTutorService, DTOs
│       └── Roadmap/           # RoadmapService builds the weekly and monthly plan
├── database/
│   ├── migrations/
│   └── seeders/               # Plans, roles, users, topics, questions, demo activity
├── resources/views/           # Blade pages (Tailwind CSS 4)
├── routes/web.php             # All routes, with throttling
├── screenshots/               # Images used in this README
└── tests/
```

## 🖥 Technologies Used

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Claude](https://img.shields.io/badge/Claude-D97757?style=for-the-badge&logo=anthropic&logoColor=white)
![Desmos](https://img.shields.io/badge/Desmos-2F8F46?style=for-the-badge&logoColor=white)

## 🤝 Contributing

Contributions are welcome! Some ideas:

- more practice questions for each topic;
- a full-length timed SAT Math mock test;
- Uzbek and Russian interface translations.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📜 License

This project is open-source and available under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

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
