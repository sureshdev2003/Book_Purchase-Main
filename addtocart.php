<?php
session_start();

$loginid = $_SESSION['loginid'];
$bookid = $_GET['bookid'];
$price = $_GET['price'];

include("dbcon.php");

$query = "SELECT * FROM tabcart WHERE loginid='$loginid' AND bookid='$bookid'";
$result = $conn->query($query);

// Check if the query was successful
if (!$result) {
    die("Query Error: " . $conn->error);
}

if ($result->num_rows == 0) {
    // No existing record, insert new
    $query = "INSERT INTO tabcart (loginid, bookid, quantity, price) VALUES ('$loginid', '$bookid', 1, '$price')";
    if (!$conn->query($query)) {
        die("Insert Error: " . $conn->error);
    }
} else {
    // Record exists, update quantity
    $record = $result->fetch_assoc();
    $quantity = $record['quantity'] + 1;

    $query = "UPDATE tabcart SET quantity='$quantity' WHERE loginid='$loginid' AND bookid='$bookid'";
    if (!$conn->query($query)) {
        die("Update Error: " . $conn->error);
    }
}

header("Location: cart.php");
exit();
?>
