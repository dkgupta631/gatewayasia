# GatewayAsia auto-invoice scheduler

The contract's **Auto Invoice** editor saves future enabled invoice groups in
`cron_invoice` and their items in `cron_invoice_details`. This worker converts
due groups into invoices. **Yes** must be selected for a scheduled group; merely
adding a line to the editor does not enable it. Today's enabled invoices are
handled by the existing contract save flow. Recheck the saved editor after Save.

The corrected worker catches up overdue schedules, processes at most 100 per run,
preserves schedule dates and amounts, and removes a schedule only after its
invoice, items and audit stamps commit. Errors return exit code 1 and leave the
failed schedule pending. Another scheduler invocation is excluded using a
database named lock. A failure stops that batch; inspect the log and correct the
failed schedule before retrying. This is not a recurring-date calculator: every
desired invoice date must already have a saved schedule.

## Linux / hosting control panel

Install in the site's owning user's crontab (`crontab -e`) or that user's hosting
control-panel Cron Jobs screen. Do not add it to root's crontab. Use the actual
PHP CLI binary that matches the website (PHP 8.4). It must provide the `mysqli`
extension; `php_compat.php` builds the old `mysql_*` functions on it. Verify the
binary first:

```sh
/path/to/php -r 'echo PHP_VERSION, " mysqli=", function_exists("mysqli_connect") ? "yes" : "no", PHP_EOL;'
```

Use the application's actual directory. The current config records
`/home/epenhasiaco/public_html/gatewayasia.epenhasia.com`:

```cron
*/5 * * * * /usr/bin/flock -n /tmp/gatewayasia-auto-invoice.lock /usr/bin/timeout 240 /path/to/php /home/epenhasiaco/public_html/gatewayasia.epenhasia.com/invoice/auto_and_auto_bill_invoice_cron_job.php >> /home/epenhasiaco/public_html/gatewayasia.epenhasia.com/auto-invoice-cron.log 2>&1
```

Replace `/path/to/php` with the verified binary. The application config resolves
relative includes from the worker's directory, so no `cd` is required. The cron
user needs read access to the app/config and write access to the log. Keep the
log outside the public web directory when the host permits it. Replace an old
HTTP/wget job for this worker; the corrected worker accepts CLI execution only.
Do not run both jobs.

The first scheduled run will generate real invoices for every due pending group.
Check `cron_invoice` before enabling it on production. This task has not installed
a production cron or run the worker on a production database.

## Windows / WAMP

In Windows Task Scheduler, create a task running as your normal application user:

- Trigger: repeat every 5 minutes indefinitely.
- Program: `C:\wamp\bin\php\php8.4.15\php.exe` (use `php5.6.40` while WAMP still runs PHP 5.6)
- Arguments: `"C:\wamp\www\gatewayasia\invoice\auto_and_auto_bill_invoice_cron_job.php"`
- Start in: `C:\wamp\www\gatewayasia`
- If the task is already running: **Do not start a new instance**.

Use the PHP binary that your WAMP application uses if it differs. Check Task
Scheduler's Last Run Result and the PHP error log for failures.

## Invoice template per auto invoice

Each auto invoice (every block added with **+ Add**) has its own **Invoice Template**, chosen from all
invoice templates (grouped Tax / Non Tax; the unit's biller default is preselected). It is saved in `invoice_template` on `contract_invoice`,
`cron_invoice` and `invoice`; NULL means the biller's default template. The worker copies it to the invoice
and works out VAT for that template (Tax Invoice: 10% included). A chosen template
stays when the unit's biller changes; NULL follows the new biller's default. Run
`install/20261228_auto_invoice_template.sql` on every database first; without it the picker is disabled.

The manual forms (`invoice/add_invoice.php`, `invoice/generate_invoice.php`) have the same picker, from
`invoice/invoice_template_picker.php`. On an issued invoice only Non Tax templates can be swapped, and only
when it has no VAT; Tax and Non Tax cannot be switched because the amounts are already issued.

## Referral schema

Before deploying the referral form, back up `tbl_call_checklist` and apply
`tools/20261014_lead_referral.sql` once. It creates only the referral type and ID
columns; existing agent and assigned-sales-person values are untouched. The
local database already has these columns. No live database was changed.

Lead listing columns: Lead ID, Lead No, Name, Phone No, Referred By, Total Active
Deals, Action. Lead No retains the existing `LD<year>/<id>` format. Active deal
counts use distinct linked contracts with `c_status=1`, no termination flag,
and an end date today or later (or no end date), within the same owner and
complex access scope. Draft, closed, terminated and expired contracts are excluded.
The Deals/Rentals buttons retain the complete contract totals, with a status
filter available on the contract listing. Agent choices use `tbl_add_agency`; developers use
`tbl_add_admin`; sales people use `tbl_add_employee`. Referrer IDs are validated
against the selected source and stored independently of existing assignments.

## Verification performed

- PHP 5.6 syntax checks passed for all modified PHP files.
- Isolated MySQL scheduler tests passed: due/overdue, future dates, repeated run,
  apostrophes, partial-write rollback, overlap lock, correction/retry.
- Shipped jQuery 2.1.4 in isolated Edge: saved developer restored; changing type
  clears the old referrer; agent/sales lists filter correctly; no-referral is optional.
- Lead table DOM transformation produces seven columns and retains action handlers.
- Referral lookup/validation tests passed for all three source tables.
- All 681 pre-existing local lead rows match their backup after adding columns.
- No live client records or production scheduler configuration were changed.
