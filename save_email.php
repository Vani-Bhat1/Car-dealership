<?php
$email = $_POST['email'] ?? '';

if ($email != '') {
    file_put_contents("emails.txt", $email . PHP_EOL, FILE_APPEND);
    echo "<h2>Email saved successfully 💖</h2>";
} else {
    echo "<h2>No email received</h2>";
}
?>
