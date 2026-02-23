<?php
include "config.php";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $username=$_POST['username'];
    $password=md5($_POST['password']);
    $res=$conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");
    if($res->num_rows>0){
        $user=$res->fetch_assoc();
        $_SESSION['user_id']=$user['id'];
        $_SESSION['role']=$user['role'];
        $_SESSION['name']=$user['name'];
        header("Location:index.php");exit;
    } else { $error="Invalid credentials"; }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<div class="card" style="max-width:400px;margin:auto;margin-top:100px;">
<h2>Library Login</h2>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</div>
</div>
</body>
</html>