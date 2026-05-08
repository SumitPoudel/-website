<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $message = $_POST['message'];

    echo "<h2>Thanks $name! Message received ✅</h2>";
    echo "<p>We'll reply to $email soon!</p>";
    echo "<a href='index.php'>Go Back</a>";
}
?>