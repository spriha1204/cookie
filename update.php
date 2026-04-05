<?php
include("connection.php");

  $INFO = intval($_GET['ID']);
  $stmt = $conn->prepare('SELECT * FROM userinfo WHERE id = ?');
  $stmt->bind_param('i', $INFO);
  $stmt->execute();
  $result = $stmt->get_result();
  $data = $result->fetch_assoc();
  $stmt->close();





?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRATION</title>
    <link href="register.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <form action="" method="POST">
        <h3><b>UPDATION FORM</b></h3>
  <div class="mb-3">
    <label for="inputfname" class="form-label">First Name</label>
    <input type="fname" value="<?php echo $data['firstname'];?>" class="form-control" id="first" name="fname" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="inputlname" class="form-label">Last Name</label>
    <input type="lname" value="<?php echo $data['lname'];   ?>" class="form-control" id="last" name="lname">
  </div>
  <div class="mb-3">
    <label for="inputemail" class="form-label">Email Id</label>
    <input type="email" value="<?php echo $data['email'];   ?>" class="form-control" id="emailid" name="email">
  </div>
  <div class="mb-3">
    <label for="inputpassword" class="form-label">password</label>
    <input type="password" value="<?php echo $data['password'];   ?>" class="form-control" id="pass" name="password">
  </div>
  
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-primary" name="register">Submit</button>
</form>


    
</body>
</html>

<?php
if(isset($_POST['register'])){
  function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
  }
  $FNAME = sanitize_input($_POST['fname'] ?? '');
  $LNAME = sanitize_input($_POST['lname'] ?? '');
  $EMAIL = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
  $PASS = $_POST['password'] ?? '';

  // Always hash the password if a new one is entered
  $current_hashed = $data['password'];
  if (!empty($PASS)) {
    // If the password is already hashed, don't double-hash
    if (password_verify($PASS, $current_hashed)) {
      $PASS_HASH = $current_hashed;
    } else {
      $PASS_HASH = password_hash($PASS, PASSWORD_DEFAULT);
    }
  } else {
    $PASS_HASH = $current_hashed;
  }

  $stmt = $conn->prepare('UPDATE userinfo SET firstname=?, lname=?, email=?, password=? WHERE id=?');
  $stmt->bind_param('ssssi', $FNAME, $LNAME, $EMAIL, $PASS_HASH, $INFO);
  $RESULT = $stmt->execute();
  $stmt->close();

  if($RESULT){
    echo '<meta http-equiv="refresh" content="2; url=displayfetch.php">';
  } else {
    //echo "failed";
  }


}


?>