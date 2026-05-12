<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kitap = $_POST['kitap_adi'];
    $yazar = $_POST['yazar_adi'];

    $sql = "INSERT INTO kitaplar (kitap_adi, yazar_adi) VALUES ('$kitap', '$yazar')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Hata: " . $conn->error;
    }
}
?>