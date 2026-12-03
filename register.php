
<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST["matric"]);
    $name = trim($_POST["name"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    if ($matric == "" || $name == "" || $password == "" ||
        !in_array($role, ["student", "lecturer"], true)) {

        $message = "Please complete all fields correctly.";

    } else {

        $stmt = $conn->prepare(
            "SELECT matric FROM users WHERE matric = ?"
        );

        $stmt->bind_param("s", $matric);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {

            $message = "Matric number already exists.";
            $stmt->close();

        } else {

            $stmt->close();

            $hashedPassword = password_hash(
                $password, PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users (matric, name, password, role)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss", $matric, $name, $hashedPassword, $role
            );

            if ($stmt->execute()) {
                $message = "Registration successful!";
            } else {
                $message = "Registration failed.";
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
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<p>
    Already have an account?
    <a href="login.php">Login here</a>
</p>
<body>

<h2>User Registration</h2>

<form method="POST">

    <label>Matric:</label>
    <input type="text" name="matric"
           maxlength="10" required>
    <br><br>

    <label>Name:</label>
    <input type="text" name="name"
           maxlength="100" required>
    <br><br>

    <label>Password:</label>
    <input type="password" name="password" required>
    <br><br>

    <label>Role:</label>
    <select name="role" required>
        <option value="">Please select</option>
        <option value="student">Student</option>
        <option value="lecturer">Lecturer</option>
    </select>
    <br><br>

    <button type="submit">Submit</button>

</form>

<p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
