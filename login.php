<?php
session_start();

require_once "koneksi.php";
require_once "functions.php";

if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username == "" || $password == "") {
        $pesan_error = "Username dan password wajib diisi!";
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT * FROM admin WHERE username = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($hasil);

        if ($admin && password_verify($password, $admin["password"])) {
            session_regenerate_id(true);

            $_SESSION["admin_login"] = true;
            $_SESSION["admin_username"] = $admin["username"];

            header("Location: index.php");
            exit;
        } else {
            $pesan_error = "Username atau password salah!";
        }
    }
}

include "header.php";
?>

<h1>Login Admin</h1>

<?php if ($pesan_error != ""): ?>
    <p class="error">
        <?= htmlspecialchars($pesan_error); ?>
    </p>
<?php endif; ?>

<form method="POST">
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Masuk</button>
</form>

<?php include "footer.php"; ?>