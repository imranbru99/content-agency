# Copperhall

Content Agency is the operating desk Copperhall uses in Casablanca for local business work: customers, stock, money, and the people on the desk.

![Dashboard of Copperhall](docs/screenshots/dashboard.svg)

Content Agency is the local business desk Copperhall runs in Casablanca, Morocco. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MAD. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Copperhall
- Admin at `/admin` with a dashboard that counts every book in MAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `COPP-0857`
- Three roles: owner, lead, and floor
- Sample rows that name Copperhall and are not the rows of another app
- Chat on the public site
- Morocco profile: MAD, VAT 20%, timezone Africa/Casablanca, locale fr_MA, address 957 Boulevard Zerktouni
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Copperhall uses Content Agency to keep the day's work in Casablanca: the main record, the people who pay, the money in MAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `COPP-0857`

This copy is seeded for Morocco (MAD, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Copperhall only.

## Books

### Content Agency

Table `b0857_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Due** (`due_on`, date)
- **Location** (`location_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Content Agency record 1 · Amara Nkrumah Copperhall · Copperhall · 1923.00
- Content Agency record 2 · Chika Mensah Copperhall · Copperhall · 1947.00
- Content Agency record 3 · Kwame Nkrumah Copperhall · Copperhall · 1971.00
- Content Agency record 4 · Amina Mensah Copperhall · Copperhall · 1995.00

### Accounts · Content Agency

Table `b0857_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Handler** (`handler_name`, string)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Content Agency party 1 · Jelani Nkrumah Copperhall · Copperhall · 1934.00
- Content Agency party 2 · Zuri Mensah Copperhall · Copperhall · 1958.00
- Content Agency party 3 · Kofi Nkrumah Copperhall · Copperhall · 1982.00
- Content Agency party 4 · Ayo Mensah Copperhall · Copperhall · 2006.00

### Money · Copperhall

Table `b0857_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Content Agency cash 1 · Imani Nkrumah Copperhall · Copperhall · 1945.00
- Content Agency cash 2 · Thabo Mensah Copperhall · Copperhall · 1969.00
- Content Agency cash 3 · Nia Nkrumah Copperhall · Copperhall · 1993.00
- Content Agency cash 4 · Sefu Mensah Copperhall · Copperhall · 2017.00

### Crew · Casablanca

Table `b0857_crew`.

- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Content Agency crew 1 · Amara Nkrumah Copperhall · Copperhall · 1956.00
- Content Agency crew 2 · Chika Mensah Copperhall · Copperhall · 1980.00
- Content Agency crew 3 · Kwame Nkrumah Copperhall · Copperhall · 2004.00
- Content Agency crew 4 · Amina Mensah Copperhall · Copperhall · 2028.00

### Suppliers · Content Agency

Table `b0857_supply`.

- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Content Agency supply 1 · Jelani Nkrumah Copperhall · Copperhall · 1967.00
- Content Agency supply 2 · Zuri Mensah Copperhall · Copperhall · 1991.00
- Content Agency supply 3 · Kofi Nkrumah Copperhall · Copperhall · 2015.00
- Content Agency supply 4 · Ayo Mensah Copperhall · Copperhall · 2039.00

### Diary · Copperhall

Table `b0857_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Content Agency diary 1 · Imani Nkrumah Copperhall · Copperhall · 1978.00
- Content Agency diary 2 · Thabo Mensah Copperhall · Copperhall · 2002.00
- Content Agency diary 3 · Nia Nkrumah Copperhall · Copperhall · 2026.00
- Content Agency diary 4 · Sefu Mensah Copperhall · Copperhall · 2050.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Copperhall Owner | admin@example.com | password | Every book, settings, and users |
| Amara Nkrumah Copperhall | manager@content-agency.test | password | Money, crew, and suppliers |
| Chika Mensah Copperhall | staff@content-agency.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Content Agency**. The first sample already there is “Content Agency record 1 · Amara Nkrumah Copperhall · Copperhall”.
3. The lead checks **Money · Copperhall** and marks what was paid.
4. Crew changes go on **Crew · Casablanca**. Supplier changes go on **Suppliers · Content Agency**.
5. The day closes with a line on **Diary · Copperhall**.
6. Settings is where the owner changes the logo, the Morocco tax, or the MAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Copperhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Copperhall uses it for the desk assistant: draft a reply, summarize **Diary · Copperhall**, or turn a local business note into a customer message in the language of Morocco.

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

Copperhall uses it when a MAD document has to print in the script Casablanca actually uses. An invoice prefix `COPP-0857`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Content Agency stay readable in the local script. A post, a knowledge article, or a record title from **Content Agency** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Copperhall in Casablanca
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in MAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Morocco and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

