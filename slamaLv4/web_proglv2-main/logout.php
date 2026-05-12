<?php
session_start(); // Prvo moramo pristupiti postojećoj sesiji

// 1. Uništavamo sve varijable sesije
$_SESSION = array();

// 2. Ako želite biti potpuno temeljiti, obrišite i cookie sesije
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Konačno, uništavamo sesiju
session_destroy();

// 4. Preusmjeravamo korisnika na početnu stranicu (index.php)
header("Location: index.php");
exit();
?>