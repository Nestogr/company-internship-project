# Company internship project

The corporate website I worked on during my internship in 2021, rebuilt from scratch on a current stack.

The brand (Laravue Studio) is fictional, the team, clients, projects and products are lorem ipsum, and every image is a placeholder. The interface is available in Spanish and English; the texts are in `lang/es.json` and `lang/en.json`.

## Stack

- PHP 8.3 and Laravel 13
- Inertia 3, Vue 3 and TypeScript
- Tailwind CSS 4, Wayfinder and Vite+

No authentication and no database: the site's content lives in `config/`.

## Getting started

Requirements: PHP 8.3, Composer and Node.js 22 or later.

```bash
composer setup
composer run dev
```

The site is served at <http://localhost:8000>.

Attachments can be up to 5 MB, so set `upload_max_filesize` to at least `5M` in `php.ini` (PHP's default is `2M`).

## Pages

| URL                             | Content                        |
| ------------------------------- | ------------------------------ |
| `/`                             | Home                           |
| `/about`                        | Team                           |
| `/careers`                      | Vacancies and application form |
| `/services`, `/services/{slug}` | Services                       |
| `/projects`, `/projects/{slug}` | Portfolio                      |
| `/grants`                       | Digitalisation grants          |
| `/contact`, `/contact/project`  | Contact form                   |

Job applications are emailed to `MAIL_CAREERS_ADDRESS` and contact messages to `SITE_CONTACT_EMAIL`. With the default `MAIL_MAILER=log` they are written to `storage/logs` instead of being sent, and attachments are never stored in `public/`.

## Checks

```bash
composer ci:check
```

Runs formatting, linting, type checks, static analysis and the tests.
