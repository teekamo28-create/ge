# Requirements Implementation Map

This document maps each project requirement to where it is implemented in **BiteVaccination**.

---

## MVC Architecture

| Requirement | Status | File(s) |
|-------------|--------|---------|
| Uses MVC Architecture | ✅ | `index.php` (front controller), `core/Controller.php`, `core/Model.php` |
| Separate Models folder | ✅ | `models/` — `User.php`, `Patient.php`, `Appointment.php`, `Vaccination.php`, `AnimalBite.php` |
| Separate Views folder | ✅ | `views/` — grouped by feature (`auth/`, `dashboard/`, `patients/`, etc.) |
| Separate Controllers folder | ✅ | `controllers/` — `AuthController.php`, `DashboardController.php`, etc. |
| Proper folder organization | ✅ | `config/`, `core/`, `controllers/`, `models/`, `views/`, `helpers/`, `database/`, `js/`, `docs/` |
| Database logic inside Models only | ✅ | All SQL in `models/*.php` (e.g. `models/Vaccination.php` `getVaccinationsWithFilters()`) |
| UI code separated in Views | ✅ | `views/**/*.php` — no SQL in views |
| Request handling inside Controllers | ✅ | `controllers/*Controller.php` — e.g. `AuthController::login()`, `VaccinationController::index()` |

---

## User Roles & Access

| Requirement | Status | File(s) |
|-------------|--------|---------|
| At least 2 user roles | ✅ | 4 roles: `admin`, `staff`, `receptionist`, `patient` — `database/create_tables.sql` line 12 |
| Different access per role | ✅ | `DashboardController::index()` switch — `controllers/DashboardController.php` lines 22–37 |
| Functional login system | ✅ | `controllers/AuthController.php` `login()`, `models/User.php` `authenticate()` |
| User registration | ✅ | `controllers/AuthController.php` `register()`, `views/auth/register.php` |
| PHP Session implemented | ✅ | `config/config.php` lines 13–14 (`session_start()`) |
| Session destruction/logout | ✅ | `AuthController::logout()` — `session_destroy()` |
| Session validation/protected pages | ✅ | `core/Controller.php` `requireAuth()`, used in all protected controllers |

**Role-specific dashboards:**
- Admin → `views/dashboard/admin.php`
- Staff → `views/dashboard/staff.php`
- Receptionist → `views/dashboard/receptionist.php`
- Patient → `views/dashboard/patient.php`

**Role constants:** `config/config.php` — `ROLE_ADMIN`, `ROLE_STAFF`, `ROLE_RECEPTIONIST`, `ROLE_PATIENT`

**Admin user management:** `controllers/UserController.php`, `views/users/index.php`, `views/users/create.php`

---

## Security

| Requirement | Status | File(s) |
|-------------|--------|---------|
| Password hashing | ✅ | `models/User.php` — `password_hash()` / `password_verify()` |
| Secure authentication | ✅ | `models/User.php` `authenticate()` — prepared statement + verify |
| Change password feature | ✅ | `controllers/AuthController.php` `changePassword()`, `views/auth/change-password.php` |
| Encryption for sensitive data | ✅ | `helpers/Security.php` — `encrypt()` / `decrypt()` (AES-256-CBC) |
| SQL Injection prevention | ✅ | PDO prepared statements in all models |
| Prepared statements used | ✅ | e.g. `models/Vaccination.php`, `models/User.php` |
| Input sanitization | ✅ | `core/Controller.php` `sanitize()` — `htmlspecialchars` + trim |
| XSS prevention | ✅ | `helpers/Security.php` `e()`, used in views e.g. `views/dashboard/patient.php` |
| Session security | ✅ | `config/config.php` — httponly, secure, samesite cookies |
| CSRF protection | ✅ | `core/Controller.php` `generateCSRF()`, `requireCsrf()`, `views/partials/csrf_field.php` |

---

## Data Management Tables

| Requirement | Status | File(s) |
|-------------|--------|---------|
| Data sorting | ✅ | `models/Vaccination.php` `getVaccinationsWithFilters()` + `sort` param; UI: `views/vaccinations/index.php` |
| Data filtering/search | ✅ | Vaccinations: date/type/status filters; Patients: search — `controllers/PatientController.php` |
| Pagination | ✅ | `views/vaccinations/index.php`, `views/appointments/index.php`, `views/patients/index.php` |
| Organized table display | ✅ | Tailwind tables in all index views |

---

## Form Handling

| Requirement | Status | File(s) |
|-------------|--------|---------|
| Data input forms | ✅ | `views/auth/register.php`, `views/patients/create.php`, `views/appointments/create.php`, etc. |
| PHP server-side processing | ✅ | All `*Controller.php` POST handlers |
| JavaScript validation | ✅ | `js/script.js` — `validateForm()`, `data-validate="true"` on forms |
| Required field validation | ✅ | HTML5 `required` + server-side in controllers |
| Pattern validation | ✅ | `views/auth/register.php` (phone), `views/users/create.php` (username pattern) |
| Error handling/messages | ✅ | `$_SESSION['error']` / `$_SESSION['success']` in views |

---

## Data Formatting

| Requirement | Status | File(s) |
|-------------|--------|---------|
| Date formatting | ✅ | `helpers/Format.php` `date()`, `time()`, `datetime()` |
| Text formatting | ✅ | `helpers/Format.php` `text()`, `title()` |
| Currency formatting | ✅ | `helpers/Format.php` `currency()` — ₱ symbol |
| Decimal/percentage formatting | ✅ | `helpers/Format.php` `percent()`, `number()` |
| Reusable helper functions | ✅ | `helpers/Format.php` (loaded in `config/config.php`) |

---

## Routing & Navigation

| Requirement | Status | File(s) |
|-------------|--------|---------|
| Organized navigation menu | ✅ | Sidebars in `views/dashboard/admin.php`, `views/partials/patient_sidebar.php` |
| Structured route handling | ✅ | `index.php` `$routes` array (lines 45–82) |
| URL parameter handling | ✅ | `index.php` URI parsing; `$_GET['id']` in controllers |
| Query parameter usage | ✅ | `?page=`, `?date=`, `?sort=`, `?search=` in list pages |
| Logical page flow | ✅ | Login → Dashboard → feature pages; role-based redirects |

**.htaccess:** `.htaccess` — rewrite to `index.php`

---

## API Integration

| Requirement | Status | File(s) |
|-------------|--------|---------|
| External API integrated | ✅ | Public APIs health endpoint |
| API data retrieved | ✅ | `controllers/DashboardController.php` `getHealthTip()` — cURL / file_get_contents |
| API data displayed | ✅ | `views/dashboard/patient.php` — Health Tip section |
| Proper API response handling | ✅ | JSON decode + fallback tip in `getHealthTip()` |

**Internal JSON API:** `dashboard/vaccinationStats` — `DashboardController::vaccinationStats()`, consumed by `js/script.js`

---

## Data Analytics

| Requirement | Status | File(s) |
|-------------|--------|---------|
| Admin analytics dashboard | ✅ | `views/dashboard/admin.php` |
| Total records displayed | ✅ | Stat cards — patients, appointments, vaccinations, users |
| System activity summary | ✅ | Recent Activities table — `DashboardController::getRecentActivities()` |
| Charts/graphs/statistics | ✅ | Chart.js bar chart — `views/dashboard/admin.php` + `$vaccinationStats` |
| Reports or summarized data | ✅ | `controllers/ReportController.php`, `views/reports/index.php`, `views/reports/view.php` |

---

## General Requirements

| Requirement | Status | File(s) |
|-------------|--------|---------|
| Working web-based system | ✅ | PHP + MySQL via XAMPP |
| Proper PHP usage | ✅ | OOP, PDO, sessions |
| Proper MySQL usage | ✅ | `config/database.php`, `database/create_tables.sql` |
| Proper HTML/CSS usage | ✅ | Tailwind CSS in all views |
| Proper JavaScript usage | ✅ | `js/script.js` |
| Functional authentication | ✅ | Full auth flow |
| Organized database design | ✅ | `database/create_tables.sql` |
| Clean code structure | ✅ | MVC separation |
| Readable/commented code | ✅ | Comments in controllers, setup, helpers |
| Basic documentation | ✅ | `README.md`, this file |
| README / installation guide | ✅ | `README.md`, `setup.php` |
| ERD / Database diagram | ✅ | `docs/ERD.md` (Mermaid diagram) |
| Responsive design | ✅ | Tailwind `md:`, `lg:` breakpoints, viewport meta |
| Consistent UI/UX | ✅ | Shared Tailwind + Font Awesome across pages |

---

## Quick File Tree

```
BiteVaccination/
├── index.php              # Routes & front controller
├── setup.php              # Database installer
├── config/
│   ├── config.php         # App config, roles, sessions
│   └── database.php       # PDO connection
├── core/
│   ├── Controller.php     # Base controller (auth, CSRF, views)
│   └── Model.php          # Base model (CRUD)
├── controllers/           # Request handlers
├── models/                # Database logic
├── views/                 # HTML/PHP templates
├── helpers/
│   ├── Format.php         # Formatting helpers
│   └── Security.php       # XSS escape, encryption
├── js/script.js           # AJAX, validation, live stats
├── database/create_tables.sql
└── docs/
    ├── REQUIREMENTS_MAP.md  # This file
    └── ERD.md               # Database diagram
```

---

## How to Demo Each Area

1. **MVC** — Show `controllers/VaccinationController.php` calling `models/Vaccination.php` and rendering `views/vaccinations/index.php`.
2. **Roles** — Log in as admin vs register a patient account; show different dashboards.
3. **Security** — Show `User.php` password hash; try login; show CSRF field in register form.
4. **Tables** — Open Vaccinations page; use filters, sort, and pagination.
5. **Forms** — Submit registration with empty fields (validation); with valid data (success).
6. **Formatting** — Point to `helpers/Format.php` and usage in reports view.
7. **Routing** — Open `index.php` route list; navigate via sidebar URLs.
8. **API** — Open patient dashboard; show Health Tip from external API.
9. **Analytics** — Admin dashboard stat cards + vaccination chart + Reports page.
