<?php
// db.php — PortfolioForge Database Connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "portfolio_forge";

// Custom MySQLi class to track database changes
class PortfolioDB extends mysqli {
    public function query($query, $resultmode = MYSQLI_STORE_RESULT) {
        $result = parent::query($query, $resultmode);
        // If the query modifies data, update the timestamp file
        if (preg_match('/^(INSERT|UPDATE|DELETE)/i', trim($query))) {
            @file_put_contents(__DIR__ . '/last_update.txt', time());
        }
        return $result;
    }
}

// Create connection
$conn = new PortfolioDB($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
