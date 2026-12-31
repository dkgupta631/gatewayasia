# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

GatewayAsia: a legacy procedural PHP property/apartment management system (contracts, invoices, receipts, billers, leads/CRM, units/buildings, maintenance, utilities). No framework, no build step, no package manager, no test suite. Pages are plain `.php` files served directly by Apache (WAMP locally at `http://localhost/gatewayasia`).

## Runtime constraints

- **PHP 8.4** is the target (`C:\wamp\bin\php\php8.4.15\php.exe`). The same code still runs on PHP 5.6.40, and servers may be switched one at a time, so keep new code valid on both: no `??`, scalar type hints, return types, `?->`, arrow functions, etc.
- **`php_compat.php`** provides the old `mysql_*` functions on top of `mysqli`, and `gw_*` helpers (`gw_num`, `gw_date`, `gw_round`, `gw_count`, ...) that keep PHP 5.6 results on 8.4. Every PHP file that uses them, including new pages and CLI scripts, must load it on its first line: `<?php require_once __DIR__ . '/../php_compat.php';` (adjust the path). Use the helpers in new code where a value may be null, empty or non-numeric. Always write `<?php`, never `<?`.
- Syntax-check every PHP file you change (there are no other automated checks):
  ```sh
  /c/wamp/bin/php/php5.6.40/php.exe -l path/to/file.php
  /c/wamp/bin/php/php8.4.15/php.exe -l path/to/file.php
  ```
- Save PHP as UTF-8 **without BOM** (`.editorconfig`). A BOM before `<?php` breaks `session_start()`/`header()` on servers with output buffering off.

## Configuration

- `config.php` is gitignored and machine-specific. `config.example.php` is the template: it defines `WEB_URL` (detected from the request host), `ROOT_PATH`, `DB_*`, and opens the global `$link` MySQL connection. Every page depends on that global `$link`.
- Other gitignored secrets: `api/config_secret.php`, `app_api/config/database.php` (each has a `.example.php`), and `enterprise/mail.local.php`.
- `php.ini` in the repo is not used by the live server. `header.php` raises `memory_limit` at runtime because the live host defaults to 32M.

## Deployment

`.cpanel.yml` rsyncs the repo to **LIVE, TEST and DEV at once** (`/home/singadealsco/public_html/...`) on cPanel git deploy. It skips `.git`, `config.php` and `php.ini`. Pushing to `main` therefore changes production. DB schema changes are **not** deployed. They are SQL files that someone runs by hand on each server's database.

## Architecture

- **Page pattern.** Each module folder (`contract/`, `invoice/`, `rent/`, `unit/`, `building/`, `owner/`, ...) holds standalone pages. A page `include`s a header such as `../header.php`, checks `$_SESSION['objLogin']`, and runs inline SQL through `mysql_query` mixed with HTML output. Form posts usually return to the same page or to small `ajax_*.php` / `submit_*.php` endpoints.
- **Headers by role.** `header.php` (admin/staff), `header_owner.php`, `header_ten.php` (tenant), `header_emp.php` (employee), `header_saas.php`. Each header starts the session, loads `config.php` and `gw_return.php`, and loads language strings into `$_data` from `language/<Lang>/lang_*.php`. Most of each header file is the sidebar menu.
- **Roles.** `$_SESSION['login_type']`: 1 = developer/admin (`tbl_add_admin`), 2 = owner, 3 = employee, 4 = tenant (`tbl_add_rent`), 5 = super admin or sub-admin, >5 = staff roles (`staff` + `roles`). See `login.php`. Data is scoped by building/complex through `get_complex_query()` in `header.php`, which uses `$_SESSION['building_ids']` / `building_id`. Use it in new list queries.
- **`gw_return.php`.** After a non-AJAX POST from an edit page, it sends the redirect back to the page the editor was opened from. Keep this in mind when changing redirects on edit pages.
- **Contracts → invoices.** The core flow is in `contract/edit_contract.php` (Auto Invoice editor), `contract/grouped_invoice_helpers.php`, and `invoice/` (`invoice_layouts.php`, `biller_template_resolver.php`, `exchange_rate_helpers.php`). Scheduled invoices are stored in `cron_invoice` / `cron_invoice_details` and turned into invoices by the CLI-only worker `invoice/auto_and_auto_bill_invoice_cron_job.php`. See `docs/auto-invoice-scheduler.md` for cron setup and how the worker behaves. Some invoice logic (due dates, VAT) also lives in **DB triggers**, not in PHP.
- **Billers.** Contract and invoice/receipt document templates come from the biller profile (`invoice_layout`, `invoice_payment_details`, signature fields). `contract_template/` holds the contract document templates.
- **APIs.** `api/` holds flat JSON endpoints for the mobile app. `app_api/` holds a small object-style API (`config/`, `objects/`, `admin/`).
- **Third-party code.** `vendor/`, `plugins/`, `bootstrap/`, `dist/`, `ckeditor/`. Do not edit these. Some pages load Bootstrap 3 and 5 together.

## Schema changes

Put dated SQL migrations in `install/` (e.g. `install/20261224_biller_templates_server_sync.sql`) or `tools/`. Write them so they are safe to run more than once where possible, and include undo SQL. Tell the user that each environment (live/test/dev) has to be migrated separately. `install/index.php` is the original installer, not a migration runner.
