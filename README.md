# Rebellion

Rebellion is a personal journal with a wide photo header, red accents, and a widget sidebar.

## Screenshots

### English (LTR)

![Rebellion in English on WordPress 7.2](docs/restored.png)

### فارسی (RTL)

![Rebellion in Persian on WordPress 7.2](docs/restored-fa.png)

[Original screenshot](docs/original-screenshot.jpg)

## Setup

Upload the Rebellion ZIP in **Appearance → Themes → Add New → Upload Theme**. If you’re upgrading, keep the theme directory named `rebellion` so WordPress retains its settings and menu assignments.

This build was tested with WordPress 7.2 and PHP 8.5.

Under **Appearance → Theme Settings**, set the heading, description, contact button, and header image URL. The original lamp photograph is bundled and used when no background has been saved. An existing `background` setting still takes precedence.

Assign menus to **Navigation Menu** and **Footer Menu**. Add widgets to **Sidebar**, or select **Wide** on a page to hide the sidebar. The original subscription form accepts signups when the Newsletter plugin is active.

**Appearance → Theme Settings → Theme Language** offers English, فارسی, Türkçe, Azerbaijani, and <bdi lang="azb" dir="rtl">آذربایجان تۆرکجه‌سی</bdi>. The setting controls public-facing labels and layout direction, not the dashboard, posts, or custom menu labels. Choose **Use WordPress Site Language** to follow WordPress instead.

## Demo content

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content.xml) or [فارسی](demo/content-fa.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Theme Language**, choose **Your latest posts** under **Settings → Reading**, and assign the imported menu to **Navigation Menu**.

## WordPress 7.2 changes

### Compatibility and original design

- Restored the original header and sidebar, including the bundled lamp photo. A saved header image URL still takes precedence.
- Moved the header options to the WordPress Settings API without renaming the saved options.
- Let WordPress supply document titles, the configured Site Icon, and feed links. The theme derives descriptions from site or post data and defers to supported SEO plugins.
- Enqueued bundled styles and scripts through WordPress. Updated the gallery, featured images, comment form, and threaded replies to use core APIs.
- Retained the Navigation Menu and Footer Menu assignments, sidebar widgets, and Wide page template.

### English and Persian

- Persian keeps the same column widths as English, with articles on the right and the newsletter and widgets on the left.
- Home starts at the right edge of the Persian navbar; the other links follow it leftward in keyboard order. On mobile the menu button follows the same direction and Escape closes the menu.
- Fixed the tablet breakpoint where the navbar could extend outside the viewport.
- Kept Persian words joined by leaving their initials inline. Latin drop caps are still available. The newsletter field comes before its submit button in both languages.
- The Persian catalog and both English and Persian demo files are included.

### Screenshots and packaging

- Verified both languages on WordPress 7.2 and PHP 8.5. The README and theme picker use new browser captures; the original screenshot and unmodified `lamp.jpg` are still bundled.
- `style.css` records the theme version, requirements, and Araz Gray’s author details. The installable ZIP keeps the `rebellion/` directory.

[Restoration #4](https://github.com/arazgray/rebellion/pull/4) · [Bilingual demos #5](https://github.com/arazgray/rebellion/pull/5)

## Author and license

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [GNU GPL v3.0](LICENSE)

## More themes by Araz Gray

[Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
