# Willowlane

Wholesale to Retail is the operating desk Willowlane uses in Karachi for retail work: customers, stock, money, and the people on the shop.

![Dashboard of Willowlane](docs/screenshots/dashboard.svg)

Wholesale to Retail is the retail desk Willowlane runs in Karachi, Pakistan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PKR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Willowlane
- Admin at `/admin` with a dashboard that counts every book in PKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `WILL-0049`
- Three roles: owner, lead, and floor
- Sample rows that name Willowlane and are not the rows of another app
- Chat on the public site
- Pakistan profile: PKR, GST 18%, timezone Asia/Karachi, locale en_PK, address 149 Shahrah-e-Faisal
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Willowlane uses Wholesale to Retail to keep the day's work in Karachi: the main record, the people who pay, the money in PKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `WILL-0049`

This copy is seeded for Pakistan (PKR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Willowlane only.

## Books

### Wholesale to Retail

Table `b0049_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Taxable** (`taxable_item`, bool)
- **Owner** (`owner_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Wholesale to Retail record 1 · Amina Begum · Willowlane · 971.00
- Wholesale to Retail record 2 · Yusuf Islam · Willowlane · 995.00
- Wholesale to Retail record 3 · Noor Begum · Willowlane · 1019.00
- Wholesale to Retail record 4 · Farid Islam · Willowlane · 1043.00

### Accounts · Wholesale to Retail

Table `b0049_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Approved** (`approved_flag`, bool)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Wholesale to Retail party 1 · Hana Begum · Willowlane · 982.00
- Wholesale to Retail party 2 · Imran Islam · Willowlane · 1006.00
- Wholesale to Retail party 3 · Sadia Begum · Willowlane · 1030.00
- Wholesale to Retail party 4 · Rahim Islam · Willowlane · 1054.00

### Money · Willowlane

Table `b0049_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Wholesale to Retail cash 1 · Lamia Begum · Willowlane · 993.00
- Wholesale to Retail cash 2 · Kabir Islam · Willowlane · 1017.00
- Wholesale to Retail cash 3 · Nusrat Begum · Willowlane · 1041.00
- Wholesale to Retail cash 4 · Tariq Islam · Willowlane · 1065.00

### Crew · Karachi

Table `b0049_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Wholesale to Retail crew 1 · Amina Begum Willowlane · Willowlane · 1004.00
- Wholesale to Retail crew 2 · Yusuf Islam Willowlane · Willowlane · 1028.00
- Wholesale to Retail crew 3 · Noor Begum Willowlane · Willowlane · 1052.00
- Wholesale to Retail crew 4 · Farid Islam Willowlane · Willowlane · 1076.00

### Suppliers · Wholesale to Retail

Table `b0049_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Wholesale to Retail supply 1 · Hana Begum Willowlane · Willowlane · 1015.00
- Wholesale to Retail supply 2 · Imran Islam Willowlane · Willowlane · 1039.00
- Wholesale to Retail supply 3 · Sadia Begum Willowlane · Willowlane · 1063.00
- Wholesale to Retail supply 4 · Rahim Islam Willowlane · Willowlane · 1087.00

### Diary · Willowlane

Table `b0049_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Wholesale to Retail diary 1 · Lamia Begum Willowlane · Willowlane · 1026.00
- Wholesale to Retail diary 2 · Kabir Islam Willowlane · Willowlane · 1050.00
- Wholesale to Retail diary 3 · Nusrat Begum Willowlane · Willowlane · 1074.00
- Wholesale to Retail diary 4 · Tariq Islam Willowlane · Willowlane · 1098.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Willowlane Owner | admin@example.com | password | Every book, settings, and users |
| Amina Begum Willowlane | manager@wholesale-to-retail.test | password | Money, crew, and suppliers |
| Yusuf Islam Willowlane | staff@wholesale-to-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale to Retail**. The first sample already there is “Wholesale to Retail record 1 · Amina Begum · Willowlane”.
3. The lead checks **Money · Willowlane** and marks what was paid.
4. Crew changes go on **Crew · Karachi**. Supplier changes go on **Suppliers · Wholesale to Retail**.
5. The day closes with a line on **Diary · Willowlane**.
6. Settings is where the owner changes the logo, the Pakistan tax, or the PKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Willowlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Willowlane uses it for the desk assistant: draft a reply, summarize **Diary · Willowlane**, or turn a retail note into a customer message in the language of Pakistan.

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

Willowlane uses it when a PKR document has to print in the script Karachi actually uses. An invoice prefix `WILL-0049`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale to Retail stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale to Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Willowlane in Karachi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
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

