<?php include 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='user') header("Location: login.php");
$user_id = $_SESSION['user_id'];

// Handle new recycle request
if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST['request_recycle'])){
    $waste = $_POST['waste_type'];
    $weight = $_POST['weight'];
    $date = $_POST['pickup_date'];
    $conn->query("INSERT INTO recycle_requests (user_id, waste_type, weight_kg, pickup_date) VALUES ($user_id, '$waste', $weight, '$date')");
    echo "<script>alert('Request submitted!');</script>";
}
$requests = $conn->query("SELECT * FROM recycle_requests WHERE user_id=$user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head><title>User Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include 'nav.php'; ?>
<div class="dashboard">
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?></h2>
    <h3>Request New Pickup</h3>
    <form method="post">
        <input name="waste_type" placeholder="Waste type (e-waste, plastic, metal)" required>
        <input name="weight" type="number" step="0.01" placeholder="Weight (kg)">
        <input name="pickup_date" type="date" required>
        <button type="submit" name="request_recycle">Submit Request</button>
    </form>
    <h3>Your Recycling History</h3>
    <table border="1">
        <tr><th>Type</th><th>Weight (kg)</th><th>Pickup Date</th><th>Status</th></tr>
        <?php while($row = $requests->fetch_assoc()): ?>
        <tr><td><?php echo $row['waste_type']; ?></td><td><?php echo $row['weight_kg']; ?></td><td><?php echo $row['pickup_date']; ?></td><td><?php echo $row['status']; ?></td></tr>
        <?php endwhile; ?>
    </table>
</div>
<?php include 'footer.php'; ?>
</body>
</html>