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
    ├── tiles/                # overview + ref_ parameters (pages/tiles/ref-parameters.php)                # overview + ref_ parameters (pages/tiles/ref-parameters.php)
    ├── forms/                # start, settings, fields, rules, wizard/repeater, specialty, publish, events+webhook I/O, examples, API, keywords
    ├── lms/
    ├── challenges/
    ├── store/                # راهنما، موجودی، سبد، ارسال، فروشندگان، مرجوعی، نظر، اعلان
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
FormMaker user guide pages: start (`create-form`), settings, fields, rules, structure (wizard/repeater/draft), specialty 51–54, publish, **events** (Catch Webhook envelope `appon.form` schemaVersion 1 — fire-and-forget; no response back to the form; `form` piece list/get-record I/O), examples, API (programmers — `pages/forms/api.php`: `withdata` = display vs raw ids; `condition` always filters stored option ids; prefer `EXISTS` on `Tbl_FormFieldValues`, never bare `T2` with `withdata=true`), keywords (tile URL placeholders, not FormMaker fields).

## Do NOT

- Put page content in the repo root.
- Expand submenus with CSS `:hover` only — nav is click/tap (`assets/js/nav.js`).
- Document a single tenant/app. No real AppIds.
