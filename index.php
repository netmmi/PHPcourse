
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
