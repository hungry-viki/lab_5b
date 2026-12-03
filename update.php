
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

$stmt = $conn->prepare(
    "SELECT matric, name, role FROM users WHERE matric = ?"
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

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!hash_equals($_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? "")) {
        die("Invalid request.");
    }

   $newMatric = trim($_POST["matric"]);
    $name = trim($_POST["name"]);
    $role = $_POST["role"];

    if ($newMatric == "" || strlen($newMatric) > 10 ||
        $name == "" ||
        !in_array($role, ["student", "lecturer"], true)) {

    } else {

            
    $stmt = $conn->prepare(
        "UPDATE users SET matric = ?, name = ?, role = ?
        WHERE matric = ?"
    );

    $stmt->bind_param("ssss", $newMatric, $name, $role, $matric);

    try {
        $stmt->execute();
        $stmt->close();

        if ($_SESSION["matric"] === $matric) {
            $_SESSION["matric"] = $newMatric;
            $_SESSION["name"] = $name;
            $_SESSION["role"] = $role;
        }

        header("Location: users.php");
        exit();

    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $error = "Matric number already exists.";
        } else {
            $error = "Failed to update user.";
        }
        $stmt->close();
    }

        }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update User</h2>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

    <label>Matric:</label>
    <input type="text" name="matric"
        value="<?php echo htmlspecialchars($user["matric"]); ?>"
        maxlength="10" required>
    <br><br>

    <label>Name:</label>
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($user["name"]); ?>"
           maxlength="100" required>
    <br><br>

    <label>Access Level:</label>

    <select name="role" required>

        <option value="student"
            <?php if ($user["role"] == "student") echo "selected"; ?>>
            Student
        </option>

        <option value="lecturer"
            <?php if ($user["role"] == "lecturer") echo "selected"; ?>>
            Lecturer
        </option>

    </select>

    <br><br>

    <button type="submit">Update</button>

    <a href="users.php">Cancel</a>

</form>

<p style="color: red;">
    <?php echo htmlspecialchars($error); ?>
</p>

</body>
</html>
