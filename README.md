# Sableline

Sableline's Multi Currency Transport is the transport record: a customer, a job, a price, and the person who did the work.

![Dashboard of Sableline](docs/screenshots/dashboard.svg)

Multi Currency Transport is the transport desk Sableline runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Sableline
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SABL-0495`
- Three roles: owner, lead, and floor
- Sample rows that name Sableline and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 595 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Sableline uses Multi Currency Transport to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SABL-0495`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Sableline only.

## Books

### Multi Currency Transport

Table `b0495_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Due** (`due_on`, date)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Multi Currency Transport record 1 · Hana Tan Sableline · Sableline · 4645.00
- Multi Currency Transport record 2 · Kenji Pham Sableline · Sableline · 4669.00
- Multi Currency Transport record 3 · Mei Tan Sableline · Sableline · 4693.00
- Multi Currency Transport record 4 · Sora Pham Sableline · Sableline · 4717.00

### Accounts · Multi Currency Transport

Table `b0495_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Multi Currency Transport party 1 · Minh Tan Sableline · Sableline · 4656.00
- Multi Currency Transport party 2 · Aya Pham Sableline · Sableline · 4680.00
- Multi Currency Transport party 3 · Wei Tan Sableline · Sableline · 4704.00
- Multi Currency Transport party 4 · Haruto Pham Sableline · Sableline · 4728.00

### Money · Sableline

Table `b0495_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Multi Currency Transport cash 1 · Linh Tan Sableline · Sableline · 4667.00
- Multi Currency Transport cash 2 · Jiwoo Pham Sableline · Sableline · 4691.00
- Multi Currency Transport cash 3 · An Tan Sableline · Sableline · 4715.00
- Multi Currency Transport cash 4 · Riku Pham Sableline · Sableline · 4739.00

### Crew · Osaka

Table `b0495_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Multi Currency Transport crew 1 · Hana Tan Sableline · Sableline · 4678.00
- Multi Currency Transport crew 2 · Kenji Pham Sableline · Sableline · 4702.00
- Multi Currency Transport crew 3 · Mei Tan Sableline · Sableline · 4726.00
- Multi Currency Transport crew 4 · Sora Pham Sableline · Sableline · 4750.00

### Suppliers · Multi Currency Transport

Table `b0495_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Multi Currency Transport supply 1 · Minh Tan Sableline · Sableline · 4689.00
- Multi Currency Transport supply 2 · Aya Pham Sableline · Sableline · 4713.00
- Multi Currency Transport supply 3 · Wei Tan Sableline · Sableline · 4737.00
- Multi Currency Transport supply 4 · Haruto Pham Sableline · Sableline · 4761.00

### Diary · Sableline

Table `b0495_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Multi Currency Transport diary 1 · Linh Tan Sableline · Sableline · 4700.00
- Multi Currency Transport diary 2 · Jiwoo Pham Sableline · Sableline · 4724.00
- Multi Currency Transport diary 3 · An Tan Sableline · Sableline · 4748.00
- Multi Currency Transport diary 4 · Riku Pham Sableline · Sableline · 4772.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Sableline Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tan Sableline | manager@multi-currency-transport.test | password | Money, crew, and suppliers |
| Kenji Pham Sableline | staff@multi-currency-transport.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Multi Currency Transport**. The first sample already there is “Multi Currency Transport record 1 · Hana Tan Sableline · Sableline”.
3. The lead checks **Money · Sableline** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Multi Currency Transport**.
5. The day closes with a line on **Diary · Sableline**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Sableline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Sableline uses it for the desk assistant: draft a reply, summarize **Diary · Sableline**, or turn a transport note into a customer message in the language of Japan.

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

Sableline uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `SABL-0495`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Multi Currency Transport stay readable in the local script. A post, a knowledge article, or a record title from **Multi Currency Transport** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Sableline in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in JPY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Japan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

