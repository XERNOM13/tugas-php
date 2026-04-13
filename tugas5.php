<?php
// === KONEKSI DATABASE ===
$host = "localhost";
$db   = "senpi";
$user = "root";
$pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("fail connect: " . $e->getMessage());
}

// === AMBIL DATA ===
$stmt = $conn->query("SELECT * FROM senpi");
$gun = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>GUN-LIST</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 60%;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>

<h2>GUN</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Gun Name</th>
        <th>Bullet Name</th>
    </tr>

    <?php foreach ($gun as $g): ?>
    <tr>
        <td><?= $g['id']; ?></td>
        <td><?= $g['nama']; ?></td>
        <td><?= $g['bullet']; ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>