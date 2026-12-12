# Product Requirements Document
## Portfolio Website with Admin Panel
*A Full-Stack Web Application | HTML · CSS · Bootstrap · JavaScript · PHP · MySQL*

---

| Field | Details |
|---|---|
| Document Version | 2.0 |
| Project Type | Academic Web Development Project |
| Tech Stack | HTML, CSS, Bootstrap, JavaScript, PHP, MySQL (XAMPP) |
| Duration | 2 Days (Solo) |
| Author | Student |
| Status | Approved for Development |

---

## 1. Project Overview

This document defines the requirements for a **Portfolio Website with Admin Panel** — a full-stack web application that allows an AI engineer to showcase their work publicly while maintaining full control over the displayed content through a secure, PHP-powered backend.

The application consists of two distinct layers:

- **Public Portfolio** — A visually impressive, dark-themed single-page responsive front-end that visitors can browse to view projects, skills, and contact the owner.
- **Admin Panel** — A password-protected back-end dashboard where the owner can manage all portfolio content and view incoming contact messages.

The visual design follows a **dark theme with orange accent color** (`#FF6B00`) — a modern, professional aesthetic suited to an AI/tech engineer portfolio.

This project demonstrates mastery of all major topics covered in the Web Development course including HTML, CSS, Bootstrap, JavaScript, PHP, MySQL, sessions, and CRUD operations.

---

## 2. Objectives & Goals

### 2.1 Primary Goals

- Build a professional, responsive dark-themed portfolio website that looks impressive in a live demo.
- Implement a secure admin panel with login, session management, and role-based access.
- Demonstrate full CRUD (Create, Read, Update, Delete) operations on a MySQL database.
- Complete the entire project within a 2-day solo development timeline.

### 2.2 Academic Goals

- Apply HTML5 semantic structure and forms (Week 1-2).
- Use CSS3 and Bootstrap for responsive, attractive UI (Week 3-4, 7).
- Implement JavaScript for interactivity and DOM manipulation (Week 5-6).
- Configure XAMPP and write PHP backend scripts (Week 8).
- Connect PHP to MySQL and perform database operations (Week 10-11).
- Implement PHP authentication with sessions and cookies (Week 12).

---

## 3. Project Scope

### 3.1 In Scope

- Single-page dark-themed public portfolio (`index.php`)
- Sticky navigation bar with smooth-scroll links
- Hero section with profile photo, name, title, CTA buttons, and stats
- Services section (AI services offered)
- About Me section with bio, skill progress rings, and CV download
- Portfolio section with filterable project grid (masonry/card layout)
- Contact section with a form and info columns
- Footer with logo, nav links, social icons, and contact details
- Admin login with MD5-hashed password authentication
- Admin dashboard with summary statistics
- Project management (Add, Edit, Delete, View)
- Contact messages viewer
- Logout functionality with session destruction
- Fully responsive design (mobile to desktop)

### 3.2 Out of Scope

- User registration (only one admin account)
- File/image upload for projects (text-based only for simplicity)
- Email notifications
- Deployment to live server (localhost only)
- Multi-language support

---

## 4. Functional Requirements

### 4.1 Public Portfolio Page (`index.php`)

#### 4.1.1 Navigation Bar (Sticky)

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-01 | Logo | Top-left logo text in orange (`#FF6B00`). | High |
| FR-02 | Nav Links | Links: Home, Services, About Me, Portfolio, Contact Me. Active link highlighted in orange. | High |
| FR-03 | Hire Me Button | Orange CTA button in the navbar, right-aligned. | High |
| FR-04 | Sticky Behavior | Navbar remains fixed at top while scrolling. | High |

#### 4.1.2 Hero Section

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-05 | Greeting Text | Small text: "Hi I am" above the name. | High |
| FR-06 | Full Name | Owner's full name displayed prominently. | High |
| FR-07 | Animated Title | Role text — **"AI Engineer"** — with typewriter/animated effect in orange. | High |
| FR-08 | Social Icons | Row of social media icon links (GitHub, LinkedIn, etc.) below the title. | Medium |
| FR-09 | Hire Me Button | Primary orange CTA button. | High |
| FR-10 | Download CV Button | Secondary outlined button next to Hire Me. | High |
| FR-11 | Stats Row | Three stat counters: **Years of Experience**, **Projects Done**, **Happy Clients** with orange numbers. | High |
| FR-12 | Profile Photo | Circular/oval profile image on the right side of the hero, dark background. | High |

#### 4.1.3 Services Section

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-13 | Section Title | "Services" heading centered with a short subtitle. | High |
| FR-14 | Service Cards | 6 dark cards (3×2 grid) each with an icon, title, and short description. | High |
| FR-15 | Card Hover | Orange border or glow effect on card hover. | Medium |
| FR-16 | Services Content | Cards describe AI-related services: e.g., AI Model Development, Data Analysis, NLP Solutions, Computer Vision, AI Consulting, Automation & Scripting. | High |

#### 4.1.4 About Me Section

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-17 | Two-Column Layout | Left: profile photo. Right: bio text + download CV button. | High |
| FR-18 | Bio Text | Short professional paragraph describing background as an AI engineer. | High |
| FR-19 | Download CV Button | Orange button below the bio text. | High |
| FR-20 | Skill Progress Rings | Row of 5 circular progress indicators with percentage and tool name below each (e.g., Python 100%, TensorFlow 90%, PyTorch 85%, Scikit-learn 80%, Hugging Face 70%). Rings animated in orange. | High |

#### 4.1.5 Portfolio Section

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-21 | Section Title | "Portfolio" heading centered. | High |
| FR-22 | Filter Tabs | Horizontal tab bar: All, Machine Learning, App/Web Design, Data Science, Robotics. Active tab in orange. | High |
| FR-23 | Project Grid | 3-column masonry/card grid of project thumbnail cards. | High |
| FR-24 | Project Card | Each card has a dark background image/preview, a project label/tag at the top-left in orange, and the project name at the bottom. | High |
| FR-25 | Dynamic Load | Projects fetched dynamically from the MySQL database. | High |
| FR-26 | Card Hover | Overlay or border highlight on hover. | Medium |
| FR-27 | Grid Layout | 3 rows × 3 columns visible (9 projects max per page load). | Medium |

#### 4.1.6 Contact Section

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-28 | Section Title | "Contact me" centered heading with short subtitle. | High |
| FR-29 | Two-Column Layout | Left column: Name, Subject, Project fields. Right column: Email, Phone, Message fields. | High |
| FR-30 | Submit Button | Orange "Submit" button below the form, right-aligned. | High |
| FR-31 | Form Submission | On submit, saves to `messages` table in the DB. | High |
| FR-32 | Input Styling | Dark input fields with subtle border, consistent with dark theme. | High |

#### 4.1.7 Footer

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-33 | Logo | Orange logo text top-center of footer. | High |
| FR-34 | Nav Links Row | Repeated nav links: Home, Services, About Me, Portfolio, Contact Me. | Medium |
| FR-35 | Social Icons | Row of social media icons below nav links. | Medium |
| FR-36 | Contact Info | Bottom bar with email and phone number. | Medium |
| FR-37 | Copyright / Credit | Small text at the bottom center. | Low |

---

### 4.2 Admin Authentication (`admin/login.php`)

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-38 | Login Form | Username and password form with validation. | High |
| FR-39 | Password Check | Compares MD5 hash of entered password with DB record. | High |
| FR-40 | Session Creation | On success, creates `$_SESSION['admin']` and redirects to dashboard. | High |
| FR-41 | Error Message | Displays 'Invalid credentials' on failed login attempt. | High |
| FR-42 | Auth Guard | All admin pages check session; redirect to login if not set. | High |
| FR-43 | Logout | Destroys session and redirects to login page. | High |

---

### 4.3 Admin Dashboard (`admin/dashboard.php`)

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-44 | Stats Cards | Shows total number of projects and unread messages. | Medium |
| FR-45 | Quick Navigation | Links to Projects management and Messages viewer. | High |
| FR-46 | Welcome Message | Personalized greeting using session username. | Low |

---

### 4.4 Project Management (`admin/projects.php`)

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-47 | List Projects | Display all projects in a table with title, category, description, tech stack. | High |
| FR-48 | Add Project | Form to add new project (Title, Category, Description, Tech Used, Thumbnail URL). | High |
| FR-49 | Edit Project | Pre-filled form to update existing project details. | High |
| FR-50 | Delete Project | Delete button with JavaScript confirmation dialog. | High |

---

### 4.5 Messages Viewer (`admin/messages.php`)

| ID | Feature | Description | Priority |
|---|---|---|---|
| FR-51 | List Messages | Display all contact messages with name, email, subject, message, and date. | High |
| FR-52 | Delete Message | Allow admin to delete messages with confirmation. | Medium |

---

## 5. Non-Functional Requirements

| Category | Requirement |
|---|---|
| Performance | All pages must load within 2 seconds on localhost. |
| Security | Admin routes must be session-protected. SQL queries must use `mysqli_real_escape_string()` to prevent injection. |
| Usability | UI must be intuitive — no instructions needed to navigate the public portfolio. |
| Responsiveness | Must be functional and visually correct on screen widths from 375px (mobile) to 1440px (desktop). |
| Compatibility | Must run correctly on XAMPP with PHP 7.4+ and MySQL 5.7+. |
| Code Quality | Code must be organized in the defined folder structure with comments on key functions. |

---

## 6. Database Design

**Database Name: `portfolio_db`**

### Table: `projects`

| Column | Type | Constraints | Description |
|---|---|---|---|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique project identifier |
| title | VARCHAR(100) | NOT NULL | Project title |
| category | VARCHAR(50) | NOT NULL | Filter category (e.g., Machine Learning, Data Science) |
| description | TEXT | NOT NULL | Full description of the project |
| tech_used | VARCHAR(200) | NULL | Comma-separated tech stack |
| thumbnail | VARCHAR(255) | NULL | URL or path to project thumbnail image |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Date project was added |

### Table: `messages`

| Column | Type | Constraints | Description |
|---|---|---|---|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique message identifier |
| name | VARCHAR(100) | NOT NULL | Sender's full name |
| email | VARCHAR(100) | NOT NULL | Sender's email address |
| phone | VARCHAR(20) | NULL | Sender's phone number |
| subject | VARCHAR(150) | NULL | Message subject |
| message | TEXT | NOT NULL | Message body |
| sent_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Timestamp of submission |

### Table: `admin`

| Column | Type | Constraints | Description |
|---|---|---|---|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique admin identifier |
| username | VARCHAR(50) | NOT NULL, UNIQUE | Admin login username |
| password | VARCHAR(255) | NOT NULL | MD5-hashed password |

---

## 7. File & Folder Structure

```
portfolio/                    ← Root project folder (inside htdocs/)
├── index.php                 ← Public-facing single-page portfolio
├── contact.php               ← Handles contact form POST submission
├── db.php                    ← Shared database connection (mysqli)
├── assets/
│   ├── style.css             ← Custom dark theme CSS
│   ├── images/               ← Profile photo, project thumbnails
│   └── cv.pdf                ← Downloadable CV file
├── admin/
│   ├── login.php             ← Admin login form and authentication logic
│   ├── dashboard.php         ← Admin home with stats
│   ├── projects.php          ← Full CRUD for projects table
│   ├── messages.php          ← View and delete contact messages
│   └── logout.php            ← Session destroy and redirect
```

---

## 8. UI & Design Specifications

### 8.1 Color Palette

| Element | Color | Hex Code |
|---|---|---|
| Primary Accent / Orange | Bright Orange | `#FF6B00` |
| Page Background | Deep Black | `#0A0A0A` |
| Card / Section Background | Dark Gray | `#111111` / `#1A1A1A` |
| Navbar Background | Pure Black | `#000000` |
| Text Primary | White | `#FFFFFF` |
| Text Secondary | Light Gray | `#AAAAAA` |
| Input Fields Background | Dark | `#1C1C1C` |
| Footer Background | Dark Black | `#0D0D0D` |
| Admin Sidebar | Dark Blue-Gray | `#1e293b` |

### 8.2 Typography

- **Primary Font:** `Poppins` (Google Fonts) — headings, hero name, section titles.
- **Body Font:** `Inter` or system default — paragraph content, card text.
- **Accent/Code:** Monospace — tech stack badges.
- **Hero Name Size:** `~48px`, bold, white.
- **Animated Role Text:** `~28px`, orange, typewriter effect.

### 8.3 Key UI Components

#### Navbar
- Fixed top, dark/black background.
- Logo text in orange on the left.
- Nav links in white; active link underlined or colored orange.
- "Hire Me" filled orange button on the right.

#### Hero Section
- Full-viewport height, dark background.
- Left side: greeting, name, animated orange role text, social icons, two CTA buttons, stats row.
- Right side: circular/oval profile photo with dark gradient overlay or circle crop.
- Stats displayed as: large orange number + small label beneath (e.g., `6+` / `Experience`).

#### Services Cards
- Dark card background (`#1A1A1A`), slightly rounded corners.
- Icon at top (orange), bold white title, small gray description text.
- 3-column grid on desktop, 1-column on mobile.
- Hover: orange left border or orange glow box-shadow.

#### About Me Section
- Two-column: photo left, text right.
- Skill rings: circular SVG/canvas progress indicators, orange fill, percentage in center, tool name below.
- Download CV: orange filled button.

#### Portfolio Grid (MUST MATCH IMAGE)
- Filter tabs row: pill-shaped buttons, active = orange filled, inactive = dark outlined.
- **3-column grid**, each card:
  - Dark card with project thumbnail/preview as background.
  - Small orange category tag/badge top-left.
  - Project name text at the bottom of the card.
  - On hover: slight scale-up + orange border overlay.
- Grid arranged as 3 rows × 3 columns (9 project cards visible).

#### Contact Section
- Dark background, two equal columns for form fields.
- Left column inputs: Name, Subject, Project.
- Right column inputs: Email, Phone, Message (textarea).
- Orange "Submit" button, right-aligned below the two columns.
- Input styling: dark background, subtle gray border, white text, orange focus border.

#### Footer
- Orange logo centered at top.
- Nav links row in the middle.
- Social media icons row below nav links.
- Thin horizontal divider.
- Bottom row: email and phone number side by side.

---

## 9. Technology Stack

| Layer | Technology | Purpose |
|---|---|---|
| Structure | HTML5 | Semantic page structure and forms |
| Styling | CSS3 | Dark theme, animations, transitions, layout |
| UI Framework | Bootstrap 5 | Responsive grid, components, navbar, cards |
| Interactivity | JavaScript (Vanilla) | Typewriter effect, smooth scroll, progress rings, filter tabs, delete confirmations |
| Backend | PHP 7.4+ | Form handling, authentication, CRUD logic, sessions |
| Database | MySQL (phpMyAdmin) | Persistent storage for projects and messages |
| Local Server | XAMPP | Apache + MySQL server environment |
| Icons | Bootstrap Icons / Font Awesome | Service icons, social icons, nav icons |
| Fonts | Google Fonts (Poppins, Inter) | Typography |

---

## 10. Development Plan (2-Day Schedule)

### Day 1 — Frontend + Database + Contact Form

| Time | Task |
|---|---|
| Hour 1 | Set up folder structure, create `portfolio_db` with all 3 tables in phpMyAdmin, write `db.php` |
| Hour 2 | Set up `index.php` skeleton: import Google Fonts, Bootstrap, custom CSS. Build sticky navbar. |
| Hour 3 | Build Hero section: layout, profile photo, animated typewriter title, stats row, CTA buttons |
| Hour 4 | Build Services section: 6 dark cards in a 3×2 Bootstrap grid with icons and hover effect |
| Hour 5 | Build About Me section: two-column layout, bio text, circular skill progress rings (JS/CSS) |
| Hour 6-7 | Build Portfolio section: filter tabs (JS), 3×3 card grid (dynamic from DB), hover effect |
| Hour 8 | Build Contact section + Footer. Write `contact.php` to save form data to DB |

### Day 2 — Admin Panel + Polish + Testing

| Time | Task |
|---|---|
| Hour 1-2 | Build `admin/login.php` with MD5 session authentication and error handling |
| Hour 3 | Build `admin/dashboard.php` with stats cards |
| Hour 4-5 | Build `admin/projects.php` with full CRUD including category field |
| Hour 6 | Build `admin/messages.php` to view and delete messages (with subject/phone columns) |
| Hour 7 | Add session guards to all admin pages, build `logout.php` |
| Hour 8 | Final CSS polish (dark theme consistency, mobile responsiveness), cross-browser testing, demo prep |

---

## 11. Risks & Mitigations

| Risk | Likelihood | Impact | Mitigation |
|---|---|---|---|
| XAMPP not configured correctly | Low | High | Test DB connection on Day 1 first thing. |
| Running out of time on admin panel | Medium | High | Prioritize login + projects CRUD; messages viewer is bonus. |
| Circular progress rings complex to implement | Medium | Medium | Use a lightweight CSS-only ring approach or a small JS library (e.g., Chart.js doughnut). |
| Portfolio filter tabs JS taking long | Low | Medium | Use simple `data-category` attribute + class toggle — no library needed. |
| CSS dark theme inconsistency across sections | Medium | Medium | Define CSS variables at `:root` level on Day 1 and reuse them everywhere. |
| SQL errors / broken queries | Medium | High | Test each query in phpMyAdmin before adding to PHP files. |

---

## 12. CSS Variable Reference

Define these at the top of `style.css` for consistency across the entire site:

```css
:root {
  --color-accent:     #FF6B00;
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

---

## 13. Acceptance Criteria & Success Metrics

The project is considered complete and successful when all of the following are true:

- [ ] Sticky dark navbar renders correctly with orange logo and Hire Me button.
- [ ] Hero section shows name, animated "AI Engineer" typewriter text, profile photo, stats, and both CTA buttons.
- [ ] Services section shows 6 dark cards with icons and hover effect.
- [ ] About Me section shows bio, circular skill progress rings with percentages, and working CV download.
- [ ] Portfolio section shows filter tabs and a 3×3 card grid fetched dynamically from the MySQL database.
- [ ] Contact form saves submitted messages to the database successfully.
- [ ] Footer renders with logo, nav links, social icons, and contact details.
- [ ] Admin can log in with correct credentials and is blocked with wrong credentials.
- [ ] Admin can Add, Edit, and Delete projects — changes reflect on the public portfolio instantly.
- [ ] Admin can view all contact messages with subject and phone fields.
- [ ] Logout destroys session and prevents access to admin pages.
- [ ] Website is fully responsive and looks correct on mobile (375px) and desktop (1440px).
- [ ] All colors use the defined CSS variables — no hardcoded hex values in components.

---

*— End of Document —*

> Confidential — Academic Project | Version 2.0