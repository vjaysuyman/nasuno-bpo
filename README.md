# Nasuno BPO OPC WordPress Theme

Responsive WordPress theme for the Nasuno BPO OPC website. This repository contains the custom theme only; it does not include WordPress core, the local `wp-config.php`, or a copy of the live database.

## Requirements

- Windows with [XAMPP](https://www.apachefriends.org/) or another local PHP/MySQL web server
- WordPress 6.0 or later (the theme's declared minimum)
- PHP 7.4 or later (the theme's declared minimum; use a currently supported PHP release for a new install)
- MySQL or MariaDB
- [Git for Windows](https://git-scm.com/download/win) if installing the theme by cloning this repository
- A modern browser

The Tailwind CSS CDN is used on selected detail pages, so those pages need an internet connection when loaded. The main theme styles, JavaScript, images, and background video are included in this repository.

## Run the site locally from a fresh WordPress install

### 1. Install and start XAMPP

Install a current [XAMPP for Windows](https://www.apachefriends.org/download.html), then open the XAMPP Control Panel and start **Apache** and **MySQL** (XAMPP bundles MariaDB). WordPress currently recommends PHP 8.3+ and MariaDB 10.11+ or MySQL 8.4+; XAMPP provides current Windows packages with supported PHP and MariaDB versions. See the [WordPress requirements](https://wordpress.org/about/requirements/) before setup.

### 2. Install WordPress

1. Download WordPress from [wordpress.org/download](https://wordpress.org/download/) and extract it into `C:\xampp\htdocs\nasuno-bpo`.
2. Open `http://localhost/phpmyadmin/` and create a database named `nasuno_bpo_demo` using the `utf8mb4_unicode_ci` collation.
3. Open `http://localhost/nasuno-bpo/` and complete the WordPress installer. For a standard XAMPP setup, the database host is `localhost`, the database user is `root`, and the password is blank unless you changed it. Choose a local WordPress administrator username and password.

### 3. Add and activate this theme

This project is prepared for the public repository `vjaysuyman/nasuno-bpo`. To install the theme in the professor's WordPress site, run this in PowerShell after installing WordPress:

```powershell
git clone https://github.com/vjaysuyman/nasuno-bpo.git C:\xampp\htdocs\nasuno-bpo\wp-content\themes\nasuno-bpo
```

If the theme files have already been copied to that folder, skip the clone command. In WordPress, open **Appearance → Themes** and activate **Nasuno BPO**.

On activation, the theme creates its starter pages, assigns the Home page, and sets up its navigation. The visual content is provided by the theme templates, so a database export is not required for a fresh demo install. The page templates include:

- Home, About Us, Services, Why Choose Us, and Contact Us
- Mission & Vision, Core Values, Our Workspace, and Visit Us
- Customer Service, Sales Representatives, Data Entry, and Lead Generation
- Why Nasuno, Our Strengths, How It Works, Partnership Promise, and FAQs

After activation, open **Settings → Permalinks**, select **Post name**, and click **Save Changes** once. Then visit `http://localhost/nasuno-bpo/`.

### 4. Contact form email

The contact form uses WordPress mail delivery (`wp_mail`). Local XAMPP installations commonly do not send email until SMTP is configured. For a local demonstration, the rest of the form and site will work without SMTP; to demonstrate actual delivery, configure an SMTP plugin with a test email account and send a test message.

## Database export and import

### Recommended: use a fresh database

For a clean professor demo, create the database during the WordPress installation and activate this theme. The theme creates the required pages and the design content lives in the theme files, so sharing the current live/local database is unnecessary.

### Optional: export a sanitized demo database as SQL

Only include a database dump if you specifically need to preserve WordPress content or settings created in the dashboard. A database export can contain administrator account hashes, email addresses, contact form submissions, site URLs, and other private information. Do **not** publish an unreviewed dump of your working site.

To make a demo export safely:

1. Make a separate demo copy of the site using fake/demo accounts and remove real contact submissions and private user data.
2. In `http://localhost/phpmyadmin/`, select the demo database, choose **Export → Custom → SQL**, and export it as `nasuno-demo.sql`.
3. Review the SQL file before sharing it. Confirm it contains no real user data, credentials, API keys, or private messages.
4. Put the reviewed file at `database/nasuno-demo.sql`. The `.gitignore` allows only this exact SQL filename; all other SQL exports remain ignored.

To import an included SQL file on the professor's computer:

1. Create an empty MySQL database in phpMyAdmin.
2. Select that database, choose **Import**, select `database/nasuno-demo.sql`, and start the import.
3. Point the WordPress install's `wp-config.php` at that database. The standard XAMPP local settings are database host `localhost`, user `root`, and a blank password unless changed.
4. If the imported site's address differs from `http://localhost/nasuno-bpo`, update WordPress's site address with a serialization-safe WordPress migration tool before browsing the site. Do not use a plain SQL search-and-replace on WordPress option values.

For most class demonstrations, the fresh-install method above is simpler and safer than importing a database.

## GitHub publishing

The GitHub repository `vjaysuyman/nasuno-bpo` is blank, so it is ready to receive this theme. Paste the following into PowerShell. It prompts for Git identity if it is not already configured and requires you to confirm the staged-file review:

```powershell
Set-Location 'C:\xampp\htdocs\nasuno-bpo\wp-content\themes\nasuno-bpo'
git init
git add -A
git status --short
$gitName = git config user.name
if (-not $gitName) {
    $gitName = Read-Host 'Name to show on commits'
    git config --global user.name $gitName
}
$gitEmail = git config user.email
if (-not $gitEmail) {
    $gitEmail = Read-Host 'Email to show on commits'
    git config --global user.email $gitEmail
}
$reviewed = Read-Host 'Review the files above. Type YES to continue'
if ($reviewed -ne 'YES') { throw 'Stopped before commit. Review the staged files, then run the commands again.' }
git commit -m "Prepare Nasuno BPO WordPress theme"
git branch -M main
git remote add origin "https://github.com/vjaysuyman/nasuno-bpo.git"
git push -u origin main
```

The `git status --short` output is the staged-file review. Confirm no private file or unreviewed database dump is listed before typing `YES`. GitHub may ask you to sign in through a browser or use a personal access token for HTTPS authentication.

## Project structure

```text
nasuno-bpo/
├── assets/
│   ├── css/main.css
│   ├── images/
│   ├── js/main.js
│   └── videos/nasuno-background.mp4
├── functions.php
├── front-page.php
├── header.php
├── footer.php
├── page-*.php
├── style.css
└── README.md
```
