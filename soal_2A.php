<?php
    // koneksi ke database
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "testdb";

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Pencarian
    $search = "";
    $where = "";
    if (isset($_GET['search']) && $_GET['search'] != "") {
        $search = $_GET['search'];
        $where = "WHERE hobi LIKE '%$search%'";
    }

    // Laporan Setiap Hobi
    $sql = "
        SELECT hobi, COUNT(DISTINCT person_id) AS jumlah_person
        FROM hobi
        $where
        GROUP BY hobi
        ORDER BY jumlah_person DESC
        ";
    $result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Laporan Hobi</title>
    <style>
        body { font-family: Arial; }
        table { border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 8px 12px; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h2>Laporan Hobi</h2>
     <!-- Form Search -->
    <form method="get">
        <label>Cari Hobi: </label>
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Cari</button>
        <a href="soal_2A.php">Reset</a>
    </form>

    <!-- Tabel Hasil -->
    <table>
        <tr>
            <th>Hobi</th>
            <th>Jumlah Person</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['hobi'] ?></td>
                    <td><?= $row['jumlah_person'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="2">Tidak ada data</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>