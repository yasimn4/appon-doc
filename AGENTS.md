# appon-doc — End-user Persian guidebook

PHP static docs site. Audience: **non-programmers** using the AppOn admin panel. Keep language simple. Do not use real AppIds (use `123` in examples). This site is **separate from** the admin panel.

## Layout

```
appon-doc/
├── index.php                 # router only
├── includes/
│   ├── config.php            # page registry + nav tree (add new pages here)
│   ├── header.php
│   ├── nav.php
│   └── footer.php
├── assets/css/style.css
├── assets/js/nav.js
└── pages/                    # one folder per topic
    ├── start/
    ├── tiles/
    ├── forms/                # FormMaker guide + keywords + API/condition notes
    ├── lms/
    ├── store/                # فروشگاه کالایی
    ├── commerce/             # پرداخت، طرح طلایی/نقره‌ای، گزارش مالی اشتراک
    ├── ticketing/
    ├── users/
    ├── settings/
    └── automations/
```

## How to add a page

1. Create `pages/{section}/new-file.php` (HTML/PHP body only; no header/footer).
2. Register a slug in `includes/config.php` → `$DOC_PAGES`.
3. Put that slug in `$DOC_NAV` under the same section.

Work on forms only by editing `pages/forms/` plus the matching lines in `config.php`.

## Do NOT

- Put page content in the repo root.
- Expand submenus with CSS `:hover` only — nav is click/tap (`assets/js/nav.js`).
- Document a single tenant/app. No real AppIds.
