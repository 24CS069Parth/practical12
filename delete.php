<?php
include 'db_connect.php';
if (!isset($_GET['id'])) exit("ID not specified");
$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM events WHERE id=$id");
header("Location: index.php");
exit();
?>
