<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM guests WHERE guest_id=$id");
header("Location: guests.php");
