<?php
// === 1. FITUR COUNTER PENGUNJUNG ===
$counter_file = "data/counter.txt";

// Buat folder data jika belum ada
if (!file_exists("data")) {
    mkdir("data", 0777, true);
}

// Inisialisasi hit counter
$hits = 0;
if (file_exists($counter_file)) {
    $hits = (int)file_get_contents($counter_file);
}
$hits++;
file_put_contents($counter_file, $hits);


// === 2. FITUR SIMPAN BUKU TAMU ===
$bukutamu_file = "data/bukutamu.txt";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $kota = htmlspecialchars(trim($_POST['kota']));
    $pesan = htmlspecialchars(trim($_POST['pesan']));

    if (!empty($nama) && !empty($kota) && !empty($pesan)) {
        // Format simpan: Nama | Kota Asal | Pesan | Waktu
        $entry = $nama . "||" . $kota . "||" . $pesan . "||" . date("Y-m-d H:i:s") . "\n";
        file_put_contents($bukutamu_file, $entry, FILE_APPEND);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Buku Tamu</h1>
        
        <div class="counter-box">
            Total Pengunjung Halaman Ini: <?php echo $hits; ?> kali
        </div>

        <h2>Isi Buku Tamu</h2>
        <form id="guestForm" action="index.php" method="POST">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama">
            </div>
            <div class="form-group">
                <label for="kota">Kota Asal:</label>
                <input type="text" id="kota" name="kota">
            </div>
            <div class="form-group">
                <label for="pesan">Pesan:</label>
                <textarea id="pesan" name="pesan" rows="4"></textarea>
            </div>
            <button type="submit">Kirim</button>
        </form>

        <hr style="margin: 30px 0;">

        <h2>Daftar Tamu (10 Terbaru)</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kota Asal</th>
                    <th>Pesan</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (file_exists($bukutamu_file) && filesize($bukutamu_file) > 0) {
                    $lines = file($bukutamu_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                    
                    // Balik urutan agar data terbaru berada di atas
                    $lines = array_reverse($lines);
                    
                    // Batasi hanya 10 data terbaru saja
                    $ten_latest = array_slice($lines, 0, 10);
                    
                    $no = 1;
                    foreach ($ten_latest as $line) {
                        $data = explode("||", $line);
                        if (count($data) >= 4) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . $data[0] . "</td>";
                            echo "<td>" . $data[1] . "</td>";
                            echo "<td>" . $data[2] . "</td>";
                            echo "<td>" . $data[3] . "</td>";
                            echo "</tr>";
                        }
                    }
                } else {
                    echo "<tr><td colspan='5'>Belum ada data buku tamu.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <p><a href="admin.php">Ke Halaman Admin</a></p>
    </div>

    <script src="script.js"></script>
</body>
</html>
<?php
// === 1. FITUR COUNTER PENGUNJUNG ===
$counter_file = "data/counter.txt";

// Buat folder data jika belum ada
if (!file_exists("data")) {
    mkdir("data", 0777, true);
}

// Inisialisasi hit counter
$hits = 0;
if (file_exists($counter_file)) {
    $hits = (int)file_get_contents($counter_file);
}
$hits++;
file_put_contents($counter_file, $hits);


// === 2. FITUR SIMPAN BUKU TAMU ===
$bukutamu_file = "data/bukutamu.txt";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $kota = htmlspecialchars(trim($_POST['kota']));
    $pesan = htmlspecialchars(trim($_POST['pesan']));

    if (!empty($nama) && !empty($kota) && !empty($pesan)) {
        // Format simpan: Nama | Kota Asal | Pesan | Waktu
        $entry = $nama . "||" . $kota . "||" . $pesan . "||" . date("Y-m-d H:i:s") . "\n";
        file_put_contents($bukutamu_file, $entry, FILE_APPEND);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Buku Tamu</h1>
        
        <div class="counter-box">
            Total Pengunjung Halaman Ini: <?php echo $hits; ?> kali
        </div>

        <h2>Isi Buku Tamu</h2>
        <form id="guestForm" action="index.php" method="POST">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama">
            </div>
            <div class="form-group">
                <label for="kota">Kota Asal:</label>
                <input type="text" id="kota" name="kota">
            </div>
            <div class="form-group">
                <label for="pesan">Pesan:</label>
                <textarea id="pesan" name="pesan" rows="4"></textarea>
            </div>
            <button type="submit">Kirim</button>
        </form>

        <hr style="margin: 30px 0;">

        <h2>Daftar Tamu (10 Terbaru)</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kota Asal</th>
                    <th>Pesan</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (file_exists($bukutamu_file) && filesize($bukutamu_file) > 0) {
                    $lines = file($bukutamu_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                    
                    // Balik urutan agar data terbaru berada di atas
                    $lines = array_reverse($lines);
                    
                    // Batasi hanya 10 data terbaru saja
                    $ten_latest = array_slice($lines, 0, 10);
                    
                    $no = 1;
                    foreach ($ten_latest as $line) {
                        $data = explode("||", $line);
                        if (count($data) >= 4) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . $data[0] . "</td>";
                            echo "<td>" . $data[1] . "</td>";
                            echo "<td>" . $data[2] . "</td>";
                            echo "<td>" . $data[3] . "</td>";
                            echo "</tr>";
                        }
                    }
                } else {
                    echo "<tr><td colspan='5'>Belum ada data buku tamu.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <p><a href="admin.php">Ke Halaman Admin</a></p>
    </div>

    <script src="script.js"></script>
</body>
</html>
