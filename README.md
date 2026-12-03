# Amberline

Amberline's Transport Budget is the transport record: a customer, a job, a price, and the person who did the work.

![Dashboard of Amberline](docs/screenshots/dashboard.svg)

Transport Budget is the transport desk Amberline runs in Karachi, Pakistan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PKR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Amberline
- Admin at `/admin` with a dashboard that counts every book in PKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `AMBE-0463`
- Three roles: owner, lead, and floor
- Sample rows that name Amberline and are not the rows of another app
- Chat on the public site
- Pakistan profile: PKR, GST 18%, timezone Asia/Karachi, locale en_PK, address 563 Shahrah-e-Faisal
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Amberline uses Transport Budget to keep the day's work in Karachi: the main record, the people who pay, the money in PKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `AMBE-0463`

This copy is seeded for Pakistan (PKR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Amberline only.

## Books

### Transport Budget

Table `b0463_record`.

- **Budget name** (`budget_name`, string)
- **Period** (`period_label`, string)
- **Actual** (`actual_amt`, decimal)
- **Trip cost** (`trip_cost`, decimal)
- **Amount** (`money_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Transport Budget record 1 · Amina Chowdhury Amberline · Amberline · 4037.00
- Transport Budget record 2 · Yusuf Ahmed Amberline · Amberline · 4061.00
- Transport Budget record 3 · Noor Chowdhury Amberline · Amberline · 4085.00
- Transport Budget record 4 · Farid Ahmed Amberline · Amberline · 4109.00

### Accounts · Transport Budget

Table `b0463_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Transport Budget party 1 · Hana Chowdhury Amberline · Amberline · 4048.00
- Transport Budget party 2 · Imran Ahmed Amberline · Amberline · 4072.00
- Transport Budget party 3 · Sadia Chowdhury Amberline · Amberline · 4096.00
- Transport Budget party 4 · Rahim Ahmed Amberline · Amberline · 4120.00

### Money · Amberline

Table `b0463_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Transport Budget cash 1 · Lamia Chowdhury Amberline · Amberline · 4059.00
- Transport Budget cash 2 · Kabir Ahmed Amberline · Amberline · 4083.00
- Transport Budget cash 3 · Nusrat Chowdhury Amberline · Amberline · 4107.00
- Transport Budget cash 4 · Tariq Ahmed Amberline · Amberline · 4131.00

### Crew · Karachi

Table `b0463_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Transport Budget crew 1 · Amina Chowdhury Amberline · Amberline · 4070.00
- Transport Budget crew 2 · Yusuf Ahmed Amberline · Amberline · 4094.00
- Transport Budget crew 3 · Noor Chowdhury Amberline · Amberline · 4118.00
- Transport Budget crew 4 · Farid Ahmed Amberline · Amberline · 4142.00

### Suppliers · Transport Budget

Table `b0463_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Transport Budget supply 1 · Hana Chowdhury Amberline · Amberline · 4081.00
- Transport Budget supply 2 · Imran Ahmed Amberline · Amberline · 4105.00
- Transport Budget supply 3 · Sadia Chowdhury Amberline · Amberline · 4129.00
- Transport Budget supply 4 · Rahim Ahmed Amberline · Amberline · 4153.00

### Diary · Amberline

Table `b0463_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Transport Budget diary 1 · Lamia Chowdhury Amberline · Amberline · 4092.00
- Transport Budget diary 2 · Kabir Ahmed Amberline · Amberline · 4116.00
- Transport Budget diary 3 · Nusrat Chowdhury Amberline · Amberline · 4140.00
- Transport Budget diary 4 · Tariq Ahmed Amberline · Amberline · 4164.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Amberline Owner | admin@example.com | password | Every book, settings, and users |
| Amina Chowdhury Amberline | manager@transport-budget.test | password | Money, crew, and suppliers |
| Yusuf Ahmed Amberline | staff@transport-budget.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Transport Budget**. The first sample already there is “Transport Budget record 1 · Amina Chowdhury Amberline · Amberline”.
3. The lead checks **Money · Amberline** and marks what was paid.
4. Crew changes go on **Crew · Karachi**. Supplier changes go on **Suppliers · Transport Budget**.
5. The day closes with a line on **Diary · Amberline**.
6. Settings is where the owner changes the logo, the Pakistan tax, or the PKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Amberline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Amberline uses it for the desk assistant: draft a reply, summarize **Diary · Amberline**, or turn a transport note into a customer message in the language of Pakistan.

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

Amberline uses it when a PKR document has to print in the script Karachi actually uses. An invoice prefix `AMBE-0463`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Transport Budget stay readable in the local script. A post, a knowledge article, or a record title from **Transport Budget** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Amberline in Karachi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in PKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Pakistan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

