# Primegate

Professional Analytics is the operating desk Primegate uses in Rome for professional services work: customers, stock, money, and the people on the office.

![Dashboard of Primegate](docs/screenshots/dashboard.svg)

Professional Analytics is the professional services desk Primegate runs in Rome, Italy. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 22%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Primegate
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PRIM-0617`
- Three roles: owner, lead, and floor
- Sample rows that name Primegate and are not the rows of another app
- Chat on the public site
- Italy profile: EUR, IVA 22%, timezone Europe/Rome, locale it_IT, address 717 Via del Corso
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Primegate uses Professional Analytics to keep the day's work in Rome: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PRIM-0617`

This copy is seeded for Italy (EUR, IVA 22%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Primegate only.

## Books

### Professional Analytics

Table `b0617_record`.

- **Matter** (`matter_code`, string)
- **Client** (`client_name`, string)
- **Window start** (`window_start`, datetime)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Professional Analytics record 1 · Elena Vogel Primegate · Primegate · 2163.00
- Professional Analytics record 2 · Jonas Novak Primegate · Primegate · 2187.00
- Professional Analytics record 3 · Ines Vogel Primegate · Primegate · 2211.00
- Professional Analytics record 4 · Hugo Novak Primegate · Primegate · 2235.00

### Accounts · Professional Analytics

Table `b0617_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Priority** (`priority_band`, select)
- **Balance** (`balance_due`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Professional Analytics party 1 · Greta Vogel Primegate · Primegate · 2174.00
- Professional Analytics party 2 · Luca Novak Primegate · Primegate · 2198.00
- Professional Analytics party 3 · Freya Vogel Primegate · Primegate · 2222.00
- Professional Analytics party 4 · Mateo Novak Primegate · Primegate · 2246.00

### Money · Primegate

Table `b0617_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Professional Analytics cash 1 · Clara Vogel Primegate · Primegate · 2185.00
- Professional Analytics cash 2 · Soren Novak Primegate · Primegate · 2209.00
- Professional Analytics cash 3 · Petra Vogel Primegate · Primegate · 2233.00
- Professional Analytics cash 4 · Nolan Novak Primegate · Primegate · 2257.00

### Crew · Rome

Table `b0617_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Professional Analytics crew 1 · Elena Vogel Primegate · Primegate · 2196.00
- Professional Analytics crew 2 · Jonas Novak Primegate · Primegate · 2220.00
- Professional Analytics crew 3 · Ines Vogel Primegate · Primegate · 2244.00
- Professional Analytics crew 4 · Hugo Novak Primegate · Primegate · 2268.00

### Suppliers · Professional Analytics

Table `b0617_supply`.

- **Supplier** (`supplier_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Professional Analytics supply 1 · Greta Vogel Primegate · Primegate · 2207.00
- Professional Analytics supply 2 · Luca Novak Primegate · Primegate · 2231.00
- Professional Analytics supply 3 · Freya Vogel Primegate · Primegate · 2255.00
- Professional Analytics supply 4 · Mateo Novak Primegate · Primegate · 2279.00

### Diary · Primegate

Table `b0617_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Professional Analytics diary 1 · Clara Vogel Primegate · Primegate · 2218.00
- Professional Analytics diary 2 · Soren Novak Primegate · Primegate · 2242.00
- Professional Analytics diary 3 · Petra Vogel Primegate · Primegate · 2266.00
- Professional Analytics diary 4 · Nolan Novak Primegate · Primegate · 2290.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Primegate Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Primegate | manager@professional-analytics.test | password | Money, crew, and suppliers |
| Jonas Novak Primegate | staff@professional-analytics.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Analytics**. The first sample already there is “Professional Analytics record 1 · Elena Vogel Primegate · Primegate”.
3. The lead checks **Money · Primegate** and marks what was paid.
4. Crew changes go on **Crew · Rome**. Supplier changes go on **Suppliers · Professional Analytics**.
5. The day closes with a line on **Diary · Primegate**.
6. Settings is where the owner changes the logo, the Italy tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Primegate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Primegate uses it for the desk assistant: draft a reply, summarize **Diary · Primegate**, or turn a professional services note into a customer message in the language of Italy.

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

Primegate uses it when a EUR document has to print in the script Rome actually uses. An invoice prefix `PRIM-0617`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Analytics stay readable in the local script. A post, a knowledge article, or a record title from **Professional Analytics** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Primegate in Rome
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Italy and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

