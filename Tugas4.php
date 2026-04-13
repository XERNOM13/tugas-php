<?php
$host = "localhost";
$db   = "";
$user = "root";
$pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "connected!\n\n";
} catch (PDOException $e) {
    die("failed connect: " . $e->getMessage());
}

echo "== GUN ==\n";
$stmt = $conn->query("SELECT * FROM senpi");
$gun = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($gun as $g) {
    echo "ID: {$g['id']} | Nama senpi: {$g['nama']} | bullet: {$g['bullet']}\n";
}

echo "\n";

echo "Input gun ID that want to update: ";
$id = trim(fgets(STDIN));

echo "Bullet count: ";
$newbullet = trim(fgets(STDIN));

$stmt = $conn->prepare("UPDATE senpi SET bullet = ? WHERE id = ?");
$result = $stmt->execute([$newbullet, $id]);

if ($stmt->rowCount() > 0) {
    echo "\nData senpi berhasil diupdate!\n";
} else {
    echo "\nfail update! ID tidak ditemukan atau data sama.\n";
}

echo "\n== DATA GUN SETELAH UPDATE ==\n";
$stmt = $conn->query("SELECT * FROM senpi");
$gun = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($gun as $g) {
    echo "ID: {$g['id']} | Nama senpi: {$g['nama']} | Bullet: {$g['bullet']}\n";
}
?>