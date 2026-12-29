# Online Application Form

A simple, responsive, and beginner-friendly **Online Application / Registration Form** built using **HTML, CSS, JavaScript, jQuery, and PHP** — with no database required. Ready to run locally in **XAMPP** and deploy on **Render** using Docker.

---

## Technologies Used

- **HTML5** – Builds the structured application form and navigation bar.
- **CSS3** – Blue, white, and light-grey responsive layout for desktop and mobile.
- **JavaScript** – Basic client-side validation helper functions (name, nationality, email, mobile, dates, year, score).
- **jQuery (3.7.1)** – Required-field checks, live field highlighting, inline validation messages, and a fade-in effect on `result.php`.
- **PHP (8.2)** – Server-side form processing, CSRF protection, validation, sessions, `htmlspecialchars()` XSS protection, and result rendering.
- **Docker** – Packages PHP + Apache for cloud deployment on Render.

---

## Features & Form Sections

### A. Personal Details
- Full Name
- Date of Birth
- Gender (`Male` / `Female` / `Other`)
- Nationality
- Email Address
- Mobile Number (10 digits)
- Residential Address

### B. Educational Details
- Highest Qualification
- College / School Name
- University / Board
- Year of Passing
- Percentage / CGPA

### C. Application Details
- Course Applied For
- Application Date (defaults to today)
- Study Mode (`Regular` / `Distance`)

### D. Additional Details
- Languages Known (checkboxes + optional Other Language)
- Hobbies *(optional)*
- Personal Interests *(optional)*

---

## Project Structure

| File | Description |
| --- | --- |
| `index.php` | Main application form with navigation bar, sections A–D, CSRF token, and server error display |
| `process.php` | Receives `POST` data, validates all fields on the server with PHP, saves data in session, and redirects |
| `result.php` | Displays the formatted submission summary safely with `htmlspecialchars()` and jQuery fade-in |
| `style.css` | Clean blue, white, and light-grey responsive stylesheet |
| `script.js` | Plain JavaScript validation helpers + jQuery interactive checks, highlighting, and fade-in effect |
| `Dockerfile` | Official `php:8.2-apache` container configuration for Render deployment |
| `.dockerignore` | Excludes `.git`, `README.md`, and `.zip` files from the Docker build context |

---

## How It Works

```text
index.php (Form)
   │
   ├─► script.js (JavaScript + jQuery client-side checks & highlighting)
   │
   ▼  HTTP POST
process.php (PHP server-side validation + CSRF check)
   │
   ├── Invalid ─► Saves errors & old values in $_SESSION ─► Redirects to index.php
   │
   └── Valid   ─► Generates Application ID (APP-YYYY-XXXXXX) ─► Redirects to result.php
                                                                    │
                                                                    ▼
                                               Displays details with htmlspecialchars()
                                               + jQuery smooth fade-in effect
```

- Uses the **Post/Redirect/Get (PRG)** pattern to prevent duplicate form submission on page refresh.
- Uses **PHP sessions** only — no MySQL or external database needed.
- Keeps previously typed values when validation fails so the user does not have to retype everything.

---

## Run Locally with XAMPP

1. Copy this project folder into `C:\xampp\htdocs\OnlineApplicationForm\`.
2. Open **XAMPP Control Panel** and click **Start** next to **Apache**.
3. Open your browser and visit:
   - `http://localhost/OnlineApplicationForm/` *(default Apache port 80)*
   - `http://localhost:8080/OnlineApplicationForm/` *(if your XAMPP Apache listens on port 8080)*

---

## Deploy on Render (Cloud Hosting)

> **Note:** GitHub Pages and Netlify only serve static files and **cannot execute PHP**. Use a PHP-compatible host such as **Render** (via Docker) or **InfinityFree**.

1. Sign in to [Render](https://render.com/) with GitHub.
2. Click **New +** → **Web Service**.
3. Select this repository: `hemanth6366642272-bit/online-application-form`.
4. Configure:
   - **Runtime:** `Docker` *(automatically detects `Dockerfile`)*
   - **Branch:** `main`
   - **Instance Type:** `Free`
5. Click **Create Web Service** and wait for the build to finish.
6. Open your live `https://<service-name>.onrender.com` URL.

*(On Render's Free tier, inactive services sleep after ~15 minutes and take ~30–50 seconds to wake up on the first visit.)*

### Alternative: InfinityFree
Upload the 5 web files (`index.php`, `process.php`, `result.php`, `style.css`, `script.js`) directly into `htdocs/` using File Manager or FTP.

---

## Testing Checklist

1. **Empty submission** – Verify jQuery highlights empty required fields and displays error messages.
2. **Invalid email / mobile** – Enter `abc` for email or `12345` for mobile and confirm validation catches both.
3. **Server-side PHP validation** – Disable JavaScript in browser DevTools (`F12` → Settings → *Disable JavaScript*), submit invalid data, and confirm `process.php` displays server-side errors while preserving valid inputs.
4. **Valid submission** – Fill all required fields, submit, and confirm `result.php` fades in with **`Application Submitted Successfully!`**, an `APP-YYYY-XXXXXX` ID, and every entered detail.
5. **XSS safety check** – Enter `<script>alert("test")</script>` inside Hobbies and confirm it displays safely as plain text on `result.php`.
6. **Reset / New Application** – Click **Reset Form** on `index.php` and **Submit Another Application** on `result.php`.
7. **Responsive layout** – Check the form on both desktop and mobile screen widths.

---

## Repository

- GitHub: https://github.com/hemanth6366642272-bit/online-application-form
