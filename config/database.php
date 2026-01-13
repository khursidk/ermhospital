<?php
session_start();

 define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hightech');

 $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

 if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

 function clean_input($data) {
    global $conn;
    return htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($conn, $data))));
}

 function redirect($url) {
    header("Location: " . $url);
    exit();
}

 function is_logged_in() {
    return isset($_SESSION['user_id']);
}
?>