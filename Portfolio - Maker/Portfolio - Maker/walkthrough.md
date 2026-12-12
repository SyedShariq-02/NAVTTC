# PortfolioForge — Build Walkthrough

## Summary
Successfully migrated the single-user Portfolio app into **PortfolioForge**, a multi-tenant SaaS platform where multiple users can register, build, and publish custom-themed portfolios — all running locally on XAMPP.

---

## Architecture

```mermaid
graph LR
    A["Landing Page<br/>index.php"] --> B["Register/Login"]
    B --> C["Dashboard"]
    C --> D["Profile Editor"]
    C --> E["Projects CRUD"]
    C --> F["Skills Manager"]
    C --> G["Theme Customizer"]
    C --> H["Messages Inbox"]
    G -->|CSS Variables| I["Public Portfolio<br/>/p/username"]
    D --> I
    E --> I
    F --> I
```

---

## Files Created/Modified

### Database & Config
| File | Purpose |
|------|---------|
| `database.sql` | 5-table multi-tenant schema (users, portfolio_settings, projects, skills, messages) |
| `db.php` | Connection to `portfolio_forge` database with change-tracking wrapper |
| `.htaccess` | URL rewriting for clean `/p/username` routes |

### Auth System
| File | Purpose |
|------|---------|
| `register.php` | Registration with validation, `password_hash()`, auto-login, auto-creates settings row + upload dir |
| `login.php` | Email/password login with `password_verify()` |
| `logout.php` | Session destroy + redirect |
| `includes/auth_guard.php` | Session check include for protected pages |

### Dashboard (6 pages)
| File | Purpose |
|------|---------|
| `dashboard/index.php` | Overview with portfolio completion bar, 3 stat cards, quick actions |
| `dashboard/profile.php` | Full profile editor: name, bio, education, roles, profile pic upload, CV upload, social links |
| `dashboard/projects.php` | Add/edit/delete projects with category, tech stack, thumbnail, GitHub/live URLs |
| `dashboard/skills.php` | Add/delete skills with circular ring preview |
| `dashboard/theme.php` | 7 color presets + custom color wheel with live preview panel |
| `dashboard/messages.php` | View/delete messages from portfolio contact form |

### Public Portfolio
| File | Purpose |
|------|---------|
| `p/index.php` | Dynamic portfolio renderer — fetches user data, injects custom colors as CSS variables, renders hero/about/projects/skills/contact |
| `contact.php` | Multi-user contact form handler — routes messages to correct user |

### Shared Components
| File | Purpose |
|------|---------|
| `includes/header.php` | Meta tags, Bootstrap 5, Icons, Google Fonts |
| `includes/dashboard_nav.php` | Sidebar with active states + topbar with username + "View Portfolio" link |
| `includes/404.php` | Portfolio not found page |
| `assets/js/theme-picker.js` | Color wheel ↔ hex sync, preset buttons, real-time preview |

### Landing Page
| File | Purpose |
|------|---------|
| `index.php` | Marketing page with hero, floating cards, demo browser mockup, features, how-it-works, CTA |

---

## Key Features
- **Secure Auth**: `password_hash()` / `password_verify()` (no more MD5)
- **Data Isolation**: All DB queries scoped to `$_SESSION['user_id']` via prepared statements
- **File Uploads**: Profile pictures + CVs stored in `/uploads/{username}/`
- **Per-User Theming**: 7 presets (Ember, Ocean, Violet, Forest, Midnight, Rose, Slate) + custom color wheel — injected as CSS variables
- **Live Preview**: Theme customizer shows real-time preview of navbar, buttons, cards, skill rings
- **Clean URLs**: `/p/abdulrehman` via `.htaccess` rewriting
- **Contact System**: Public form → private dashboard inbox

---

## Testing Results

All tests passed via automated browser verification:

| Test | Status |
|------|--------|
| Landing page renders | ✅ |
| Registration flow + auto-login | ✅ |
| Dashboard overview with stats | ✅ |
| Profile save with all fields | ✅ |
| Skills add/delete with ring preview | ✅ |
| Project CRUD with category badges | ✅ |
| Theme customizer with presets | ✅ |
| Public portfolio with dynamic data | ✅ |
| Per-user CSS color injection | ✅ |

---

## Screenshots

### Landing Page
![Landing Page Hero](portfolio_hero_section_1777713944919.png)

### Dashboard — Skills Manager
![Skills Manager](click_feedback_1777713561118.png)

### Public Portfolio — About Section
![Portfolio About](portfolio_about_section_1777713982995.png)

### Public Portfolio — Projects
![Portfolio Projects](portfolio_projects_section_1777714020536.png)
