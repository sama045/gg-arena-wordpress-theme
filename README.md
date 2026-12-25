# GG ARENA — WordPress Classic Theme

A self-initiated portfolio project showcasing custom WordPress theme development for a gaming and esports editorial website.

GG ARENA is built as a custom WordPress Classic Theme using PHP, SCSS, and Vanilla JavaScript. The project focuses on custom theme architecture, reusable template components, and structured content management without relying on page builders.

[Live Demo](https://gg-arena.gamer.free/)

## Overview

GG ARENA is a gaming and esports editorial website concept designed to present gaming news, articles, and game information through a modern and responsive interface.

The project demonstrates practical WordPress theme development skills, including custom PHP templates, content organization, and front-end implementation.

## Tech Stack

- **CMS:** WordPress
- **Theme:** WordPress Classic Theme
- **Backend:** PHP 8+
- **Frontend:** HTML5, SCSS, Vanilla JavaScript
- **Custom Fields:** Advanced Custom Fields (ACF)
- **Styling:** Custom SCSS with compiled CSS
- **Development:** Git & GitHub

## Key Features

- Custom WordPress Classic Theme built with PHP.
- Custom page templates and template parts.
- Reusable theme components.
- SCSS-based stylesheet organization.
- Responsive front-end layout.
- Custom content structure for gaming-related content.
- ACF integration for structured content fields.
- No page builder used.

## Project Structure

```text
gg-arena-wordpress-theme/
│
├── assets/
│   ├── css/
│   │   └── main.css
│   ├── scss/
│   ├── js/
│   └── images/
│
├── acf-json/
│
├── inc/
│
├── template-parts/
│
├── 404.php
├── archive.php
├── category.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── home.php
├── index.php
├── page.php
├── search.php
├── searchform.php
├── single.php
├── style.css
├── screenshot.png
└── README.md
```

## Installation

1. Download or clone this repository.

   ```bash
   git clone https://github.com/sama045/gg-arena-wordpress-theme.git
   ```

2. Copy the theme folder into your WordPress installation:

   ```text
   wp-content/themes/
   ```

3. Activate **GG ARENA** from the WordPress Admin Dashboard under:

   `Appearance > Themes`

4. Install and activate Advanced Custom Fields (ACF) if the theme uses ACF fields.

5. Configure the required theme settings and content through the WordPress Dashboard.

## Development

The project uses SCSS as its primary stylesheet source.

- SCSS source files are located in `assets/scss/`.
- Compiled CSS is included in `assets/css/main.css`.
- Vanilla JavaScript is used for front-end interactions.

If you make changes to the SCSS source files, compile them into CSS before deploying the theme.

## Design Direction

- Dark gaming and esports visual style.
- Modern editorial layout.
- Bold typography and visual hierarchy.
- Responsive design for desktop, tablet, and mobile.
- Gaming-inspired colors and interface elements.

## Project Goals

This project was created to demonstrate practical skills in:

- WordPress Classic Theme Development.
- PHP template customization.
- WordPress theme structure and hierarchy.
- ACF and structured content management.
- SCSS architecture and front-end styling.
- Responsive web development.
- Git version control.

## Notes

- This repository contains the custom WordPress theme only.
- WordPress Core and third-party plugins are not included.
- ACF must be installed separately if required by the theme.
- The project is intended for portfolio and demonstration purposes.

## Author

Saitip.S : [GitHub](https://github.com/sama045)

Developed as a personal portfolio project to showcase WordPress Theme Development and front-end development skills.