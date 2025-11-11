<?php
include 'db.php';

// Ambil keyword pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Konfigurasi pagination
$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Hitung total data
$countSql = "SELECT COUNT(*) AS total FROM students WHERE name LIKE '%$search%'";
$countResult = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countResult);
$total = $countRow['total'];
$pages = ceil($total / $limit);

// Ambil data mahasiswa
$sql = "SELECT * FROM students WHERE name LIKE '%$search%' LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
?>

<h2>Daftar Mahasiswa</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Cari nama..." value="<?php echo $search; ?>">
    <button type="submit">Cari</button>
</form>
<button onclick="window.location.href='add.php'">Tambah Mahasiswa</button>
<br><br>

<table border="1" cellpadding="10" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Jurusan</th>
    <th>Foto</th>
    <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['major']; ?></td>
    <td><img src="uploads/<?php echo $row['photo']; ?>" width="80"></td>
    <td>
        <button type="button" onclick="window.location.href='edit.php?id=<?php echo $row['id']; ?>'">Edit</button>
        <button type="button" onclick="if(confirm('Yakin ingin menghapus?')) window.location.href='delete.php?id=<?php echo $row['id']; ?>'">Hapus</button>   
    </td>
</tr>
<?php } ?>
</table>

<br>
<button>    
    <?php for ($i = 1; $i <= $pages; $i++) { ?>
        <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
    <?php } ?>
</button>
