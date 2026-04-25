<?php include 'db.php';
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user';
    $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name','$email','$pass','$role')";
    if($conn->query($sql)){
        echo "<script>alert('Registration successful! Please login.'); window.location='login.php';</script>";
    } else echo "Error: " . $conn->error;
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include 'nav.php'; ?>
<div class="form-container">
    <h2>Create Account</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Register</button>
    </form>
</div>
<?php include 'footer.php'; ?>
</body>
</html>