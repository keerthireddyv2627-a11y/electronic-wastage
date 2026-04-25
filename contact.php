<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Contact Us</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
    <h2>Contact EcoWaste</h2>
    <p>Email: support@ecowaste.com | Phone: +1-800-RECYCLE</p>
    <form method="post">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="msg" placeholder="Message"></textarea>
        <button type="submit" name="send">Send</button>
    </form>
    <?php if(isset($_POST['send'])) echo "<p>Thanks! We'll reply soon.</p>"; ?>
</div>
<?php include 'footer.php'; ?>
</body>
</html>