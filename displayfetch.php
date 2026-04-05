<?php
session_start();
require_once 'connection.php';
// Check session or remember me
if (!isset($_SESSION['user'])) {
    if (isset($_COOKIE['rememberme'])) {
        $token = $_COOKIE['rememberme'];
        $stmt = $conn->prepare('SELECT firstname FROM userinfo WHERE remember_token = ?');
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($firstname);
            $stmt->fetch();
            $_SESSION['user'] = $firstname;
        } else {
            header('Location: login.php');
            exit();
        }
        $stmt->close();
    } else {
        header('Location: login.php');
        exit();
    }
}
?>
<table border=1 style=margin:auto;>
    <tr>
    <td>ID</td>    
    <td>Firstname</td>
    <td>lastname</td>
    <td>Email</td>
    <td>password</td>
    <td>operation</td>
</tr>


<?php 
include("connection.php"); 

$query="SELECT * FROM userinfo";
$data=mysqli_query($conn,$query);
$rownum=mysqli_num_rows($data);






if($data){
    //echo "sucess";
}
else{
    //echo "failed";
}

if($rownum!=0){
  


    while($rowdata=mysqli_fetch_assoc($data)){
           echo "<tr>"
              . "<td>".$rowdata['id']."</td>"
              . "<td>" . $rowdata['firstname'] . "</td>"
              . "<td>" . $rowdata['lname'] . "</td>"
              . "<td>" . $rowdata['email'] . "</td>"
              . "<td>" . $rowdata['password'] . "</td>"
              . "<td><a href='update.php?ID=".$rowdata['id']."'>update</a>
               <a href='delete.php?ID=".$rowdata['id']."'>delete</a></td>"
              . "</tr>";
    }

}













?>
</table>


