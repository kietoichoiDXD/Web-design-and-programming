<?php
$host = 'localhost';
$db = 'feedbackdb';
$user = 'root';
$pass = '';

try {
	$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Connection failed: " . $e->getMessage());
}
<?php\nreturn [ 'site_name' => 'My PHP Site', 'admin_email' => 'admin@example.test', ];