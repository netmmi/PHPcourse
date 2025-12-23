<form action="index.php" method="post">
    <label>Enter a country:</label><br>
    <input type="text" name="country"><br>
    <label>Login:</label><br>
    <input type="text" name="login"><br>
    <input type="submit" value="Submit">
</form>

<?php
$capitals = array(
    "USA" => "Washington D.C.",
    "Japan" => "Kyoto",
    "India" => "New Delhi"
);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $country = $_POST['country'];
    $capital = $capitals[$country];
    echo "The capital of {$country} is {$capital}.";
}

if (isset($_POST['login'])) {
    $username = $_POST['login'];
    if (empty($username)) {
        echo "Username is missing.";
    } else {
        echo "Hello {$username}";
    }
}
?>

