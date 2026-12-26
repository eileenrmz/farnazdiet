<div align="center">

# Farnaz Diet

A custom WordPress theme for a nutrition clinic

**Website:** [farnazdiet.ir](https://farnazdiet.ir)

![WordPress](https://img.shields.io/badge/WordPress-5.8+-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?logo=php&logoColor=white)
![RTL](https://img.shields.io/badge/RTL-Persian-2EA44F)
![License](https://img.shields.io/badge/License-GPLv2+-blue)

</div>

---

## Overview

Farnaz Diet is the production theme behind the website of a nutrition clinic. It is built without a page builder, with a focus on performance, maintainability and simple content management for the clinic.

## Features

- **Performance:** minified CSS and JavaScript loaded per page, a preloaded self-hosted font, WebP imagery and removal of unused WordPress assets.
- **Automated setup:** activating the theme creates the core pages, recipe pages, primary menu, static homepage and permalink structure.
- **Success stories:** a custom post type that lets the clinic publish client results from the WordPress dashboard.
- **Recipes:** a healthy cooking section with a dedicated page for each dish.
- **SEO:** custom titles and meta descriptions that defer to Yoast, Rank Math or All in One SEO when one is active.
- **Localization:** Persian content with a right-to-left layout.

## Architecture

```
farnazdiet/
├── assets/           # CSS, JS, fonts, images
├── inc/              # Champions, recipes and SEO data
├── template-parts/   # Reusable page sections
├── django/           # HTML pages ported from the Django version
├── functions.php     # Theme core
└── style.css         # Theme metadata
```

## Installation

1. Copy the `farnazdiet` folder into `wp-content/themes/`.
2. Go to **Appearance → Themes** and activate **Farnaz Diet**.
3. The required pages and menu are created automatically.

> The database, `uploads/` and `wp-config.php` are intentionally not part of this repository.

## Developer

Maintained by [@eileenrmz](https://github.com/eileenrmz).

## Credits and license

Based on [Doclab](https://github.com/codewithsadee/doclab) by codewithsadee.
The WordPress theme is licensed under GNU GPL v2 or later.
