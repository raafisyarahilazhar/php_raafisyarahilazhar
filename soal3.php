<?php
// ===================================================================
//  1. PENGATURAN & KONEKSI DATABASE
// ===================================================================

// Konfigurasi untuk koneksi ke database
$db_config = [
    'host' => 'localhost', // atau 127.0.0.1
    'user' => 'root',
    'pass' => '',
    'name' => 'dba1'
];

// Buat koneksi (style procedural agar lebih ringkas)
$conn = mysqli_connect($db_config['host'], $db_config['user'], $db_config['pass'], $db_config['name']);

// Hentikan program jika koneksi gagal
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}


// ===================================================================
//  2. LOGIKA PENCARIAN & PENGAMBILAN DATA
// ===================================================================

// Ambil nilai dari form pencarian, beri nilai default string kosong ''
$search_nama   = $_POST['nama'] ?? '';
$search_alamat = $_POST['alamat'] ?? '';
$search_hobi   = $_POST['hobi'] ?? '';

// Query dasar: Ambil semua data person dan gabungkan semua hobinya
$sql = "SELECT 
            p.nama, 
            p.alamat, 
            GROUP_CONCAT(h.hobi SEPARATOR ', ') AS daftar_hobi 
        FROM 
            person p
        LEFT JOIN 
            hobi h ON p.id = h.person_id
        GROUP BY 
            p.id";

// Siapkan array untuk menampung filter pencarian
$filters = [];

// Tambahkan filter ke array JIKA kolom pencarian diisi oleh pengguna
if (!empty($search_nama)) {
    $nama_escaped = mysqli_real_escape_string($conn, $search_nama);
    $filters[] = "p.nama LIKE '%$nama_escaped%'";
}
if (!empty($search_alamat)) {
    $alamat_escaped = mysqli_real_escape_string($conn, $search_alamat);
    $filters[] = "p.alamat LIKE '%$alamat_escaped%'";
}
if (!empty($search_hobi)) {
    $hobi_escaped = mysqli_real_escape_string($conn, $search_hobi);
    $filters[] = "daftar_hobi LIKE '%$hobi_escaped%'";
}

// Jika ada filter yang ditambahkan, gabungkan semua filter dengan 'AND'
// dan tambahkan ke query utama menggunakan klausa HAVING
if (!empty($filters)) {
    $sql .= " HAVING " . implode(' AND ', $filters);
}

// Tambahkan pengurutan di akhir query
$sql .= " ORDER BY p.nama ASC";

// Eksekusi query untuk mendapatkan hasil
$result = mysqli_query($conn, $sql);

?>
<!--------------------------------------------------------------------
     3. TAMPILAN HTML & PRESENTASI DATA
--------------------------------------------------------------------->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Data</title>
</head>
<body>

<main>
    <h1>Filter Data</h1>

    <section>
        <form action="soal3.php" method="post">
            <label for="nama">Nama</label>
            <input id="nama" type="text" name="nama" value="<?= htmlspecialchars($search_nama) ?>">
            <br><br>
            <label for="alamat">Alamat</label>
            <input id="alamat" type="text" name="alamat" value="<?= htmlspecialchars($search_alamat) ?>">
            <br><br>
            <label for="hobi">Hobi</label>
            <input id="hobi" type="text" name="hobi" value="<?= htmlspecialchars($search_hobi) ?>">
            <br><br>
            <input type="submit" value="Cari">
        </form>
    </section>

    <hr>

    <section>
        <h2>Hasil Pencarian</h2>
        <table border="1">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Hobi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <td><?= htmlspecialchars($row['daftar_hobi'] ?? 'Tidak ada hobi') ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center;">Tidak ada data ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

</body>
</html>

<?php
// ===================================================================
//  4. TUTUP KONEKSI
// ===================================================================
mysqli_close($conn);
?>

