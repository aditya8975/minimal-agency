# Minimal Agency

A production-ready WordPress theme for agencies, studios, and freelance portfolios — built entirely from scratch with **vanilla HTML5, CSS3, ES6 JavaScript, and PHP 8+**. No page builders (Elementor/Divi), no starter themes, no Bootstrap/Tailwind. Every line is hand-written against WordPress Core APIs and the WordPress Coding Standards.

---
![Project Home](theme.png)
---
---
![Project Home](theme2.png)
---
---
![Project Home](theme3.png)
---
---
![Project Home](theme4.png)
---
---
![Project Home](theme5.png)
---


## Features

- Mobile-first, fully responsive layout
- Homepage sections: Hero, Services, About, Portfolio, Team, Testimonials, Latest Posts, CTA, Contact
- Custom Post Types: **Portfolio**, **Team Members**, **Testimonials** (+ a `project_category` taxonomy)
- Native custom meta boxes (Client Name, Project URL, Completion Date, Position, Company) — **no ACF dependency**
- Full Theme Customizer: hero copy, colors/typography, footer text, social links, with live `postMessage` preview
- Native contact form (nonce + honeypot protected, emails via `wp_mail()`) — no Contact Form 7 dependency
- Complete WordPress Template Hierarchy: `front-page`, `home`, `page`, `single`, `single-portfolio`, `archive`, `archive-portfolio`, `category`, `tag`, `author`, `search`, `404`
- Accessible navigation: skip link, ARIA-labeled mobile menu, keyboard support, `:focus-visible` states
- SEO-ready: semantic HTML5, `title-tag` support, JSON-LD breadcrumb schema, sensible heading hierarchy
- Performance-conscious: lazy-loaded images below the fold, `filemtime()`-based cache busting, minimal JS with no framework overhead
- Security hardening: escaped output everywhere, nonces + capability checks on every form, disabled file editor, generic login errors, XML-RPC pingback disabled

## Requirements

- WordPress 6.0+
- PHP 8.0+
- A local environment (XAMPP, Local, etc.) for development

## Installation

1. Copy (or `git clone`) this repository into `wp-content/themes/minimal-agency`.
2. In wp-admin, go to **Appearance → Themes** and activate **Minimal Agency**.
3. Go to **Appearance → Menus** and assign menus to the **Primary Menu** and **Footer Menu** locations.
4. Go to **Appearance → Customize → Agency Theme Options** to set your hero copy, brand colors, and footer/social links.
5. Add content under the new **Portfolio**, **Team Members**, and **Testimonials** menu items in wp-admin.
6. Under **Settings → Reading**, set a static page or leave "Your latest posts" — `front-page.php` handles the homepage automatically when a static front page is configured, or `home.php` otherwise.

## Folder Structure

```
minimal-agency/
├── style.css                  # Theme header + all CSS (design tokens, layout, components)
├── functions.php              # Thin bootstrap — requires everything in /inc/
├── header.php / footer.php    # Global header/footer, opens & closes <main>
├── index.php                  # Required fallback template (blog loop)
├── front-page.php             # Homepage — assembles template-parts/ sections
├── home.php                   # Blog index (when front page ≠ posts page)
├── page.php / single.php      # Default page / post templates
├── single-portfolio.php       # Portfolio CPT single template
├── archive.php / archive-portfolio.php
├── category.php / tag.php / author.php / search.php / 404.php
├── searchform.php / comments.php / sidebar.php
├── inc/
│   ├── setup.php               # add_theme_support, nav menus, image sizes, sidebars
│   ├── enqueue.php              # wp_enqueue_style/script, cache busting
│   ├── customizer.php           # Theme Customizer panels/sections/controls
│   ├── widgets.php               # Custom WP_Widget (Recent Portfolio)
│   ├── custom-post-types.php    # Portfolio / Team / Testimonial CPTs + taxonomy
│   ├── meta-boxes.php           # Native custom fields for the CPTs
│   ├── template-tags.php        # Breadcrumbs, pagination, reading time, social links
│   ├── security.php             # Hardening (see file for full list)
│   ├── helpers.php              # Small generic utilities
│   └── contact-handler.php      # admin-post.php contact form processor
├── template-parts/              # Reusable, single-responsibility partials
│   ├── hero.php, services.php, about.php, portfolio.php, team.php,
│   │   testimonials.php, latest-posts.php, cta.php, contact.php
│   └── content.php, content-none.php, related-posts.php
└── assets/
    ├── css/                      # (reserved for future split stylesheets)
    ├── js/main.js                # Mobile menu, smooth scroll, active-link highlight
    ├── js/customizer-preview.js  # Live Customizer preview bindings
    ├── images/, fonts/
```

## Architecture Notes

- **`functions.php` stays thin.** It only defines constants and `require_once`s modules from `/inc/`. Each file in `/inc/` has one job (Single Responsibility Principle).
- **Services are hardcoded, Portfolio/Team/Testimonials are CPTs.** This is a deliberate content-modeling decision: services rarely change and don't need dates/archives/taxonomies, so a CPT would be over-engineering. Portfolio items grow over time and benefit from an archive + taxonomy, so they get one.
- **No ACF, no Contact Form 7.** Custom fields use native `add_meta_box()`, and the contact form posts to `admin-post.php` — both fully functional with zero plugin dependencies, which matters for a theme meant to be evaluated standalone.
- **Escape at output, sanitize at input.** Every dynamic value is escaped with `esc_html()`/`esc_attr()`/`esc_url()`/`wp_kses_post()` at the point it's printed; every form submission is sanitized and nonce-verified before being saved.

## License

GPL v2 or later — see `LICENSE`.

## Contributing

Issues and pull requests are welcome. Please follow the WordPress PHP Coding Standards (`phpcs` with `WordPress-Extra` ruleset) for any PHP contributions.
