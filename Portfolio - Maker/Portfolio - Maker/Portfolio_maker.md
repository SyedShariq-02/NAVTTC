# Product Requirements Document
## PortfolioForge — Multi-User Portfolio Maker Platform
*Evolved from: Portfolio Website with Admin Panel v2.0*
*A Full-Stack SaaS Web Application | HTML · CSS · Bootstrap · JavaScript · PHP · MySQL*

---

| Field | Details |
|---|---|
| Document Version | 1.0 |
| Project Type | SaaS Product (evolved from Academic Project) |
| Tech Stack | HTML, CSS, Bootstrap 5, JavaScript, PHP, MySQL |
| Base Project | Portfolio Website with Admin Panel v2.0 |
| Author | Abdul Rehman |
| Status | Planning Phase |

---

## 1. Product Overview

**PortfolioForge** is a multi-user portfolio creation platform that lets anyone build, customize, and share a professional portfolio — without writing a single line of code.

This product is directly evolved from a single-user portfolio project (v2.0). The core design, dark theme, orange accent system, and admin panel architecture are retained and extended into a full multi-tenant SaaS system where every registered user gets their own fully customizable, publicly accessible portfolio page.

### What Changes from v2.0

| v2.0 (Single Portfolio) | PortfolioForge (Multi-User Platform) |
|---|---|
| One hardcoded portfolio | One portfolio per registered user |
| Single admin account | Each user is their own admin |
| Fixed orange accent color | User-chosen color via presets + color wheel |
| No registration system | Full register/login/logout system |
| `/Portfolio/` URL | `/p/username` public URL per user |
| No landing page | Marketing landing page included |

---

## 2. Problem Statement

Most developers and students have no professional online presence because:
- Building a portfolio from scratch takes too long
- Paying for hosting/domain is a barrier
- Existing tools like LinkedIn don't showcase projects well
- Tools like Webflow or Squarespace are expensive and over-complicated

**PortfolioForge solves this** — sign up, fill in your info, pick your colors, and your portfolio is live in minutes.

---

## 3. Target Users

| User Type | Description |
|---|---|
| CS Students | Need a portfolio for internship/job applications |
| Fresh Graduates | Want to showcase final year projects |
| Freelance Developers | Need a client-facing portfolio |
| Designers | Want to display creative work |
| AI/ML Engineers | Want a tech-focused portfolio (core audience from v2.0) |

---

## 4. Goals & Objectives

### 4.1 Product Goals
- Allow any user to create a live portfolio in under 10 minutes
- Give meaningful visual customization without overwhelming the user
- Generate a clean, shareable public URL per user
- Keep it completely free to use (hosted on InfinityFree or similar)

### 4.2 Technical Goals
- Extend v2.0 DB schema into a multi-tenant architecture
- Implement secure per-user session management
- Build a dynamic public portfolio renderer using URL-based username routing
- Implement CSS variable injection based on user's saved color choice

---

## 5. Core Features

### 5.1 User Authentication
- Register with username, email, password
- Login / Logout
- Session-based auth (same approach as v2.0 admin panel)
- Password stored as hashed value (upgrade from MD5 to `password_hash()`)
- Auth guard on all dashboard pages

### 5.2 User Dashboard
Replaces the v2.0 admin panel. Each user gets:
- **Profile Editor** — name, tagline, bio, profile image URL, social links
- **Projects Manager** — full CRUD (same as v2.0 projects panel)
- **Skills Manager** — add skills with percentage (new, was hardcoded in v2.0)
- **Theme Customizer** — color picker (see Section 6)
- **Messages Inbox** — view messages sent via their public portfolio contact form

### 5.3 Public Portfolio Page
- Route: `/p/username` or `/p/[username].php`
- Dynamically renders based on the username in the URL
- Pulls all data from DB for that specific user
- Injects their chosen primary/secondary color as CSS variables
- Same dark-themed design from v2.0 — just data and colors are dynamic
- Shows 404-style page if username doesn't exist

### 5.4 Color Customization System
Full details in Section 6.

### 5.5 Landing Page
- Marketing page at the root `/index.php`
- Headline, feature highlights, sample portfolio previews
- Register / Login CTA buttons
- No login required to view

---

## 6. Color Customization System (Key Feature)

This is the flagship differentiator of PortfolioForge.

### 6.1 UI Layout

```
┌──────────────────────────────────────────┐
│  🎨 Choose Your Portfolio Color          │
│                                          │
│  Quick Presets:                          │
│  [🔥 Ember] [🌊 Ocean] [💜 Violet]      │
│  [🌿 Forest] [🖤 Midnight] [🌸 Rose]    │
│  [🌙 Slate]                              │
│                                          │
│  ── or pick your own ──                  │
│                                          │
│  Primary Color:                          │
│  [color wheel input] [#FF6B35 hex box]   │
│                                          │
│  Secondary Color:                        │
│  [color wheel input] [#FF8C55 hex box]   │
│                                          │
│  ┌─────────────────────────┐             │
│  │  Live Preview Panel     │             │
│  │  [navbar sample]        │             │
│  │  [button sample]        │             │
│  │  [card sample]          │             │
│  └─────────────────────────┘             │
│                                          │
│  [Save Theme]                            │
└──────────────────────────────────────────┘
```

### 6.2 Preset Palettes

| Name | Primary | Secondary | Emoji |
|---|---|---|---|
| Ember (default) | `#FF6B35` | `#FF8C55` | 🔥 |
| Ocean | `#0077B6` | `#00B4D8` | 🌊 |
| Violet | `#7B2FBE` | `#9D4EDD` | 💜 |
| Forest | `#2D6A4F` | `#52B788` | 🌿 |
| Midnight | `#E94560` | `#1A1A2E` | 🖤 |
| Rose | `#E63946` | `#FF6B9D` | 🌸 |
| Slate | `#334155` | `#64748B` | 🌙 |

### 6.3 Color Wheel
- HTML5 native `<input type="color">` for both primary and secondary
- Hex input box synced with the color wheel (typing updates the wheel and vice versa)
- Clicking a preset auto-fills both color inputs and updates preview

### 6.4 Live Preview
- Small preview panel in the theme page shows navbar, button, and card samples
- Updates in real-time via JavaScript as user changes colors — no page reload

### 6.5 How Colors Apply to Portfolio
Colors saved in DB as hex strings. When `/p/username` loads, PHP injects them into a `<style>` block:

```php
<style>
  :root {
    --color-accent: <?= $user_settings['primary_color'] ?>;
    --color-secondary: <?= $user_settings['secondary_color'] ?>;
  }
</style>
```

All portfolio components use `var(--color-accent)` — same CSS variable system from v2.0.

---

## 7. Database Schema

### Table: `users`
| Column | Type | Constraints | Description |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Unique user ID |
| username | VARCHAR(50) | UNIQUE, NOT NULL | Public URL slug |
| email | VARCHAR(100) | UNIQUE, NOT NULL | Login email |
| password | VARCHAR(255) | NOT NULL | Hashed password |
| created_at | TIMESTAMP | DEFAULT NOW() | Registration date |

### Table: `portfolio_settings`
| Column | Type | Constraints | Description |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Row ID |
| user_id | INT | FK → users.id | Owner |
| full_name | VARCHAR(100) | NULL | Display name |
| tagline | VARCHAR(255) | NULL | Hero subtitle |
| bio | TEXT | NULL | About Me text |
| profile_image | VARCHAR(255) | NULL | Image URL |
| primary_color | VARCHAR(7) | DEFAULT `#FF6B35` | Accent color |
| secondary_color | VARCHAR(7) | DEFAULT `#FF8C55` | Secondary color |
| github_url | VARCHAR(255) | NULL | GitHub link |
| linkedin_url | VARCHAR(255) | NULL | LinkedIn link |
| twitter_url | VARCHAR(255) | NULL | Twitter link |
| website_url | VARCHAR(255) | NULL | Personal site |

### Table: `projects`
| Column | Type | Constraints | Description |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Project ID |
| user_id | INT | FK → users.id | Owner |
| title | VARCHAR(100) | NOT NULL | Project title |
| category | VARCHAR(50) | NOT NULL | Filter category |
| description | TEXT | NOT NULL | Full description |
| tech_used | VARCHAR(200) | NULL | Tech stack (comma-separated) |
| thumbnail | VARCHAR(255) | NULL | Image URL |
| live_url | VARCHAR(255) | NULL | Live demo link |
| github_url | VARCHAR(255) | NULL | Repo link |
| created_at | TIMESTAMP | DEFAULT NOW() | Date added |

### Table: `skills`
| Column | Type | Constraints | Description |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Skill ID |
| user_id | INT | FK → users.id | Owner |
| skill_name | VARCHAR(100) | NOT NULL | e.g. Python |
| percentage | INT | DEFAULT 80 | 0–100 |

### Table: `messages`
| Column | Type | Constraints | Description |
|---|---|---|---|
| id | INT | PK, AUTO_INCREMENT | Message ID |
| user_id | INT | FK → users.id | Which portfolio received this |
| sender_name | VARCHAR(100) | NOT NULL | Visitor name |
| sender_email | VARCHAR(100) | NOT NULL | Visitor email |
| sender_phone | VARCHAR(20) | NULL | Visitor phone |
| subject | VARCHAR(150) | NULL | Message subject |
| message | TEXT | NOT NULL | Message body |
| sent_at | TIMESTAMP | DEFAULT NOW() | Timestamp |

---

## 8. File & Folder Structure

```
PortfolioForge/
├── index.php                  ← Landing/marketing page
├── register.php               ← User registration
├── login.php                  ← User login
├── logout.php                 ← Session destroy
├── db.php                     ← Shared DB connection
├── p/
│   └── [username].php         ← Public portfolio renderer
├── dashboard/
│   ├── index.php              ← Dashboard home / stats
│   ├── profile.php            ← Edit name, bio, tagline, social links
│   ├── projects.php           ← Add / Edit / Delete projects
│   ├── skills.php             ← Add / Edit / Delete skills
│   ├── theme.php              ← Color picker + live preview
│   └── messages.php          ← View received messages
├── assets/
│   ├── css/
│   │   ├── style.css          ← Global dark theme
│   │   ├── dashboard.css      ← Dashboard-specific styles
│   │   └── landing.css        ← Landing page styles
│   ├── js/
│   │   ├── theme-picker.js    ← Color wheel + preset logic + live preview
│   │   ├── portfolio.js       ← Filter tabs, typewriter, scroll effects
│   │   └── dashboard.js       ← Dashboard interactions
│   └── images/
│       └── logo.png
├── uploads/                   ← User uploaded images (profile, projects)
└── includes/
    ├── auth_guard.php         ← Session check (include in all dashboard pages)
    ├── header.php             ← Shared HTML head
    └── dashboard_nav.php      ← Sidebar/navbar for dashboard
```

---

## 9. URL Structure

| URL | Page |
|---|---|
| `/` | Landing page |
| `/register.php` | Sign up |
| `/login.php` | Sign in |
| `/logout.php` | Sign out |
| `/dashboard/` | User dashboard home |
| `/dashboard/profile.php` | Edit profile |
| `/dashboard/projects.php` | Manage projects |
| `/dashboard/skills.php` | Manage skills |
| `/dashboard/theme.php` | Color customizer |
| `/dashboard/messages.php` | View messages |
| `/p/username` | Public portfolio page |

---

## 10. Functional Requirements

### 10.1 Registration & Login

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-01 | Register Form | Username, email, password, confirm password | High |
| FR-02 | Username Validation | Alphanumeric + underscore only, 3–20 chars, unique check | High |
| FR-03 | Password Hashing | Use `password_hash()` — NOT MD5 | High |
| FR-04 | Auto Setup | On registration, auto-insert row in `portfolio_settings` with default Ember colors | High |
| FR-05 | Login Form | Email + password, session creation on success | High |
| FR-06 | Auth Guard | `includes/auth_guard.php` included at top of every dashboard page | High |
| FR-07 | Logout | Destroy session, redirect to login | High |

### 10.2 Dashboard — Profile

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-08 | Edit Profile | Form to update full name, tagline, bio | High |
| FR-09 | Social Links | GitHub, LinkedIn, Twitter, personal website URL fields | Medium |
| FR-10 | Profile Image | URL input for profile photo | Medium |
| FR-11 | Save Changes | Updates `portfolio_settings` row for logged-in user | High |

### 10.3 Dashboard — Projects

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-12 | List Projects | Table of user's own projects only | High |
| FR-13 | Add Project | Title, category, description, tech used, thumbnail URL, live URL, GitHub URL | High |
| FR-14 | Edit Project | Pre-filled form, updates DB | High |
| FR-15 | Delete Project | JS confirmation, then DELETE query scoped to user_id | High |

### 10.4 Dashboard — Skills

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-16 | List Skills | Table of skills with name and percentage | High |
| FR-17 | Add Skill | Skill name + percentage (0–100) input | High |
| FR-18 | Delete Skill | Remove skill with confirmation | High |

### 10.5 Dashboard — Theme

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-19 | Preset Buttons | 7 palette presets, clicking fills both color inputs | High |
| FR-20 | Color Wheel | `<input type="color">` for primary and secondary | High |
| FR-21 | Hex Input | Text box synced with color wheel | High |
| FR-22 | Live Preview | Navbar, button, card samples update in real time | High |
| FR-23 | Save Theme | Saves primary_color and secondary_color to DB | High |

### 10.6 Dashboard — Messages

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-24 | List Messages | Shows messages sent to logged-in user's portfolio | High |
| FR-25 | Delete Message | Remove message with confirmation | Medium |

### 10.7 Public Portfolio Page (`/p/username`)

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-26 | Username Routing | `$_GET['u']` or URL rewrite reads username from URL | High |
| FR-27 | 404 Handling | If username not found in DB, show friendly error page | High |
| FR-28 | Color Injection | PHP injects user's saved colors as CSS variables in `<style>` block | High |
| FR-29 | Dynamic Hero | Name, tagline pulled from `portfolio_settings` | High |
| FR-30 | Dynamic Skills | Circular progress rings rendered from `skills` table | High |
| FR-31 | Dynamic Projects | Card grid from `projects` table with filter tabs | High |
| FR-32 | Contact Form | Saves to `messages` table with correct `user_id` | High |
| FR-33 | Social Links | Rendered from `portfolio_settings` social fields | Medium |

---

## 11. Non-Functional Requirements

| Category | Requirement |
|---|---|
| Security | All queries scoped to `user_id` — no user can access another's data. Prepared statements or `mysqli_real_escape_string()` used everywhere. |
| Performance | All pages load under 2 seconds on shared hosting. |
| Usability | New user can create and publish portfolio in under 10 minutes. |
| Responsiveness | Fully functional from 375px (mobile) to 1440px (desktop). |
| Compatibility | PHP 7.4+, MySQL 5.7+, works on InfinityFree shared hosting. |
| Isolation | Each user's portfolio is fully isolated — projects, skills, messages, colors. |

---

## 12. UI & Design Specifications

### 12.1 Color System

Base dark theme from v2.0 is preserved. User's chosen colors replace the hardcoded orange:

```css
:root {
  /* Injected dynamically per user */
  --color-accent:     #FF6B35;   /* user primary_color */
  --color-secondary:  #FF8C55;   /* user secondary_color */

  /* Fixed dark theme (unchanged from v2.0) */
  --color-bg:         #0A0A0A;
  --color-card:       #1A1A1A;
  --color-navbar:     #000000;
  --color-text:       #FFFFFF;
  --color-text-muted: #AAAAAA;
  --color-input:      #1C1C1C;
  --color-footer:     #0D0D0D;
  --font-primary:     'Poppins', sans-serif;
  --font-body:        'Inter', sans-serif;
  --border-radius:    8px;
  --transition:       all 0.3s ease;
}
```

### 12.2 Dashboard Design
- Dark sidebar navigation (same `#1e293b` from v2.0 admin panel)
- Sidebar links: Dashboard, Profile, Projects, Skills, Theme, Messages, Logout
- Top bar with logged-in username and "View My Portfolio →" link

### 12.3 Landing Page Design
- Same dark theme as portfolio v2.0
- Hero: "Build your portfolio in minutes" headline with subtext: *"No code. No hassle. Just your work."*
- Feature cards: Customizable Colors, Live Portfolio URL, Project Showcase, Contact Form
- **Live Example Section** — a dedicated "See it in action" section showcasing the creator's own portfolio as a real working example:
  - Embedded preview / screenshot of `arportfolio.infinityfree.me/Portfolio/`
  - Label: *"Built with PortfolioForge — by Abdul Rehman, AI Engineer"*
  - "View Live →" button linking directly to the portfolio
  - Short caption: *"This is exactly what your portfolio will look like. Your name, your projects, your colors."*
- How It Works — 3-step visual: **Sign Up → Fill Your Info → Go Live**
- Single Ember orange CTA button: "Create Your Free Portfolio"

#### Landing Page Section Order
```
1. Navbar (Logo + Login + Register buttons)
2. Hero (headline, subtext, CTA)
3. "See it in action" — Live Example (Abdul Rehman's portfolio)
4. Features (4 cards)
5. How It Works (3 steps)
6. Final CTA banner
7. Footer
```

---

## 13. Development Roadmap

### Phase 1 — Auth System
- New DB schema (all 5 tables)
- `register.php`, `login.php`, `logout.php`
- `auth_guard.php` include
- Auto-create `portfolio_settings` row on register

### Phase 2 — Dashboard Core
- Dashboard home with stats
- Profile editor
- Projects CRUD (ported from v2.0, scoped to user_id)
- Skills manager

### Phase 3 — Color System
- `theme.php` with preset buttons + color wheel
- Live preview panel (JS)
- Save to DB

### Phase 4 — Public Portfolio Page
- `/p/[username].php` renderer
- CSS variable injection from DB
- Dynamic hero, skills, projects, contact form
- 404 handling

### Phase 5 — Landing Page
- Marketing page at root `/`
- Hero section with headline and CTA
- **"See it in action" section** — embed Abdul Rehman's portfolio (`arportfolio.infinityfree.me/Portfolio/`) as the live reference example with a "View Live →" link
- Features section (4 cards)
- How It Works (3-step visual)
- Register/Login CTAs in navbar and final banner

### Phase 6 — Polish & Deploy
- Mobile responsiveness audit
- Security review (all queries scoped + escaped)
- Deploy to InfinityFree
- Test full user journey: register → fill profile → set color → view live portfolio

---

## 14. Success Metrics

The product is complete when:

- [ ] A new user can register and get a live portfolio URL
- [ ] Public portfolio at `/p/username` renders with correct user data
- [ ] Color picker presets and color wheel both work and update the live portfolio
- [ ] All dashboard CRUD operations are scoped to the logged-in user only
- [ ] No user can view or modify another user's data
- [ ] Contact form on public page saves message to correct user's inbox
- [ ] Site is deployed and accessible on InfinityFree
- [ ] Full flow works on mobile (375px)

---

## 15. Out of Scope (v1.0)

- File upload for images (URL input used instead)
- Multiple portfolio templates
- Custom domain support
- Email notifications on new messages
- Analytics / portfolio view counter
- Password reset via email
- Admin super-panel to manage all users

> These are candidates for v2.0 of PortfolioForge.

---

*— End of Document —*

> PortfolioForge PRD v1.0 | Evolved from Portfolio Website with Admin Panel v2.0