
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT matric, name, role FROM users ORDER BY matric";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>User List</h2>

<p>
    Welcome,
    <strong>
        <?php echo htmlspecialchars($_SESSION["name"]); ?>
    </strong>
</p>

<p>
    <a href="logout.php" class="logout-btn">Logout</a>
</p>

<table border="1">
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th colspan="2">Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td>
                <?php echo htmlspecialchars($row["matric"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["name"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["role"]); ?>
            </td>

            <td>
                <a href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">
                    Update
                </a>
            </td>

            <td>
                <a href="delete.php?matric=<?php echo urlencode($row["matric"]); ?>">
                    Delete
                </a>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>
