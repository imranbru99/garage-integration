# Velvetbarn

Garage Integration at Velvetbarn is how a Cairo garage opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Velvetbarn](docs/screenshots/dashboard.svg)

Garage Integration is the automotive desk Velvetbarn runs in Cairo, Egypt. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EGP. Tax is seeded as VAT at 14%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvetbarn
- Admin at `/admin` with a dashboard that counts every book in EGP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0764`
- Three roles: owner, lead, and floor
- Sample rows that name Velvetbarn and are not the rows of another app
- Chat on the public site
- Egypt profile: EGP, VAT 14%, timezone Africa/Cairo, locale ar_EG, address 864 Talaat Harb
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvetbarn uses Garage Integration to keep the day's work in Cairo: the main record, the people who pay, the money in EGP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0764`

This copy is seeded for Egypt (EGP, VAT 14%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvetbarn only.

## Books

### Garage Integration

Table `b0764_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Garage Integration record 1 · Omar Hassan Velvetbarn · Velvetbarn · 156.00
- Garage Integration record 2 · Layla Aziz Velvetbarn · Velvetbarn · 180.00
- Garage Integration record 3 · Hassan Hassan Velvetbarn · Velvetbarn · 204.00
- Garage Integration record 4 · Yara Aziz Velvetbarn · Velvetbarn · 228.00

### Accounts · Garage Integration

Table `b0764_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Garage Integration party 1 · Karim Hassan Velvetbarn · Velvetbarn · 167.00
- Garage Integration party 2 · Hiba Aziz Velvetbarn · Velvetbarn · 191.00
- Garage Integration party 3 · Samir Hassan Velvetbarn · Velvetbarn · 215.00
- Garage Integration party 4 · Dina Aziz Velvetbarn · Velvetbarn · 239.00

### Money · Velvetbarn

Table `b0764_cash`.

- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Garage Integration cash 1 · Rashid Hassan Velvetbarn · Velvetbarn · 178.00
- Garage Integration cash 2 · Salma Aziz Velvetbarn · Velvetbarn · 202.00
- Garage Integration cash 3 · Farid Hassan Velvetbarn · Velvetbarn · 226.00
- Garage Integration cash 4 · Amira Aziz Velvetbarn · Velvetbarn · 250.00

### Crew · Cairo

Table `b0764_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Garage Integration crew 1 · Omar Hassan Velvetbarn · Velvetbarn · 189.00
- Garage Integration crew 2 · Layla Aziz Velvetbarn · Velvetbarn · 213.00
- Garage Integration crew 3 · Hassan Hassan Velvetbarn · Velvetbarn · 237.00
- Garage Integration crew 4 · Yara Aziz Velvetbarn · Velvetbarn · 261.00

### Suppliers · Garage Integration

Table `b0764_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Garage Integration supply 1 · Karim Hassan Velvetbarn · Velvetbarn · 200.00
- Garage Integration supply 2 · Hiba Aziz Velvetbarn · Velvetbarn · 224.00
- Garage Integration supply 3 · Samir Hassan Velvetbarn · Velvetbarn · 248.00
- Garage Integration supply 4 · Dina Aziz Velvetbarn · Velvetbarn · 272.00

### Diary · Velvetbarn

Table `b0764_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Garage Integration diary 1 · Rashid Hassan Velvetbarn · Velvetbarn · 211.00
- Garage Integration diary 2 · Salma Aziz Velvetbarn · Velvetbarn · 235.00
- Garage Integration diary 3 · Farid Hassan Velvetbarn · Velvetbarn · 259.00
- Garage Integration diary 4 · Amira Aziz Velvetbarn · Velvetbarn · 283.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvetbarn Owner | admin@example.com | password | Every book, settings, and users |
| Omar Hassan Velvetbarn | manager@garage-integration.test | password | Money, crew, and suppliers |
| Layla Aziz Velvetbarn | staff@garage-integration.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Garage Integration**. The first sample already there is “Garage Integration record 1 · Omar Hassan Velvetbarn · Velvetbarn”.
3. The lead checks **Money · Velvetbarn** and marks what was paid.
4. Crew changes go on **Crew · Cairo**. Supplier changes go on **Suppliers · Garage Integration**.
5. The day closes with a line on **Diary · Velvetbarn**.
6. Settings is where the owner changes the logo, the Egypt tax, or the EGP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvetbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvetbarn uses it for the desk assistant: draft a reply, summarize **Diary · Velvetbarn**, or turn a automotive note into a customer message in the language of Egypt.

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

Velvetbarn uses it when a EGP document has to print in the script Cairo actually uses. An invoice prefix `VELV-0764`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Garage Integration stay readable in the local script. A post, a knowledge article, or a record title from **Garage Integration** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvetbarn in Cairo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in EGP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Egypt and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

