<?php
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$data = mysqli_fetch_assoc($result);

// Hapus file foto
if (file_exists('uploads/' . $data['photo'])) {
    unlink('uploads/' . $data['photo']);
}

// Hapus dari database
$sql = "DELETE FROM students WHERE id = $id";
if (mysqli_query($conn, $sql)) {
    header('Location: index.php');
} else {
    echo "Gagal menghapus data!";
}
?>
