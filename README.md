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

Under **Appearance → Rebellion**, set the heading, description, contact button, and header image URL. The original lamp photograph is bundled and used when no background has been saved. An existing `background` setting still takes precedence.

Assign menus to **Navigation Menu** and **Footer Menu**. Add widgets to **Sidebar**, or select **Wide** on a page to hide the sidebar. The original subscription form accepts signups when the Newsletter plugin is active.

To switch between English and Persian, use **Settings → General → Site Language**. Post text and menu labels are edited separately.

## Demo content

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content.xml) or [فارسی](demo/content-fa.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Site Language**, choose **Your latest posts** under **Settings → Reading**, and assign the imported menu to **Navigation Menu**.

## WordPress 7.2 changes

- Restored the original header and sidebar, including the bundled lamp photo. A saved header image URL still takes precedence.
- Moved the header options to the WordPress Settings API without renaming the saved options.
- Used WordPress hooks for document titles, site icons, feed links, styles, and scripts.
- Reworked the mobile menu as a button and moved threaded replies and the comment form to WordPress APIs.
- Updated gallery and featured-image output to use WordPress attachment functions.

[Restoration PR #4](https://github.com/arazgray/rebellion/pull/4)

## Author and license

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [GNU GPL v3.0](LICENSE)

## More themes by Araz Gray

[Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
