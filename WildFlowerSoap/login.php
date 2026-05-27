<?php
session_start();
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // username and password sent from form 
    $myusername = trim($_POST['username']);
    $mypassword = $_POST['password']; 
    
    $stmt = mysqli_prepare($db, "SELECT id, active FROM admin WHERE username = ? and password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $myusername, $mypassword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $count = mysqli_num_rows($result);
    // If result matched $myusername and $mypassword, table row must be 1 row
    if($count == 1) {
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $active = $row['active'];
        
        $_SESSION['myusername'] = $myusername;
        $_SESSION['login_user'] = $myusername;
        header("location: welcome.php");
    }else {
        $error = "Your Login Name or Password is invalid";
    }
}
?>