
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
require 'borang.view.php';
?>

