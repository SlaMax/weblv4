<?php
$con = mysqli_connect("localhost", "root", "", "lv4_vjezba-web");

if (!$con) {
    die("Povezivanje nije uspjelo: " . mysqli_connect_error());
}
?>