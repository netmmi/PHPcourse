<?php
include 'database.php';
$username = "Patrick";
$password = "rock3";
$hash = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO users (user, password) VALUES ('$username', '$hash')";
try {
    mysqli_query($conn, $sql);
    echo "User is now registered.";
} catch(mysqli_sql_exception) {
    echo "Could not register user (username may be taken).";
}
$sql = "SELECT * FROM users WHERE user='SpongeBob'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo "ID: {$row['id']}<br>";
    echo "Username: {$row['user']}<br>";
} else {
    echo "No user found.";
}
mysqli_close($conn);
?>
