
<?php include 'header.html'; ?>
<h1>Home Page</h1>
<p>Welcome to the website.</p>
<?php include 'footer.html'; ?>

<?php
setcookie("favorite_food", "pizza", time() + 86400, "/");
if (isset($_COOKIE['favorite_food'])) {
    echo "Buy some {$_COOKIE['favorite_food']}!";
}
setcookie("favorite_food", "", time() - 3600, "/");
?>

<?php
session_start();
$_SESSION['username'] = "SpongeBob";
echo "Welcome {$_SESSION['username']}";
session_destroy();
?>

<?php
$current_file = htmlspecialchars($_SERVER['PHP_SELF']);
echo "<form action='{$current_file}' method='post'>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "Form submitted via POST.";
}
?>

<?php
$password = "pizza123";
$hash = password_hash($password, PASSWORD_DEFAULT);
if (password_verify($password, $hash)) {
    echo "Password is correct!";
} else {
    echo "Incorrect password.";
}
?>

