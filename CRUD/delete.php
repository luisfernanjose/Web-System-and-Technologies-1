<?php
include 'db.php';

$id = isset($_GET['id']) ? mysqli_real_escape_string($mysqli, $_GET['id']) : '';

if(!empty($id)) {
    $delete_sql = "DELETE FROM User WHERE user_ID = '$id'";
    mysqli_query($mysqli, $delete_sql);
}

header("Location: index.php");
exit();
?>