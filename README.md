# Web Technology Lab

A collection of web-development assignments and laboratory programs completed as part of the Web Technology coursework at **Bangalore Institute of Technology (BIT), Bengaluru**.

The repository brings together two larger web applications and smaller practical exercises covering HTML5, CSS3, JavaScript, jQuery, AJAX, JSON, and PHP.

## Repository Contents

```text
Web-Technology-LAB/
│
├── Assignment 1/                       # Resume and Bio-data website
│   ├── index.html                      # Resume / portfolio page
│   ├── biodata.html                    # Personal bio-data page
│   ├── style.css                       # Shared responsive stylesheet
│   ├── script.js                       # jQuery interactions and UI behaviour
│   ├── README.md                       # Assignment 1 instructions
│   └── assets/
│       ├── mohith-pavan-resume.pdf     # Downloadable resume
│       └── ADD_PROFILE_PHOTO_HERE.txt  # Reminder to add the original profile photo
│
├── Assignment 2/                       # Student Registration Portal
│   ├── index.php                       # Student registration form
│   ├── process.php                     # PHP validation and form processing
│   ├── style.css                       # Responsive black and crimson styling
│   ├── script.js                       # JavaScript and jQuery validation
│   ├── README.md                       # Assignment 2 instructions
│   ├── Dockerfile.vercel               # FrankenPHP container for Vercel
│   ├── Caddyfile                       # Web server configuration
│   ├── vercel.json                     # Vercel container configuration
│   └── .dockerignore                   # Files excluded from the Docker build
│
├── lab 5/                              # Lab 5 practical work
├── lab8/                               # Lab 8 practical work
│
├── lab10/                              # AJAX programming
│   ├── index.html                      # AJAX demonstrations
│   ├── style10.css                     # Lab 10 stylesheet
│   ├── data.txt                        # Text loaded through AJAX
│   └── data.json                       # JSON data used in demonstrations
│
├── labprogram1.html                    # Basic HTML tags
├── labprogram2.html                    # V semester timetable
├── labprogram3.html                    # HTML page styled with CSS
├── labprogram4.html                    # Student registration form
├── labprogram5.html                    # Newspaper layout using HTML and CSS
├── labprogram6.html                    # JavaScript calculator
├── labprogram7.html                    # JSON conversion and SHA-256 hashing
├── labprogram9.html                    # jQuery append and animation
│
├── App.css                             # Application stylesheet
├── style.css                           # Shared / general stylesheet
├── image.png                           # Image resource (BIT logo)
├── newspaper.jpg                       # Image used by the newspaper practical
│
└── README.md                           # Repository documentation
```

> The folder names and paths above reflect the repository layout. The `lab 5/` and `lab8/` folders contain their respective practical work; their individual files are not enumerated here.

---

## Assignments

### Assignment 1 — Resume and Bio-data Website

A responsive, two-page personal resume and bio-data website built using **HTML5, CSS3, JavaScript, and jQuery**. It presents academic information, skills, internship experience, projects, achievements, and contact details in a portfolio-style layout.

**Main pages and files**

| File | Purpose |
|---|---|
| `index.html` | Resume / portfolio page with profile introduction and resume sections. |
| `biodata.html` | Personal bio-data page with educational and contact details. |
| `style.css` | Shared responsive styles, layout, typography, cards, and print styles. |
| `script.js` | jQuery interactions, mobile navigation, reveal effects, and dynamic footer year. |
| `assets/mohith-pavan-resume.pdf` | PDF resume available to view or download. |
| `assets/profile.png` | Original profile photograph referenced by the pages. |

**Features**

- Editorial, responsive portfolio layout with a rounded-square profile image.
- Navigation between the resume and bio-data pages.
- Skills, projects, education, internship, and achievement sections.
- Resume PDF download link.
- jQuery-powered navigation and subtle reveal interactions.
- Print-friendly bio-data page.
- Relative asset and page paths for static hosting.

**Resume information presented**

- Bangalore Institute of Technology — B.Tech in Information Technology (2024–2028), CGPA 8.1.
- Internship at ACCURE POWER TECHNOLOGIES PVT LTD — 2 months.
- Projects: WhatsApp Chat Analyzer, FRIDAY Voice-Controlled Virtual Assistant, Library Management System, and n8n Customer Enquiry Automation Workflow.
- 3rd Place — amBITion 2.0 Hackathon 2025, Bangalore Institute of Technology.
- LeetCode: 70+ problems solved.

The source resume does not list certifications, date of birth, gender, or location. Those personal bio-data fields should only be filled with details intended for publication. The education title is retained as written in the resume: **B.Tech in Information Technology**.

#### Run Assignment 1 locally

1. Open the `Assignment 1` folder in Visual Studio Code.
2. Start the Live Server extension from `index.html`, or run a static local server from that folder:

   ```bash
   python -m http.server 8001
   ```

3. Open <http://localhost:8001> in a browser.

The current `assets/` folder includes a reminder file. Add the original profile photograph as `Assignment 1/assets/profile.png` before publishing; do not use a placeholder image in its place.

#### Deploy Assignment 1 with Cloudflare Pages

Assignment 1 is a static HTML/CSS/JavaScript website and can be deployed separately from the rest of this repository.

1. Sign in to the [Cloudflare Dashboard](https://dash.cloudflare.com/).
2. Open **Workers & Pages → Create application → Pages → Connect to Git**.
3. Connect GitHub and select this repository.
4. Configure the project with these settings:

   | Setting | Value |
   |---|---|
   | Production branch | `main` |
   | Root directory | `Assignment 1` |
   | Framework preset | `None` |
   | Build command | Leave blank |
   | Build output directory | `.` |

5. Save and deploy. Cloudflare publishes only the contents of `Assignment 1`; the other folders remain in the GitHub repository but are not part of this Pages site's output.

The resulting site receives a `*.pages.dev` URL. A custom domain can be connected separately if desired.

---

### Assignment 2 — Student Registration Portal

A responsive online student registration application built using **HTML5, CSS3, JavaScript, jQuery, and PHP**. The form collects student information, validates it in the browser and again on the server, and displays a formatted confirmation page after a successful POST submission.

**Main pages and files**

| File | Purpose |
|---|---|
| `index.php` | Student registration form. |
| `process.php` | PHP POST processing, sanitization, and server-side validation. |
| `style.css` | Responsive registration and confirmation page styling, including print rules. |
| `script.js` | Client-side JavaScript/jQuery validation and photograph preview. |
| `Dockerfile.vercel` | Container build configuration using FrankenPHP. |
| `Caddyfile` | Caddy web server configuration for PHP and static assets. |
| `vercel.json` | Vercel container deployment configuration. |
| `.dockerignore` | Excludes unnecessary local files from the container build. |

**Registration sections**

- **Personal information:** full name, date of birth, gender, email, mobile number, address, city, state, and PIN code.
- **Academic information:** USN / registration number, college, course / department, current semester, previous qualification, and percentage / CGPA.
- **Additional information:** reason for applying and optional profile photograph.

**Features and validation**

- Client-side form validation using JavaScript and jQuery.
- Independent server-side validation using PHP.
- Required-field, email, 10-digit mobile number, 6-digit PIN code, semester, percentage / CGPA, and photograph checks.
- Optional JPG, PNG, or WEBP photograph upload (maximum 2 MB).
- Successful POST requests display a separate registration confirmation page.
- Confirmation page includes Print and Back to Form actions.
- User-provided text is escaped with `htmlspecialchars()` before display.
- Photograph format is checked with PHP `getimagesize()`; the optional Fileinfo extension is not required.
- No database is used. Form data is displayed in the response and is not permanently stored. The uploaded photograph is shown from the request data and is not saved to disk.
- Current visual theme: black / charcoal with crimson-red accents.

#### Run Assignment 2 locally

Install PHP 8.1 or later. On Windows, PHP can be installed separately or through a package manager such as WinGet. Once PHP is available in PATH:

1. Open a terminal inside the `Assignment 2` folder:

   ```powershell
   cd "Assignment 2"
   ```

2. Start PHP's built-in development server:

   ```powershell
   php -S 127.0.0.1:8000
   ```

3. Open <http://127.0.0.1:8000> in a browser.
4. Submit a valid form to view the confirmation page. Press `Ctrl+C` in the terminal to stop the server.

Do not open `index.php` by double-clicking it. PHP must execute through a PHP-enabled server.

#### Deploy Assignment 2 with Vercel (PHP backend)

Assignment 2 uses PHP on the server. It must be deployed using a PHP-capable runtime; deploying the folder as a static-only site will not execute `process.php`.

This project is configured for Vercel's **Container** deployment approach using **FrankenPHP + Caddy**. It does not replace PHP with Node.js, Python, or another backend language.

1. Push the repository, including the `Assignment 2` folder and its deployment files, to GitHub.
2. In the [Vercel Dashboard](https://vercel.com/dashboard), choose **Add New → Project** and import the same GitHub repository.
3. Set **Root Directory** to `Assignment 2`.
4. Use the Container deployment configuration supplied by `vercel.json` and `Dockerfile.vercel`.
5. Do not add a Node.js build command. Vercel should build and run the included PHP container.
6. Deploy and test the generated `*.vercel.app` URL with both valid and invalid form submissions.

Assignment 2 is a separate Vercel project, even though it lives in the same GitHub repository as Assignment 1. The two assignments can therefore have separate hosted URLs and deployment settings.

> **Hosting note:** Vercel's PHP container deployment uses a server-side runtime. Confirm the current Vercel plan limits and project/container availability in the Vercel dashboard before deployment. Static Cloudflare Pages hosting is appropriate for Assignment 1, not for this traditional PHP processing flow.

---

## Laboratory Programs

The repository also contains individual practical exercises at the root and inside the `lab 5/`, `lab8/`, and `lab10/` directories.

| Program / folder | Topic | Main concepts demonstrated |
|---|---|---|
| `labprogram1.html` | Basic HTML tags | Headings, paragraphs, line breaks, blockquotes, preformatted text, and text formatting. |
| `labprogram2.html` | V-semester timetable | HTML tables, rows, columns, captions, `rowspan`, `colspan`, and CSS styling. |
| `labprogram3.html` | Styled HTML page | External CSS, element/class/ID selectors, links, images, and text styling. |
| `labprogram4.html` | Registration form | Text and email inputs, password field, radio buttons, dropdowns, checkboxes, and textarea. |
| `labprogram5.html` | Newspaper page | Semantic HTML sections, articles, aside, figure, image, table, and footer. |
| `labprogram6.html` | Simple calculator | JavaScript functions, input values, arithmetic operations, and conditional handling. |
| `labprogram7.html` | JSON converter | JSON parsing, object conversion, date conversion, JSON-to-CSV, CSV-to-JSON, and SHA-256 hashing. |
| `labprogram9.html` | jQuery append and animation | DOM manipulation, appending paragraphs/list items, animation, and CSS changes through jQuery. |
| `lab10/` | AJAX programming | `XMLHttpRequest`, jQuery `$.ajax()`, `getJSON()`, and JSON parsing. |
| `lab 5/` | Lab 5 practicals | Folder containing Lab 5 coursework. |
| `lab8/` | Lab 8 practicals | Folder containing Lab 8 coursework. |

### Lab 10 — AJAX Programming

The Lab 10 page demonstrates asynchronous data retrieval and JSON handling:

| Method | Description |
|---|---|
| JavaScript AJAX | Uses `XMLHttpRequest` to retrieve text from `data.txt`. |
| jQuery AJAX | Uses `$.ajax()` to load external text data. |
| `getJSON()` | Retrieves and displays data from `data.json`. |
| `parseJSON()` | Parses a JSON string into a JavaScript object. |

Run `lab10/index.html` through a local development server such as VS Code Live Server so that the text and JSON requests work correctly.

---

## Technologies Used

- **HTML5** — Page structure, forms, and semantic elements.
- **CSS3** — Responsive layouts, styling, transitions, and print styles.
- **JavaScript** — Client-side interactions, validation, and calculations.
- **jQuery** — DOM manipulation, animations, and simplified AJAX.
- **PHP** — Server-side form processing and validation in Assignment 2.
- **AJAX** — Asynchronous retrieval of text and JSON resources.
- **JSON** — Structured data conversion and exchange.
- **FrankenPHP and Caddy** — PHP container and web server used by Assignment 2's Vercel deployment configuration.
- **Git and GitHub** — Version control and source-code hosting.
- **Cloudflare Pages** — Static hosting for Assignment 1.
- **Vercel** — PHP container hosting for Assignment 2.

## General Setup

Clone the repository using the URL shown in its GitHub page:

```bash
git clone <your-repository-url>
cd <repository-folder>
```

Open the repository folder in Visual Studio Code. Run static HTML pages using Live Server. Run Assignment 2 from its own directory using PHP's built-in development server as described above.

## Author

**Mohith Pavan**  
Bangalore Institute of Technology (BIT), Bengaluru  
Web Technology Laboratory

---

This repository is maintained for academic and learning purposes. Individual assignments and laboratory exercises are organized into separate folders or files so that they can be explored and run independently.
