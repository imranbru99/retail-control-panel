# Driftworks

Driftworks in Addis Ababa: For retail in Addis Ababa, Driftworks uses Retail Control Panel instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Driftworks](docs/screenshots/dashboard.svg)

Retail Control Panel is the retail desk Driftworks runs in Addis Ababa, Ethiopia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ETB. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Driftworks
- Admin at `/admin` with a dashboard that counts every book in ETB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `DRIF-0080`
- Three roles: owner, lead, and floor
- Sample rows that name Driftworks and are not the rows of another app
- Chat on the public site
- Ethiopia profile: ETB, VAT 15%, timezone Africa/Addis_Ababa, locale en_ET, address 180 Bole Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Driftworks uses Retail Control Panel to keep the day's work in Addis Ababa: the main record, the people who pay, the money in ETB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `DRIF-0080`

This copy is seeded for Ethiopia (ETB, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Driftworks only.

## Books

### Retail Control Panel

Table `b0080_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Owner** (`owner_name`, string)
- **Opened** (`opened_on`, date)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Retail Control Panel record 1 · Amara Boateng Driftworks · Driftworks · 1560.00
- Retail Control Panel record 2 · Chika Osei Driftworks · Driftworks · 1584.00
- Retail Control Panel record 3 · Kwame Boateng Driftworks · Driftworks · 1608.00
- Retail Control Panel record 4 · Amina Osei Driftworks · Driftworks · 1632.00

### Accounts · Retail Control Panel

Table `b0080_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Opted in** (`opted_in`, bool)
- **Contact** (`contact_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Retail Control Panel party 1 · Jelani Boateng Driftworks · Driftworks · 1571.00
- Retail Control Panel party 2 · Zuri Osei Driftworks · Driftworks · 1595.00
- Retail Control Panel party 3 · Kofi Boateng Driftworks · Driftworks · 1619.00
- Retail Control Panel party 4 · Ayo Osei Driftworks · Driftworks · 1643.00

### Money · Driftworks

Table `b0080_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Retail Control Panel cash 1 · Imani Boateng Driftworks · Driftworks · 1582.00
- Retail Control Panel cash 2 · Thabo Osei Driftworks · Driftworks · 1606.00
- Retail Control Panel cash 3 · Nia Boateng Driftworks · Driftworks · 1630.00
- Retail Control Panel cash 4 · Sefu Osei Driftworks · Driftworks · 1654.00

### Crew · Addis Ababa

Table `b0080_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Retail Control Panel crew 1 · Amara Boateng Driftworks · Driftworks · 1593.00
- Retail Control Panel crew 2 · Chika Osei Driftworks · Driftworks · 1617.00
- Retail Control Panel crew 3 · Kwame Boateng Driftworks · Driftworks · 1641.00
- Retail Control Panel crew 4 · Amina Osei Driftworks · Driftworks · 1665.00

### Suppliers · Retail Control Panel

Table `b0080_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Retail Control Panel supply 1 · Jelani Boateng Driftworks · Driftworks · 1604.00
- Retail Control Panel supply 2 · Zuri Osei Driftworks · Driftworks · 1628.00
- Retail Control Panel supply 3 · Kofi Boateng Driftworks · Driftworks · 1652.00
- Retail Control Panel supply 4 · Ayo Osei Driftworks · Driftworks · 1676.00

### Diary · Driftworks

Table `b0080_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Retail Control Panel diary 1 · Imani Boateng Driftworks · Driftworks · 1615.00
- Retail Control Panel diary 2 · Thabo Osei Driftworks · Driftworks · 1639.00
- Retail Control Panel diary 3 · Nia Boateng Driftworks · Driftworks · 1663.00
- Retail Control Panel diary 4 · Sefu Osei Driftworks · Driftworks · 1687.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Driftworks Owner | admin@example.com | password | Every book, settings, and users |
| Amara Boateng Driftworks | manager@retail-control-panel.test | password | Money, crew, and suppliers |
| Chika Osei Driftworks | staff@retail-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Control Panel**. The first sample already there is “Retail Control Panel record 1 · Amara Boateng Driftworks · Driftworks”.
3. The lead checks **Money · Driftworks** and marks what was paid.
4. Crew changes go on **Crew · Addis Ababa**. Supplier changes go on **Suppliers · Retail Control Panel**.
5. The day closes with a line on **Diary · Driftworks**.
6. Settings is where the owner changes the logo, the Ethiopia tax, or the ETB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Driftworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Driftworks uses it for the desk assistant: draft a reply, summarize **Diary · Driftworks**, or turn a retail note into a customer message in the language of Ethiopia.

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

Driftworks uses it when a ETB document has to print in the script Addis Ababa actually uses. An invoice prefix `DRIF-0080`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Retail Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Driftworks in Addis Ababa
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in ETB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ethiopia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

