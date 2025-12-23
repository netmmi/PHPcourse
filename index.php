<form action="index.php" method="post">
    <label>Username:</label><br>
    <input type="text" name="username"><br>
    <label>Password:</label><br>
    <input type="password" name="password"><br>
    <input type="submit" value="Login">
</form>



<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    echo "Username: {$username}<br>";
}

$number = -5.75;
echo abs($number); // 5.75
echo round($number); // -6
echo pow(2, 3); // 8
echo sqrt(16); // 4
echo rand(1, 100); // Случайное число от 1 до 100

?>
