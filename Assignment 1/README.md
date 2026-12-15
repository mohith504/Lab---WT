# Mohith Pavan — Resume & Bio-data Website

A responsive, two-page personal portfolio built with **HTML5, CSS3, JavaScript, and jQuery**. The project is static and ready to publish with GitHub Pages.

## Project structure

```text
mohith-resume-biodata/
├── index.html
├── biodata.html
├── style.css
├── script.js
├── README.md
└── assets/
    ├── mohith-pavan-resume.pdf
    └── profile.png       # Add your supplied profile photo here
```

## Add your profile photo

The uploaded profile photo was not present with the resume file when this project was assembled. Copy your original photo into `assets/` and name it exactly:

```text
profile.png
```

The pages already reference `assets/profile.png`. The photo is not generated or replaced with a stock image.

## Run locally

Open the project folder in VS Code and start a local server. For example, with the **Live Server** extension, right-click `index.html` and choose **Open with Live Server**.

You can also run a simple Python server from the project folder:

```bash
python -m http.server 8000
```

Then visit `http://localhost:8000`.

## Publish with GitHub Pages

1. Create a GitHub repository (or open the repository you want to use).
2. Put the contents of this folder in the repository root. `index.html` must be at the root.
3. Commit and push the files to the repository's `main` branch.
4. Open **Settings → Pages** in GitHub.
5. Under **Build and deployment**, select **Deploy from a branch**.
6. Select branch `main` and folder `/ (root)`, then save.
7. Wait for GitHub Pages to publish the site and open the generated URL.

All local website links and asset paths are relative, so the project works from a GitHub Pages repository URL.

## Included interactions

- Responsive glass-style navigation with a mobile hamburger menu.
- Scroll reveal animations with a reduced-motion fallback.
- Dynamic footer year.
- Resume PDF download from the hero and bio-data page.
- Print-friendly bio-data page (`Print Bio-data`).
- Responsive layouts for mobile, tablet, laptop, and desktop.

## Resume content notes

The resume details were transcribed from the supplied three-page PDF. The PDF lists:

- Bangalore Institute of Technology — B.Tech in Information Technology (2024–2028), CGPA 8.1.
- Internship at ACCURE POWER TECHNOLOGIES PVT LTD — 2 months.
- Four projects: WhatsApp Chat Analyzer, FRIDAY Voice-Controlled Virtual Assistant, Library Management System, and n8n Customer Enquiry Automation Workflow.
- 3rd Place at amBITion 2.0 Hackathon 2025 and 70+ LeetCode problems solved.
- No certifications, date of birth, gender, or location details were listed in the provided resume. Add the personal details you want to publish by editing `biodata.html`.

The education entry states **B.Tech in Information Technology**; the professional summary in the source PDF describes the candidate as a Computer Science undergraduate. The degree wording is kept as listed in the education section.

## External resources

The site loads Google Fonts and jQuery from their public CDNs. Those external resources require an internet connection; the website's own pages and assets are hosted locally in the repository.
