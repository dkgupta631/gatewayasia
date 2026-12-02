<?php
// Copy to database.php before using the app API.
class Database
{
    public $conn;
    public $home;

    public function getConnection()
    {
        $host = getenv('GATEWAYASIA_DB_HOST') ?: 'localhost';
        $name = (string) getenv('GATEWAYASIA_DB_NAME');
        $user = (string) getenv('GATEWAYASIA_DB_USER');
        $password = (string) getenv('GATEWAYASIA_DB_PASSWORD');
        $this->home = getenv('GATEWAYASIA_WEB_URL') ?: 'http://localhost/gatewayasia/';

        $this->conn = new PDO('mysql:host=' . $host . ';dbname=' . $name . ';charset=utf8', $user, $password);
        return $this->conn;
    }
}
