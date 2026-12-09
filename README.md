# Pixelcraft Studio: WordPress Business Website

A small business website for a fictional web design studio, **Pixelcraft Studio**. It is built with a **custom WordPress theme**, **Elementor (free)** for page content, a **Projects custom post type**, a contact form, and a focus on SEO, accessibility and performance.

- **Live site:** https://wordpress.tatsiana-kashko.netmatters-scs.co.uk
- **Repository:** https://github.com/feafania/wordpress-business-portfolio

> All content, names, clients, emails and URLs are fictional demo data.

## Contents

1. [Features](#features)
2. [Requirements](#requirements)
3. [Plugins](#plugins)
4. [Repository structure](#repository-structure)
5. [Local setup](#local-setup-macos-xampp)
6. [Importing content](#importing-content)
7. [Building assets](#building-assets)
8. [Projects section](#projects-section)
9. [Testing summary](#testing-summary)
10. [Deployment to cPanel](#deployment-to-cpanel)
11. [Troubleshooting](#troubleshooting)
12. [Assumptions and notes](#assumptions-and-notes)
13. [Credits](#credits)

## Features

| Requirement | Implementation |
|---|---|
| Custom theme | `pixelcraft-theme`: `style.css`, `functions.php`, `index.php`, `header.php`, `footer.php`, `page.php`, `404.php`, `theme.json`, `screenshot.png` |
| Theme supports | `title-tag`, `post-thumbnails`, menus (Primary, Footer), `html5`, `custom-logo`, `automatic-feed-links` (plus `responsive-embeds`, `align-wide`, `elementor`) |
| Assets | Minified `style.min.css` and `main.min.js` in production, source files when `WP_DEBUG` is on; script loaded in the footer with `defer` |
| Elementor (free) | All page content built with free widgets; header and footer rendered by theme templates with `wp_nav_menu`; "Full Width" page template |
| Pages (5) | Home, About, Services, Projects (archive), Contact (plus a noindex legacy page `projects-overview`) |
| Contact form | Forminator (free): Name, Email, Message, optional consent; validation, success message, honeypot and reCAPTCHA v3; recipient set in WP admin |
| Projects CPT | `project` (title, editor, thumbnail, excerpt, custom-fields) and taxonomy `project-type` (Web, App, E-commerce) |
| Project templates | `archive-project.php` (grid and filters), `taxonomy-project-type.php`, `single-project.php`, `template-parts/project-card.php` |
| Custom fields | `project_url`, `repo_url`, `client_name`, plus `project_features` and `project_tech` (native meta box with nonce, capability check and sanitisation) |
| Sample content | 6 projects with featured images, excerpts, terms and fields |
| SEO | Rank Math (free): title and description templates, XML sitemap, breadcrumbs, canonical URLs, Open Graph, Twitter Cards; JSON-LD `CreativeWork` on project pages |
| Accessibility | Skip link, landmarks, keyboard-operable menu with `aria-current`, visible focus states, labelled form with error messages, alt text |
| Performance | Responsive images (`srcset`, `sizes`), lazy loading, minified assets, no Google Fonts requests, system font stack |

## Requirements

- PHP 8.0 or newer (developed on 8.2), MariaDB or MySQL, Apache with `mod_rewrite`
- WordPress (developed on 7.1.x)
- Node.js (LTS), only needed to rebuild the minified assets

## Plugins

Only these three plugins are used. Do not install Yoast SEO alongside Rank Math.

| Plugin | Purpose | Tested version |
|---|---|---|
| [Elementor](https://wordpress.org/plugins/elementor/) (free) | Page builder | 4.4.2 |
| [Forminator](https://wordpress.org/plugins/forminator/) (free) | Contact form | FILL IN |
| [Rank Math SEO](https://wordpress.org/plugins/seo-by-rank-math/) (free) | SEO, sitemap, breadcrumbs, schema | 1.0.283 |

No Elementor Pro features or widgets are used.

## Repository structure

```
wordpress-business-portfolio/
├── README.md
├── .gitignore
├── docs/                          Planning and configuration documentation
│   ├── requirements.md
│   ├── sitemap.md
│   ├── development-plan.md
│   ├── forminator-config.md
│   ├── seo-config.md
│   ├── accessibility-audit.md
│   ├── elementor-exports/         Elementor page templates (JSON)
│   ├── content-export/            WordPress exports of projects and pages (XML)
│   ├── rank-math-export/          Exported Rank Math SEO settings
│   └── forminator-export/         Exported contact form
└── wp-content/themes/pixelcraft-theme/
    ├── style.css                  Theme header and source styles
    ├── theme.json                 Palette, typography, layout
    ├── functions.php
    ├── header.php, footer.php, index.php, page.php, 404.php
    ├── template-full-width.php    "Full Width" page template
    ├── archive-project.php, taxonomy-project-type.php, single-project.php
    ├── template-parts/project-card.php
    ├── inc/post-types.php         CPT and taxonomy
    ├── inc/meta-boxes.php         Custom fields
    ├── assets/css/style.min.css   Built file (committed)
    ├── assets/js/main.js          Source script
    ├── assets/js/main.min.js      Built file (committed)
    ├── package.json, package-lock.json
    └── screenshot.png
```

WordPress core, plugins, uploads and `wp-config.php` are not stored in the repository.

## Local setup (macOS, XAMPP)

1. Start **Apache** and **MySQL** in XAMPP.
2. Download WordPress and place it in `htdocs/wordpress-portfolio`.
3. In phpMyAdmin create a database `wordpress_portfolio` (collation `utf8mb4_unicode_ci`).
4. Clone this repository anywhere on your machine.
5. Link the theme into WordPress:
   ```bash
   ln -s /path/to/wordpress-business-portfolio/wp-content/themes/pixelcraft-theme \
         /Applications/XAMPP/xamppfiles/htdocs/wordpress-portfolio/wp-content/themes/pixelcraft-theme
   ```
   Apache must be able to read the repository folder. macOS can block access to `~/Downloads`, `~/Documents` and `~/Desktop`; if that happens, grant Apache access or move the project.
6. Open `http://localhost/wordpress-portfolio/` and run the WordPress installer (database user `root`, empty password on default XAMPP).
7. **Appearance, Themes:** activate **Pixelcraft Theme**.
8. **Plugins:** install and activate Elementor, Forminator and Rank Math SEO.
9. **Settings, Permalinks:** choose **Post name** and save.
10. Import content (see below), create menus and set the home page.

## Importing content

1. **Projects and pages:** Tools, Import, WordPress, then upload `docs/content-export/projects.xml` and `pages.xml`. Add featured images manually if the export does not contain media.
2. **Elementor pages:** import the templates from `docs/elementor-exports/` through Elementor, Templates, Saved Templates, Import, then insert each template into its page.
3. **Menus:** Appearance, Menus. Primary: Home, About, Services, Projects (custom link to `/projects/`), Contact. Footer: Privacy Policy, Contact. Assign them to the matching locations.
4. **Reading:** Settings, Reading, static page, front page set to Home.
5. **Contact form:** import `docs/forminator-export/` in Forminator, publish it, and add it to the Contact page with the Shortcode widget `[forminator_form id="..."]` (the ID can change after import). Set the notification recipient in the form's Emails tab and add reCAPTCHA v3 keys in Forminator, Settings, CAPTCHA.
6. **Rank Math:** follow `docs/seo-config.md`.

## Building assets

The theme loads `assets/css/style.min.css` and `assets/js/main.min.js` unless `WP_DEBUG` is `true`. After editing `style.css` or `assets/js/main.js`:

```bash
cd wp-content/themes/pixelcraft-theme
npm install
npm run build
```

Both minified files are committed, so the theme works on hosting without Node.js.

## Projects section

- URLs: `/projects/` (archive), `/projects/{slug}/` (single), `/project-type/{slug}/` (type filter).
- Shortcode for Elementor pages: `[pixelcraft_projects count="3" type="web"]` renders project cards (used for "Featured projects" on the home page).
- Custom fields are stored as post meta and sanitised on save.
- JSON-LD `CreativeWork` is printed in the `<head>` of every single project and linked to Rank Math's WebPage node.

## Deployment to cPanel

The site is deployed to a subdomain on the assessment hosting. The method that worked reliably was a manual migration.

1. **Subdomain:** create it in cPanel (it creates the folder automatically).
2. **Database:** in MySQL Databases create a database and a user, and add the user with **all privileges**.
3. **WordPress:** upload and extract WordPress into the subdomain folder, then run the installer with the production database credentials. `wp-config.php` is created on the server and is not in Git.
4. **Files:** upload `wp-content/uploads` and the theme folder as zip files through File Manager and extract them.
5. **Database content:** export the local database from phpMyAdmin (gzipped SQL, with `DROP TABLE` statements) and import it into the production database.
6. **Temporary URLs:** add `WP_HOME` and `WP_SITEURL` to `wp-config.php` so the site does not redirect to `localhost`, log in with the local admin account.
7. **Plugins:** install and activate Elementor, Forminator and Rank Math.
8. **Replace URLs:** replace `http://localhost/wordpress-portfolio` with the production URL using Better Search Replace and Elementor, Tools, Replace URL. Remove the two temporary constants and delete the helper plugin.
9. **Elementor:** CSS Print Method set to **Internal Embedding** and Regenerate CSS & Data.
10. **Finish:** Settings, Permalinks, save. Set `WP_DEBUG` to `false`. Add the production domain to Google reCAPTCHA. Make sure no physical `robots.txt` exists. Send a test form message and check email delivery. Run Lighthouse again.

## Troubleshooting

| Symptom | Cause and fix |
|---|---|
| Elementor layout broken online (no rounded images, buttons missing, grid collapsed) | Elementor CSS files not loading. Check `http` vs `https` and `localhost` in the page source, set CSS Print Method to Internal Embedding, regenerate CSS, set folder permissions to 755 and files to 644, clear any server cache |
| `/robots.txt` or `/sitemap_index.xml` returns 404 locally | Resave permalinks. A physical `robots.txt` is only a local workaround and must not be uploaded |
| Form shows "Invalid CAPTCHA" | The domain is missing in the reCAPTCHA admin or the keys are for another reCAPTCHA version (use v3 keys) |
| Form does not appear on the page | The form is a draft. Publish it in Forminator |
| `canonical` tag missing | "Discourage search engines" is enabled in Settings, Reading |
| Theme missing after migration | Upload the theme zip through File Manager or Appearance, Themes, Add New |
| Theme assets not updating | Run `npm run build` or enable `WP_DEBUG` locally |

## Assumptions and notes

- Business: a fictional small web design studio. Content, people, clients and URLs are demo data.
- Contact Form 7 was not used because its current release requires a newer PHP version than the local environment (8.2). Forminator was chosen instead.
- Rank Math was chosen as the SEO plugin. Yoast SEO is not installed.
- The Projects section is the post type archive (`/projects/`). The older page with the slug `projects-overview` is kept so the site has five pages, and is set to noindex.
- Breadcrumbs use Rank Math, with a theme fallback if the plugin is disabled.
- Open Graph and Twitter Cards come from Rank Math. The theme only adds the project `CreativeWork` JSON-LD.
- Elementor content, forms and plugin settings live in the database, so they are exported to `docs/`.
- Email delivery cannot be tested on local XAMPP (no mail server). Submissions are verified in Forminator, Submissions locally and by email on the hosting.
- reCAPTCHA keys are stored in the WordPress database and are not committed.
- No secrets are stored in the repository (`wp-config.php`, `.env` and database dumps are ignored).

## Credits

- Photos from [Unsplash](https://unsplash.com) and [Pexels](https://pexels.com) (free licences).
- Icons: Elementor icon library (Font Awesome).

## License

Theme code is released under GPL v2 or later, as required for WordPress themes.