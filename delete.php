
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["matric"])) {
    header("Location: users.php");
    exit();
}

$matric = $_GET["matric"];

if ($matric === $_SESSION["matric"]) {
    die("You cannot delete your own account.
         <a href='users.php'>Go back</a>");
}

$stmt = $conn->prepare(
    "SELECT name FROM users WHERE matric = ?"
);

$stmt->bind_param("s", $matric);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user) {
    die("User not found.");
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!hash_equals($_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? "")) {
        die("Invalid request.");
    }

    $stmt = $conn->prepare(
        "DELETE FROM users WHERE matric = ?"
    );

    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $stmt->close();

    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Delete User</h2>

<p>
    Are you sure you want to delete
    <strong>
        <?php echo htmlspecialchars($user["name"]); ?>
    </strong>?
</p>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

    <button type="submit">Confirm Delete</button>

    <a href="users.php">Cancel</a>

</form>

</body>
</html>
