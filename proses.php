
<?php

session_start();

// Ambil data daripada borang
$nama_penuh = trim($_POST['nama_penuh'] ?? '');
$no_kp = trim($_POST['no_kp'] ?? '');
$emel = trim($_POST['emel'] ?? '');
$tarikh_permohonan = trim($_POST['tarikh_permohonan'] ?? '');
$sebab_permohonan = trim($_POST['sebab_permohonan'] ?? '');

// Simpan data asal
$data = [
    'nama_penuh' => $nama_penuh,
    'no_kp' => $no_kp,
    'emel' => $emel,
    'tarikh_permohonan' => $tarikh_permohonan,
    'sebab_permohonan' => $sebab_permohonan
];

// Sediakan tempat untuk error
$error = [];

// Semak nama penuh
if ($nama_penuh == '') {
    $error['nama_penuh'] = 'Sila isi nama penuh';
}

// Semak nombor kad pengenalan
if ($no_kp == '') {
    $error['no_kp'] = 'Sila isi nombor kad pengenalan';
} elseif (!ctype_digit($no_kp)) {
    $error['no_kp'] = 'Nombor kad pengenalan mestilah angka semata-mata';
} elseif (strlen($no_kp) != 12) {
    $error['no_kp'] = 'Nombor kad pengenalan mestilah 12 digit';
}

// Semak e-mel
if ($emel == '') {
    $error['emel'] = 'Sila isi alamat e-mel';
} elseif (!filter_var($emel, FILTER_VALIDATE_EMAIL)) {
    $error['emel'] = 'E-mel anda tidak lengkap';
}

// Semak tarikh
if ($tarikh_permohonan == '') {
    $error['tarikh_permohonan'] = 'Sila isi tarikh permohonan';
} else {
    $tarikh = DateTime::createFromFormat('!Y-m-d', $tarikh_permohonan);

    if (!$tarikh || $tarikh->format('Y-m-d') !== $tarikh_permohonan) {
        $error['tarikh_permohonan'] = 'Tarikh permohonan tidak sah';
    }
}

// Semak sebab permohonan
if ($sebab_permohonan == '') {
    $error['sebab_permohonan'] = 'Sila isi sebab permohonan';
}

// Jika ada error

if (!empty($error)) {
    $_SESSION['error'] = $error;
    $_SESSION['old_data'] = $data;
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO permohonan
        (id, nama_penuh, no_kp, emel, tarikh_permohonan, sebab_permohonan)
        VALUES (1, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        nama_penuh = VALUES(nama_penuh),
        no_kp = VALUES(no_kp),
        emel = VALUES(emel),
        tarikh_permohonan = VALUES(tarikh_permohonan),
        sebab_permohonan = VALUES(sebab_permohonan)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssss",
    $nama_penuh,
    $no_kp,
    $emel,
    $tarikh_permohonan,
    $sebab_permohonan
);

$stmt->execute();

$stmt->close();
$conn->close();

// Jika semua lengkap
$_SESSION['session_data'] = $data;

setcookie('permohonan', json_encode($data), time() + 300, '/');

header("Location: index.php?paparan=session");
exit();

?>
