# GatewayAsia

The repository contains the PHP application and its bundled frontend and PHP dependencies.

## Local setup

- Use a PHP environment that provides the app's legacy MySQL interface.
- Copy config.example.php to config.php and configure the database and application URL. For the APIs, copy api/config_secret.example.php to api/config_secret.php and app_api/config/database.example.php to app_api/config/database.php.
- Provision the database separately with an authorized schema and data set. The install and tools folders contain versioned SQL changes. Review each migration against the target schema before applying it.
- Supply SMTP credentials with GATEWAYASIA_SMTP_USERNAME and GATEWAYASIA_SMTP_PASSWORD, or an enterprise/mail.local.php file returning an array with username and password keys.
- Provision Firebase credentials separately when notifications are enabled. Create writable uploads, img/upload and logs directories as needed.

Keep live configuration, credentials, customer files, database dumps and runtime logs outside Git.
Set GATEWAYASIA_MAPS_KEY and GATEWAYASIA_RECAPTCHA_KEY for those integrations. For local use, site_keys.local.php may return an array with maps and recaptcha keys.

Tenant-specific biller profiles and payment instructions are provisioned separately.
