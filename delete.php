<?php
include ("connection.php");


$info = intval($_GET['ID']);
$stmt = $conn->prepare('DELETE FROM userinfo WHERE id = ?');
$stmt->bind_param('i', $info);
$data = $stmt->execute();
$stmt->close();

if($data){
    echo "deleted";
}
else{
    echo "failed";
}


?>
