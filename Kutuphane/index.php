<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kütüphane Yönetimi</title>
</head>
<body>
    <h2>Kitap Ekle</h2>
    <form action="ekle.php" method="POST">
        <input type="text" name="kitap_adi" placeholder="Kitap Adı" required>
        <input type="text" name="yazar_adi" placeholder="Yazar Adı" required>
        <button type="submit">Kaydet</button>
    </form>

    <hr>

    <h2>Kitap Listesi</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Kitap Adı</th>
            <th>Yazar Adı</th>
        </tr>
        <?php
        $sql = "SELECT * FROM kitaplar";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row["id"]."</td>
                        <td>".$row["kitap_adi"]."</td>
                        <td>".$row["yazar_adi"]."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>Kayıt yok.</td></tr>";
        }
        ?>
    </table>
</body>
</html>