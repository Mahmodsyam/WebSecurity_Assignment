<?php
$plainPassword = "";
$hashedPassword = "";
$resultMessage = "";

if (isset($_POST['hash'])) {
    $plainPassword = $_POST['password'];
    $hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);
}

if (isset($_POST['verify'])) {
    $plainPassword = $_POST['password'];
    $hashedPassword = $_POST['hashed_password'];

    if (password_verify($plainPassword, $hashedPassword)) {
        $resultMessage = "Match";
    } else {
        $resultMessage = "No Match";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Hashing</title>
</head>
<body>

<h2>Web Security - Password Hashing</h2>

<form method="POST">
    <label>Enter Password:</label><br>
    <input type="text" name="password" required><br><br>

    <input type="hidden" name="hashed_password" value="<?php echo $hashedPassword; ?>">

    <input type="submit" name="hash" value="Hash Password">
    <input type="submit" name="verify" value="Verify Password">
</form>

<hr>

<?php

if (!empty($hashedPassword)) {
    echo "<p><strong>The Hashed Password:</strong> $hashedPassword</p>";
}

if (!empty($resultMessage)) {
    echo "<p><strong>Result:</strong> $resultMessage</p>";
}
?>

</body>
</html>
