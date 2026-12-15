# Assignment 2 – Student Registration Portal

A responsive student registration web application built with **HTML5, CSS3, JavaScript, jQuery and PHP**. The application collects personal, academic and application information, validates it in the browser and again on the server, then displays a formatted confirmation page after a successful POST request.

## Project structure

```text
Assignment 2/
├── index.php              # Student registration form
├── process.php            # PHP POST processing and server-side validation
├── style.css              # Responsive UI and print styles
├── script.js              # jQuery validation, image preview and print action
├── README.md              # Project documentation
├── Dockerfile.vercel      # Vercel container image using FrankenPHP
├── Caddyfile              # HTTP/PHP server configuration
├── vercel.json            # Selects Vercel's Container framework
└── .dockerignore          # Excludes local development files from image builds
```

## Features

- Personal information: name, date of birth, gender, email, mobile, address, city, state and PIN code.
- Academic information: USN/registration number, college, course/department, semester, previous qualification and percentage/CGPA.
- Additional information: reason for applying and an optional profile photograph.
- Client-side validation with jQuery and clear inline error messages.
- Server-side PHP validation for every required field, email, 10-digit mobile number, 6-digit PIN code, semester, percentage/CGPA and image type/size (detected with PHP `getimagesize()`, so the optional Fileinfo extension is not required).
- Successful submissions display a separate confirmation page with all submitted details.
- Confirmation page includes Print and Back to Form actions.
- User-entered text is escaped with `htmlspecialchars()` before it is displayed.
- No database is used. Text submissions are displayed in the response and are not stored permanently. The optional image is validated with `getimagesize()` and embedded into the confirmation response from memory; the optional Fileinfo extension is not required, and the image is not saved to disk.

## Run locally (PHP built-in server)

1. Install PHP 8.1 or later. PHP 8.4 is used in the Vercel container image.
2. Open a terminal inside the `Assignment 2` folder.
3. Start PHP's built-in development server:

   ```bash
   php -S 127.0.0.1:8000
   ```

4. Open <http://127.0.0.1:8000> in your browser.
5. Complete the form and click **Submit application**. A valid POST request is processed by `process.php`.
6. Press **Ctrl+C** in the terminal to stop the server.

> Do not open `index.php` by double-clicking it. PHP must run through a PHP-enabled web server for the form submission to work.

## Run the Vercel container locally (optional)

Install Docker Desktop and start its Docker engine. From the `Assignment 2` directory, run:

```bash
docker build -f Dockerfile.vercel -t campusdesk-registration .
docker run --rm -p 8080:80 -e PORT=80 campusdesk-registration
```

Open <http://localhost:8080>. This checks the same FrankenPHP/Caddy container approach used for deployment.

## Deploy to Vercel (PHP backend enabled)

This project uses Vercel's documented **Docker/Container deployment approach for PHP with FrankenPHP**. It does not use the community `vercel-php` runtime and does not replace PHP with Node.js or another backend language.

1. Push the `Assignment 2` folder to your GitHub repository (for example, `lab--WT`). Keep Assignment 1 and the other lab folders unchanged.
2. In the Vercel dashboard, select **Add New → Project** and import the same GitHub repository.
3. In **Configure Project**, set **Root Directory** to `Assignment 2`.
4. Keep the framework/container preset as **Container**. The included `vercel.json` selects it, and `Dockerfile.vercel` provides the PHP image.
5. Do not enter a Node.js build command or install command. Vercel builds the container from `Dockerfile.vercel`.
6. Deploy. Vercel builds the FrankenPHP image and routes web requests to the container. The `Caddyfile` points the document root at `/app/public`, where the PHP pages and static assets are copied.
7. Open the generated `*.vercel.app` URL. Test both a valid submission and invalid values on the deployed site.

For this repository layout, Assignment 2 is a **separate Vercel project** with `Assignment 2` as its Root Directory. Assignment 1 can remain a separate Cloudflare Pages project using its own root directory and hosting configuration.

### Vercel cost note

Vercel's Hobby plan is free for personal, non-commercial projects and includes monthly Fluid Compute allowances. The published Hobby allowance currently includes 4 Active CPU hours, 360 GB-hours of provisioned memory and 1 million function invocations. Usage limits and platform terms apply; this is not unlimited hosting. Check the current Vercel pricing and Hobby plan pages before relying on it for a public or commercial service.

## Why not Cloudflare Pages for this PHP version?

Cloudflare Pages is suitable for the static HTML/CSS/JavaScript Assignment 1 website, but it does not natively execute a traditional `process.php` file. This Assignment 2 project therefore uses Vercel's PHP-capable container runtime. Do not deploy this folder to Cloudflare Pages as a static site and expect PHP form processing to run.

## Validation and behaviour

- All form fields except the profile photograph are required.
- Email must have a valid email format.
- Mobile number must contain exactly 10 digits (India mobile format without `+91` in the input).
- PIN code must contain exactly 6 digits.
- Percentage must be between 0 and 100; CGPA must be between 0 and 10.
- The optional photograph must be JPG, PNG or WEBP and no larger than 2 MB.
- When PHP validation fails, the user is redirected to the form with text values retained where possible and inline/server error messages shown.
- When validation succeeds, the server returns a confirmation page. Submitted details are escaped before being rendered.

## Manual test checklist

- [ ] Open the form and confirm its CSS and JavaScript load.
- [ ] Submit an empty form and confirm client-side errors appear.
- [ ] Submit an invalid email, mobile number and PIN code.
- [ ] Submit an out-of-range percentage and CGPA.
- [ ] Submit valid data and verify every submitted field appears on the confirmation page.
- [ ] Upload a valid JPG/PNG/WEBP under 2 MB and confirm it appears as a preview on the result page.
- [ ] Try a non-image or image over 2 MB and confirm it is rejected.
- [ ] Confirm the Print button opens the browser print dialog.
- [ ] Test at mobile and desktop widths.
- [ ] Test the deployed Vercel URL; PHP processing must execute on the server.

## Technologies

HTML5 · CSS3 · JavaScript · jQuery 3.7.1 · PHP 8.4 · FrankenPHP · Caddy · Vercel Container Runtime
