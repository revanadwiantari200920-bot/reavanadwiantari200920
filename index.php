<?php
session_start();

if (!file_exists("functions.php")) {
    die("File <strong>functions.php</strong> tidak ditemukan di folder yang sama dengan index.php.");
}
require_once "functions.php";

if (!file_exists("koneksi.php")) {
    die("File <strong>koneksi.php</strong> tidak ditemukan di folder yang sama dengan index.php.");
}
require_once "koneksi.php";

if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

// Ambil foto profil dari database
$foto = "uploads/image.png";
if (isset($koneksi) && $koneksi) {
    $hasil_profil = mysqli_query($koneksi, "SELECT foto FROM profil WHERE id = 1 LIMIT 1");
    if ($hasil_profil && mysqli_num_rows($hasil_profil) > 0) {
        $profil = mysqli_fetch_assoc($hasil_profil);
        if (!empty($profil["foto"])) {
            $foto = "uploads/" . basename($profil["foto"]);
        }
    }
}

$error_pesan = "";

// Proses form kirim pesan dari pengunjung
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_pengunjung = trim($_POST["nama_pengunjung"] ?? '');
    $pesan = trim($_POST["pesan"] ?? '');

    if (empty($nama_pengunjung) || empty($pesan)) {
        $error_pesan = "Nama dan pesan tidak boleh kosong!";
    } elseif (!isset($koneksi) || !$koneksi) {
        $error_pesan = "Koneksi database belum tersedia.";
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO pesan (nama_pengunjung, pesan) VALUES (?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $nama_pengunjung, $pesan);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: index.php");
            exit;
        } else {
            $error_pesan = "Gagal menyiapkan query pesan.";
        }
    }
}

// Ambil daftar pesan dari database
$query_pesan = false;
$jumlah_id = 0;

if (isset($koneksi) && $koneksi) {
    $query_pesan = mysqli_query($koneksi, "SELECT * FROM pesan ORDER BY id DESC");

    // HITUNG TOTAL ID PESAN
    $q_hitung = mysqli_query($koneksi, "SELECT COUNT(id) AS total_id FROM pesan");
    if ($q_hitung) {
        $d_hitung = mysqli_fetch_assoc($q_hitung);
        $jumlah_id = $d_hitung['total_id'] ?? 0;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <?php if (file_exists("header.php")) include "header.php"; ?>
    <style>
        .foto-profil {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #948cf7;
            display: block;
            margin: 0 auto 20px;
        }
        body { font-family: 'Segoe UI', sans-serif; max-width: 600px; margin: 40px auto; background: #f4f6f8; color: #222; padding: 0 20px; }
        h1 { color: #2c3e50; }
        ul { line-height: 1.8; }
        form { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 8px; margin-top: 4px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { margin-top: 10px; padding: 10px 20px; background: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1a252f; }
        .daftar-pesan { list-style: none; padding: 0; }
        .daftar-pesan li { background: white; border-left: 4px solid #2c3e50; padding: 12px 16px; margin-bottom: 10px; border-radius: 6px; }
        .waktu { float: right; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <!-- Foto Profil -->
    <img src="<?php echo htmlspecialchars($foto); ?>" alt="Foto Profil" class="foto-profil">

    <!-- Sapaan Waktu -->
    <h2><?php echo htmlspecialchars(sapaan_waktu()); ?>, selamat datang di profilku!</h2>

    <?php
    $nama = "Revana Dwiantari";
    $sekolah = "SMKN 1 DLANGGU";
    $kelas = "XI RPL 2";
    $hobi_list = ["Mendengarkan musik", "Mendaki gunung", "Olahraga"];
    $cita_cita = "Pengusaha Sukses";
    $motto = "Terima apa adanya, ubah yang bisa diubah";
    $kontak = [
        "Email" => "revanaantari@gmail.com",
        "Instagram" => "@rerepanaa_",
        "WhatsApp" => "085807175056"
    ];
    ?>

    <h1>Halo, aku <?php echo htmlspecialchars($nama); ?>!</h1>
    <p>Aku bersekolah di <?php echo htmlspecialchars($sekolah); ?>, kelas <?php echo htmlspecialchars($kelas); ?>.</p>
    <p><em>Cita-cita: <?php echo htmlspecialchars($cita_cita); ?></em></p>
    <p><em>Motto: "<?php echo htmlspecialchars($motto); ?>"</em></p>

    <h3>Hobi-hobiku</h3>
    <ul>
        <?php foreach ($hobi_list as $item): ?>
            <li><?php echo htmlspecialchars($item); ?></li>
        <?php endforeach; ?>
    </ul>

    <h3>Kontak Saya:</h3>
    <ul>
        <?php foreach ($kontak as $jenis => $isi): ?>
            <li>
                <strong><?php echo htmlspecialchars($jenis); ?>:</strong>
                <?php echo htmlspecialchars($isi); ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Form Pesan -->
    <h3>Tinggalkan Pesan untukku!</h3>
    <?php if (!empty($error_pesan)): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error_pesan); ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <label>Nama Pengunjung:</label><br>
        <input type="text" name="nama_pengunjung" required><br><br>
        <label>Pesan:</label><br>
        <textarea name="pesan" rows="3" required></textarea><br><br>
        <button type="submit">Kirim Pesan</button>
    </form>

    <!-- Daftar Pesan -->
    <h3 style="margin-top: 30px;">Daftar Pesan Pengunjung (<?php echo (int)$jumlah_id; ?>)</h3>
    <?php if (!$query_pesan || mysqli_num_rows($query_pesan) == 0): ?>
        <p>Belum ada pesan. Jadilah yang pertama mengisi!</p>
    <?php else: ?>
        <ul class="daftar-pesan">
            <?php while ($baris = mysqli_fetch_assoc($query_pesan)): ?>
                <li>
                    <strong><?php echo htmlspecialchars($baris["nama_pengunjung"]); ?></strong>
                    <span class="waktu"><?php echo htmlspecialchars($baris["waktu_kirim"] ?? ''); ?></span>
                    <p><?php echo nl2br(htmlspecialchars($baris["pesan"])); ?></p>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php endif; ?>

    <?php if (file_exists("footer.php")) include "footer.php"; ?>
</body>
</html>