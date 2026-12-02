<?php
// Copy to config_secret.php and supply the deployment-specific signing key.
$secret_key = (string) getenv('GATEWAYASIA_API_SIGNING_KEY');
if ($secret_key === '') {
    http_response_code(500);
    exit('API signing configuration is required.');
}
