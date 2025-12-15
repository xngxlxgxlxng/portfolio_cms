
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<?php
session_start();

$conn = new mysqli("localhost", "root", "", "portfolio_cms");

if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}
