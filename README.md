# Lanterntable

Istanbul is where Lanterntable put Audit Log Property. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Lanterntable](docs/screenshots/dashboard.svg)

Audit Log Property is the real estate desk Lanterntable runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanterntable
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0438`
- Three roles: owner, lead, and floor
- Sample rows that name Lanterntable and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 538 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanterntable uses Audit Log Property to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0438`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanterntable only.

## Books

### Audit Log Property

Table `b0438_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Available** (`available_on`, date)
- **Keys ready** (`keys_ready`, bool)
- **Due** (`due_on`, date)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Audit Log Property record 1 · Omar Khan Lanterntable · Lanterntable · 3562.00
- Audit Log Property record 2 · Layla Nasser Lanterntable · Lanterntable · 3586.00
- Audit Log Property record 3 · Hassan Khan Lanterntable · Lanterntable · 3610.00
- Audit Log Property record 4 · Yara Nasser Lanterntable · Lanterntable · 3634.00

### Accounts · Audit Log Property

Table `b0438_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Window end** (`window_end`, datetime)
- **Balance** (`balance_due`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Audit Log Property party 1 · Karim Khan Lanterntable · Lanterntable · 3573.00
- Audit Log Property party 2 · Hiba Nasser Lanterntable · Lanterntable · 3597.00
- Audit Log Property party 3 · Samir Khan Lanterntable · Lanterntable · 3621.00
- Audit Log Property party 4 · Dina Nasser Lanterntable · Lanterntable · 3645.00

### Money · Lanterntable

Table `b0438_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Audit Log Property cash 1 · Rashid Khan Lanterntable · Lanterntable · 3584.00
- Audit Log Property cash 2 · Salma Nasser Lanterntable · Lanterntable · 3608.00
- Audit Log Property cash 3 · Farid Khan Lanterntable · Lanterntable · 3632.00
- Audit Log Property cash 4 · Amira Nasser Lanterntable · Lanterntable · 3656.00

### Crew · Istanbul

Table `b0438_crew`.

- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Audit Log Property crew 1 · Omar Khan Lanterntable · Lanterntable · 3595.00
- Audit Log Property crew 2 · Layla Nasser Lanterntable · Lanterntable · 3619.00
- Audit Log Property crew 3 · Hassan Khan Lanterntable · Lanterntable · 3643.00
- Audit Log Property crew 4 · Yara Nasser Lanterntable · Lanterntable · 3667.00

### Suppliers · Audit Log Property

Table `b0438_supply`.

- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Audit Log Property supply 1 · Karim Khan Lanterntable · Lanterntable · 3606.00
- Audit Log Property supply 2 · Hiba Nasser Lanterntable · Lanterntable · 3630.00
- Audit Log Property supply 3 · Samir Khan Lanterntable · Lanterntable · 3654.00
- Audit Log Property supply 4 · Dina Nasser Lanterntable · Lanterntable · 3678.00

### Diary · Lanterntable

Table `b0438_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Audit Log Property diary 1 · Rashid Khan Lanterntable · Lanterntable · 3617.00
- Audit Log Property diary 2 · Salma Nasser Lanterntable · Lanterntable · 3641.00
- Audit Log Property diary 3 · Farid Khan Lanterntable · Lanterntable · 3665.00
- Audit Log Property diary 4 · Amira Nasser Lanterntable · Lanterntable · 3689.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanterntable Owner | admin@example.com | password | Every book, settings, and users |
| Omar Khan Lanterntable | manager@audit-log-property.test | password | Money, crew, and suppliers |
| Layla Nasser Lanterntable | staff@audit-log-property.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Audit Log Property**. The first sample already there is “Audit Log Property record 1 · Omar Khan Lanterntable · Lanterntable”.
3. The lead checks **Money · Lanterntable** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Audit Log Property**.
5. The day closes with a line on **Diary · Lanterntable**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanterntable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanterntable uses it for the desk assistant: draft a reply, summarize **Diary · Lanterntable**, or turn a real estate note into a customer message in the language of Turkey.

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

Lanterntable uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `LANT-0438`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Audit Log Property stay readable in the local script. A post, a knowledge article, or a record title from **Audit Log Property** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanterntable in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

