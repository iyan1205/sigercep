<?php

$host = "localhost";
$user = "root";
$database = "sigercep_db";
$password = "!Hamori24$";

$koneksi = new mysqli($host, $user, $password, $database);

if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}