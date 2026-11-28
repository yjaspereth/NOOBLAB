# NOOBLAB WordPress Theme (`nooblab-theme`)

Custom lightweight WordPress theme for **NOOBLAB — Creative Technology Lab**.

## Installation (LocalWP / cPanel / WordPress)
1. Copy the `nooblab-theme/` folder into your WordPress `wp-content/themes/` directory (or zip `nooblab-theme/` and upload via **Appearance → Themes → Add New → Upload Theme**).
2. Copy your images (`hero-visual.png`, `myself.png`, `our work hero desien.png`, `Discover.png`, `plan desien.png`, `build.png`, `test.png`, `Launch grow.png`, etc.) into `nooblab-theme/assets/images/` (or the site root).
3. Activate **NOOBLAB** under **Appearance → Themes**.
4. In **Settings → Reading**, set **Your homepage displays** to a static page (e.g., `Home` using `front-page.php`).

## Included Dynamic WordPress Features
- **Projects CPT (`nooblab_project`)**: Manage portfolio projects from **WP Admin → Projects**.
- **Insights Blog (`index.php` / `single.php`)**: Built-in SEO blog posts from **WP Admin → Posts**.
- **Project Inquiries (`nooblab_inquiry`)**: `Start a Project` & `Get Started` modal saves leads directly into **WP Admin → Project Inquiries** and sends email notifications via `wp_mail`.
