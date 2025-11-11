<?php
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $major = $_POST['major'];

    if (!empty($_FILES['photo']['name'])) {
        $photo = $_FILES['photo']['name'];
        $target = 'uploads/' . basename($photo);
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
        // hapus foto lama
        if (file_exists('uploads/' . $data['photo'])) {
            unlink('uploads/' . $data['photo']);
        }
    } else {
        $photo = $data['photo'];
    }

    $sql = "UPDATE students SET name='$name', email='$email', major='$major', photo='$photo' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php');
    } else {
        echo "Gagal memperbarui data!";
    }
}
?>

<h2>Edit Mahasiswa</h2>

<form method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="name" value="<?php echo $data['name']; ?>" required><br>
    Email: <input type="email" name="email" value="<?php echo $data['email']; ?>" required><br>
    Jurusan: <input type="text" name="major" value="<?php echo $data['major']; ?>" required><br>
    Foto: <input type="file" name="photo"><br>
    <img src="uploads/<?php echo $data['photo']; ?>" width="100"><br>
    <button type="submit" name="update">Perbarui</button>
</form>

<br>
<button onclick="window.location.href='index.php'">
    Kembali
</button>