# Rebellion

A WordPress theme for a personal site or journal. A full-width photo introduces the site, followed by a dark menu, a white reading column, and a widget sidebar.

![Rebellion home page with a lantern at dusk, red article accents, and the RSS sidebar](docs/home.png)

[Mobile home page](docs/mobile.png) · [Mobile article and comments](docs/post-mobile.png)

## Install and set up

Rebellion is a classic theme. It was tested with WordPress 7.2 and PHP 8.5; its minimum PHP version is 8.2.

1. Download the repository ZIP and upload it under **Appearance → Themes → Add New → Upload Theme**. Activate **Rebellion**.
2. Set your name, tagline, logo, and site icon in WordPress. Choose a hero image under **Appearance → Customize → Header Image**.
3. Assign a menu to **Primary navigation**, and add widgets to **Sidebar**. A published page with the slug `contact` adds the home-page contact button. Select the **Wide** template on a page to hide the sidebar.

Posts support featured images, captions, categories, tags, comments, and ordinary block-editor content. If an SEO plugin manages description tags, it can take over from the theme. Other integrations can disable the theme’s description with the `rebellion_meta_description` filter.

## Try the demo

On a test site, import [`demo/content.xml`](demo/content.xml) via **Tools → Import → WordPress**. Set the homepage to **Your latest posts**, assign the sample pages to a menu, and upload [`demo/lantern.webp`](demo/lantern.webp) as the header image. The demo adds content only; it does not change site settings.

## Upgrading from 1.x

Back up the site and keep the existing `rebellion` directory name. WordPress uses that name to keep theme settings and menu assignments with the theme.

Copy any old theme-specific heading and introduction into the site title and tagline before upgrading. The `top` and `bottom` menu locations, `sidebar` widget area, `Location` post field, Wide template, and `[lastupdate]` shortcode still work. Galleries use WordPress’s native rendering. For an email signup form, add your newsletter plugin’s block or widget to the sidebar.

## Author and license

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com)

[GNU GPL v3.0](LICENSE)

## Languages

Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. WordPress switches the labels and the reading direction together. The theme’s translation template and Persian catalog are in [`languages/`](languages/). Post content, menus, and the site name are entered separately in WordPress.

## More themes by Araz Gray

[Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
