<?php
session_start();
require_once ('koneksi.php');
require_once ('auth.php');

$hasil = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota</title>
</head>
<body>
    <h1>Data Anggota</h1>

    <p>Selamat Datang <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>!</p>
    <?php if (isset($_GET['status']) && $_GET['status'] === 'diubah'): ?>
        <p> class="sukses">Data anggota berhasil diperbarui!</p>
    <?php endif; ?>

    <?php
    if (isset($_GET['status']) ?? $_GET['status'] === 'berhasil'):?>
    <p>Data Berhasil Dihapus</p>
    <?php endif; ?>

    <table border = '1'>
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Anggota</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Nomor HP</th>
            <th>Jenis Anggota</th>
            <th>Alamat</th>
            <th>Edit</th>
            <th>Hapus</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1;?>
        <?php while($row = mysqli_fetch_assoc($hasil)){?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['no_anggota']); ?></td>
            <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['no_hp']); ?></td>
            <td><?= htmlspecialchars($row['jenis_anggota']); ?></td>
            <td><?= htmlspecialchars($row['alamat']); ?></td>
            <td>
                <form action="hapus.php" method="POST" onsubmit="Apakah yakin akan menghapus <?= htmlspecialchars($row['nama_lengkap'], ENT_QUOTES) ?>?">
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
            </td>
        </tr>
        <?php }; ?>
    </tbody>
    </table><br>    
    <a href="form_anggota.php">Isi Form Kembali</a>

    <form action="logout.php" method="post" onSubmit="return confirm('Apakah Anda yakin ingin logout?');">
        <button type="submit">Logout</button>
    </form>

</body>
</html>