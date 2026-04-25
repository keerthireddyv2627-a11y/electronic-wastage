<?php include 'db.php';
if(isset($_SESSION['user_id'])) header("Location: dashboard_redirect.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if($result->num_rows==1){
        $user = $result->fetch_assoc();
        if(password_verify($pass, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            if($user['role']=='admin') header("Location: admindashboard.php");
            else header("Location: userdashboard.php");
        } else $error = "Wrong password";
    } else $error = "User not found";
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include 'nav.php'; ?>
<div class="form-container">
    <h2>Login</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
</div>
<?php include 'footer.php'; ?>
</body>
</html>