<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$hostname = "localhost";
$username = "root";
$password = "";
$database = "banketam_net";

$conn = mysqli_connect($hostname, $username, $password, $database);

if (!$conn) {
    die("Ошибка подключения: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

if (!function_exists('get_db')) {
    function get_db() {
        global $conn;
        return $conn;
    }
}

if (!function_exists('avtoriz')) {
    function avtoriz($log, $pas) {
        $conn = get_db();
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE login = ?");
        mysqli_stmt_bind_param($stmt, "s", $log);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {
            if ($user['password'] === $pas || password_verify($pas, $user['password'])) {
                return $user;
            }
        }
        return false;
    }
}

if (!function_exists('format_date')) {
    function format_date($date) {
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        if ($dt) {
            return $dt->format('d.m.Y');
        }
        return $date;
    }
}
?>
