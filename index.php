
<?php
session_start();

$error = $_SESSION['error'] ?? [];

$paparan = $_GET['paparan'] ?? '';

if (isset($_SESSION['old_data'])) {

    $data = $_SESSION['old_data'];

} elseif ($paparan === 'cookies') {

    $data = json_decode($_COOKIE['permohonan'] ?? '', true) ?? [];

} elseif ($paparan === 'mysql') {

    $conn = new mysqli("localhost", "root", "", "db_permohonan");

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM permohonan WHERE id = 1";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        $data = [];
    }

    $conn->close();

} elseif ($paparan === 'session') {

    $data = $_SESSION['session_data'] ?? [];

} else {

    $data = [];

}

unset($_SESSION['error']);
unset($_SESSION['old_data']);

function old($name, $data) {
    return htmlspecialchars($data[$name] ?? '', ENT_QUOTES, 'UTF-8');
}

function errorMessage($name, $error) {
    if (isset($error[$name])) {
        return '<div class="text-danger small mt-1">'
             . htmlspecialchars($error[$name], ENT_QUOTES, 'UTF-8')
             . '</div>';
    }

    return '';
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-end gap-2 mb-4">

    <form action="index.php" method="GET">
        <button type="submit" name="paparan"
                value="session" class="btn btn-primary">
            Session
        </button>
    </form>

    <form action="index.php" method="GET">
    <button type="submit" name="paparan"
            value="cookies" class="btn btn-primary">
        Cookies
    </button>
    </form>

   <form action="index.php" method="GET">
    <button type="submit" name="paparan"
            value="mysql" class="btn btn-primary">
        MySQL
    </button>
   </form>

    </div>

    <h2 class="text-center mb-4">BORANG PERMOHONAN</h2>

    <h5 class="mb-3">
        Permohonan Balik Rumah Di Hari Cuti
    </h5>

    <form action="proses.php" method="POST">

        <!-- Nama Penuh -->
        <div class="mb-3">

            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="nama_penuh"
                   class="form-control <?= isset($error['nama_penuh']) ? 'is-invalid' : '' ?>"
                   value="<?= old('nama_penuh', $data) ?>">

            <?= errorMessage('nama_penuh', $error) ?>

        </div>

        <!-- Nombor Kad Pengenalan -->
        <div class="mb-3">

            <label class="form-label">
                Nombor Kad Pengenalan
                <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="no_kp"
                   class="form-control <?= isset($error['no_kp']) ? 'is-invalid' : '' ?>"
                   value="<?= old('no_kp', $data) ?>">

            <?= errorMessage('no_kp', $error) ?>

        </div>

        <!-- E-mel -->
        <div class="mb-3">

            <label class="form-label">
                Alamat E-mel <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="emel"
                   class="form-control <?= isset($error['emel']) ? 'is-invalid' : '' ?>"
                   value="<?= old('emel', $data) ?>">

            <?= errorMessage('emel', $error) ?>

        </div>

        <!-- Tarikh -->
        <div class="mb-3">

            <label class="form-label">
                Tarikh Permohonan
                <span class="text-danger">*</span>
            </label>

            <input type="date"
                   name="tarikh_permohonan"
                   class="form-control <?= isset($error['tarikh_permohonan']) ? 'is-invalid' : '' ?>"
                   value="<?= old('tarikh_permohonan', $data) ?>">

            <?= errorMessage('tarikh_permohonan', $error) ?>

        </div>

        <!-- Sebab Permohonan -->
        <div class="mb-3">

            <label class="form-label">
                Sebab Permohonan
                <span class="text-danger">*</span>
            </label>

            <textarea name="sebab_permohonan"
                      class="form-control <?= isset($error['sebab_permohonan']) ? 'is-invalid' : '' ?>"
                      rows="4"><?= old('sebab_permohonan', $data) ?></textarea>

            <?= errorMessage('sebab_permohonan', $error) ?>

        </div>

        <button type="submit" class="btn btn-success w-100">
            Submit
        </button>

    </form>

</div>

</body>
</html>
