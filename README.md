# Orchardpoint

Open Orchardpoint when the desk in Stockholm needs Business Integration handled beside payroll, vendors, and the week's cash.

![Dashboard of Orchardpoint](docs/screenshots/dashboard.svg)

Business Integration is the local business desk Orchardpoint runs in Stockholm, Sweden. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SEK. Tax is seeded as Moms at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Orchardpoint
- Admin at `/admin` with a dashboard that counts every book in SEK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ORCH-0941`
- Three roles: owner, lead, and floor
- Sample rows that name Orchardpoint and are not the rows of another app
- Chat on the public site
- Sweden profile: SEK, Moms 25%, timezone Europe/Stockholm, locale sv_SE, address 1041 Drottninggatan
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Orchardpoint uses Business Integration to keep the day's work in Stockholm: the main record, the people who pay, the money in SEK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Moms, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ORCH-0941`

This copy is seeded for Sweden (SEK, Moms 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Orchardpoint only.

## Books

### Business Integration

Table `b0941_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Finished** (`finished`, bool)
- **Reference** (`reference_code`, string)
- **Owner** (`owner_name`, string)

Sample rows already loaded:

- Business Integration record 1 · Elena Berg Orchardpoint · Orchardpoint · 3519.00
- Business Integration record 2 · Jonas Rossi Orchardpoint · Orchardpoint · 3543.00
- Business Integration record 3 · Ines Berg Orchardpoint · Orchardpoint · 3567.00
- Business Integration record 4 · Hugo Rossi Orchardpoint · Orchardpoint · 3591.00

### Accounts · Business Integration

Table `b0941_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Owner** (`owner_name`, string)
- **Handler** (`handler_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Business Integration party 1 · Greta Berg Orchardpoint · Orchardpoint · 3530.00
- Business Integration party 2 · Luca Rossi Orchardpoint · Orchardpoint · 3554.00
- Business Integration party 3 · Freya Berg Orchardpoint · Orchardpoint · 3578.00
- Business Integration party 4 · Mateo Rossi Orchardpoint · Orchardpoint · 3602.00

### Money · Orchardpoint

Table `b0941_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Business Integration cash 1 · Clara Berg Orchardpoint · Orchardpoint · 3541.00
- Business Integration cash 2 · Soren Rossi Orchardpoint · Orchardpoint · 3565.00
- Business Integration cash 3 · Petra Berg Orchardpoint · Orchardpoint · 3589.00
- Business Integration cash 4 · Nolan Rossi Orchardpoint · Orchardpoint · 3613.00

### Crew · Stockholm

Table `b0941_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Business Integration crew 1 · Elena Berg Orchardpoint · Orchardpoint · 3552.00
- Business Integration crew 2 · Jonas Rossi Orchardpoint · Orchardpoint · 3576.00
- Business Integration crew 3 · Ines Berg Orchardpoint · Orchardpoint · 3600.00
- Business Integration crew 4 · Hugo Rossi Orchardpoint · Orchardpoint · 3624.00

### Suppliers · Business Integration

Table `b0941_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Business Integration supply 1 · Greta Berg Orchardpoint · Orchardpoint · 3563.00
- Business Integration supply 2 · Luca Rossi Orchardpoint · Orchardpoint · 3587.00
- Business Integration supply 3 · Freya Berg Orchardpoint · Orchardpoint · 3611.00
- Business Integration supply 4 · Mateo Rossi Orchardpoint · Orchardpoint · 3635.00

### Diary · Orchardpoint

Table `b0941_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Business Integration diary 1 · Clara Berg Orchardpoint · Orchardpoint · 3574.00
- Business Integration diary 2 · Soren Rossi Orchardpoint · Orchardpoint · 3598.00
- Business Integration diary 3 · Petra Berg Orchardpoint · Orchardpoint · 3622.00
- Business Integration diary 4 · Nolan Rossi Orchardpoint · Orchardpoint · 3646.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Orchardpoint Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Orchardpoint | manager@business-integration.test | password | Money, crew, and suppliers |
| Jonas Rossi Orchardpoint | staff@business-integration.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Integration**. The first sample already there is “Business Integration record 1 · Elena Berg Orchardpoint · Orchardpoint”.
3. The lead checks **Money · Orchardpoint** and marks what was paid.
4. Crew changes go on **Crew · Stockholm**. Supplier changes go on **Suppliers · Business Integration**.
5. The day closes with a line on **Diary · Orchardpoint**.
6. Settings is where the owner changes the logo, the Sweden tax, or the SEK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Orchardpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Orchardpoint uses it for the desk assistant: draft a reply, summarize **Diary · Orchardpoint**, or turn a local business note into a customer message in the language of Sweden.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Orchardpoint uses it when a SEK document has to print in the script Stockholm actually uses. An invoice prefix `ORCH-0941`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Integration stay readable in the local script. A post, a knowledge article, or a record title from **Business Integration** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Orchardpoint in Stockholm
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in SEK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sweden and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

