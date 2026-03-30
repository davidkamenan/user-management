<?php
$conn = new mysqli("localhost", "root", "", "user_management");

if($conn->connect_error) {
    die("Erreur de connexion")
}
?>