<?php
require '/var/www/private/db_config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $destination = trim($_POST["destination"] ?? "");

    if (
        $name !== "" &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        $destination !== ""
    ) {
        $stmt = $conn->prepare(
            "INSERT INTO visitors (name, email, destination)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sss", $name, $email, $destination);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();

            header("Location: index.php?status=success", true, 303);
            exit;
        }

        $stmt->close();
        $message = "Registration failed.";
    } else {
        $message = "Please enter valid details.";
    }
}

if (isset($_GET["status"]) && $_GET["status"] === "success") {
    $message = "Visitor registered successfully!";
}

$result = $conn->query(
    "SELECT id, name, email, destination, created_at
     FROM visitors ORDER BY id DESC"
);
?>
<?php
require '/var/www/private/db_config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $destination = trim($_POST["destination"] ?? "");

    if (
        $name !== "" &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        $destination !== ""
    ) {
        $stmt = $conn->prepare(
            "INSERT INTO visitors (name, email, destination)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sss", $name, $email, $destination);

        if ($stmt->execute()) {
            $message = "Visitor registered successfully!";
        } else {
            $message = "Registration failed.";
        }

        $stmt->close();
    } else {
        $message = "Please enter valid details.";
    }
}

$result = $conn->query(
    "SELECT id, name, email, destination, created_at
     FROM visitors ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Travel Portal</title>
</head>
<body>

<h1>Travel Portal</h1>
<h2>Visitor Registration</h2>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="text" name="destination"
           placeholder="Destination" required>
    <br><br>

    <button type="submit">Register</button>
</form>

<h2>Registered Visitors</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Destination</th>
    <th>Created At</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['destination']) ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
