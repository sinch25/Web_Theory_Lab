# Online Application / Registration Form

A basic classroom web application using HTML, CSS, JavaScript, jQuery and PHP. The applicant fills in the form; PHP checks the submitted data and prints a formatted confirmation page after submission.

## Run locally

1. Install PHP and open PowerShell or a terminal in this folder.
2. Run `php -S localhost:8000`.
3. Open `http://localhost:8000` in a browser.

PHP is required; opening `index.php` directly as a file will not process the form. jQuery is loaded from the official CDN, so the browser needs internet access for its small character counter and client-side form check. PHP also validates the submitted values on the server.

## Host online

GitHub Pages only serves static files and does not execute PHP. Use a PHP-capable host instead. For example, InfinityFree advertises PHP hosting and supports uploading a site using its online File Manager or FTP: <https://www.infinityfree.com/>.

1. Create a PHP hosting account and a website/subdomain in its control panel.
2. Open the site's File Manager and its web root (often named `htdocs` or `public_html`).
3. Upload `index.php`, `style.css`, and `script.js` into that web root.
4. Open the website address assigned by the host; `index.php` should load as the home page.

This sample only echoes a successful submission on screen. It does not save applications, send email, or connect to a database. Avoid entering real sensitive personal details in a classroom demo.
