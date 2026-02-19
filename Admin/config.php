<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}
$base_url = 'https://www.comsci-rmutp.com/2568gp32/';

$hostname_surachet = "localhost";
$database_surachet = "u299560388_2568gp32";
$username_surachet = "u299560388_2568gp32";
$password_surachet = "Gp32@2518";
$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
