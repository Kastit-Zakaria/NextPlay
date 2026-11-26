# 🎮 NextPlay – Gaming Community Platform

NextPlay is a web platform where gamers manage their game library, share news, write articles and challenge other members.

Built with **CodeIgniter 4** following the **MVC** architecture, with **AJAX** interactions and an **admin dashboard**.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4-EF4223?logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-3.7-0769AD?logo=jquery&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-FF6384?logo=chartdotjs&logoColor=white)

---

## 📸 Screenshots

| Home | News feed |
|------|-----------|
| ![Home](docs/screenshots/home.png) | ![News feed](docs/screenshots/news-feed.png) |

| Game library | Member profile |
|--------------|----------------|
| ![Game library](docs/screenshots/game-library.png) | ![Member profile](docs/screenshots/member-profile.png) |

| Admin dashboard | User management |
|-----------------|-----------------|
| ![Admin dashboard](docs/screenshots/admin-dashboard.png) | ![User management](docs/screenshots/admin-users.png) |

### ⚔️ Challenge flow between two members

| 1. Send a challenge | 2. Challenge received | 3. Challenge accepted |
|---------------------|-----------------------|-----------------------|
| ![Send](docs/screenshots/challenge-1-send.png) | ![Received](docs/screenshots/challenge-2-received.png) | ![Accepted](docs/screenshots/challenge-5-accepted.png) |

| 4. Proof uploaded | 5. Winner | 6. Badge unlocked |
|-------------------|-----------|-------------------|
| ![Proof](docs/screenshots/challenge-6-first-proof.png) | ![Winner](docs/screenshots/challenge-9-winner.png) | ![Badge](docs/screenshots/challenge-10-badge.png) |

More screenshots are available in [`docs/screenshots/`](docs/screenshots/).

---

## ✨ Features

**Members**
- Registration with profile picture, **AJAX login** (no page reload)
- Profile: edit information, change password, deactivate account, public profile page
- Personal **game library**: add and delete games, category, platform, status (to play, in progress, finished, dropped) and favourites
- **News feed**: publish posts, likes, comments and search
- **Articles**: write, read, edit, delete and search
- **Members list** with public profiles
- **Challenges** between members: send, accept or refuse, abandon, upload a proof, validate the result and designate the winner
- **Badges and rank** unlocked by winning challenges

**Administration**
- Dashboard with a registrations chart (**Chart.js**)
- Overview of all users, games, articles and news
- Deactivate / reactivate users
- Remove games, articles and news with **soft delete** (`visible` column) instead of permanent deletion

---

## 🛠️ Technical choices

- **MVC architecture** with CodeIgniter 4 models and entities
- Passwords hashed with **bcrypt** (`password_hash`)
- **AJAX / JSON** endpoints for login, likes and comments
- **Relational database** with foreign keys between users, games, categories, news, comments, likes, challenges and badges
- **Soft delete** to keep data history

---

## 🚀 Installation

### Requirements
- XAMPP (Apache + MySQL / MariaDB) with **PHP 8.2+**
- PHP **intl** extension enabled (in `php.ini`, remove the `;` before `extension=intl`)

### Steps

1. **Clone the project** into the XAMPP `htdocs` folder:
   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/Kastit-Zakaria/NextPlay.git MonJeu
   ```

2. **Create the database**: in phpMyAdmin, create a database named `monjeu` (collation `utf8mb4_general_ci`), then import `database/monjeu_demo.sql`.

3. **Configure the environment**: copy `.env.example` to `.env` and adjust the values if needed.

4. **Open the site**: [http://localhost/MonJeu/](http://localhost/MonJeu/)

### Demo accounts

| Role  | Email                        | Password    |
|-------|------------------------------|-------------|
| Admin | `admin@nextplay.test`        | `Demo1234!` |
| User  | `roger.durand@nextplay.test` | `Demo1234!` |

---

## 📁 Project structure

```
app/
├── Controllers/   # Request handling
├── Models/        # Database access and entities
└── Views/         # Pages (Bootstrap 5)
database/          # SQL export with demo data
docs/screenshots/  # Screenshots
public/            # CSS, images, uploads
```

---

## 🗺️ Known limitations / next steps

This is a school project. An end-to-end test pass identified improvements I plan to work on, mainly around input validation and security (access control on admin actions, protected fields on registration, output escaping, CSRF protection).

---

## 👤 Author

**Zakaria Kastit** – Application Development student, EAFC Brussels
[LinkedIn](https://www.linkedin.com/in/zakaria-kastit-90363a243) · [GitHub](https://github.com/Kastit-Zakaria)
