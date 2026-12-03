
<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST["matric"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE matric = ?"
    );

    $stmt->bind_param("s", $matric);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["matric"] = $user["matric"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];

        header("Location: users.php");
        exit();

    } else {
        $error = "Invalid username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>User Login</h2>

<form method="POST">

    <label>Matric:</label>
    <input type="text" name="matric" required>
    <br><br>

    <label>Password:</label>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Login</button>

</form>

<?php if ($error != "") { ?>
    <p style="color: red;">
        <?php echo htmlspecialchars($error); ?>
        Try <a href="login.php">login</a> again.
    </p>
<?php } ?>

<p>
    <a href="register.php">Register</a>
    here if you have not.
</p>

</body>
</html>
