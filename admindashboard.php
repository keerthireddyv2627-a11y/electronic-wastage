<?php include 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin') header("Location: login.php");

// Update request status
if(isset($_GET['update_status'])){
    $id = $_GET['id'];
    $status = $_GET['status'];
    $conn->query("UPDATE recycle_requests SET status='$status' WHERE id=$id");
    header("Location: admindashboard.php");
}

$all_requests = $conn->query("SELECT r.*, u.name as user_name FROM recycle_requests r JOIN users u ON r.user_id=u.id ORDER BY r.created_at DESC");
$users = $conn->query("SELECT * FROM users WHERE role='user'");
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include 'nav.php'; ?>
<div class="dashboard">
    <h2>Admin Panel - EcoWaste</h2>
    <h3>All Recycle Requests</h3>
    <table border="1">
        <tr><th>User</th><th>Waste Type</th><th>Weight</th><th>Pickup Date</th><th>Status</th><th>Action</th></tr>
        <?php while($req = $all_requests->fetch_assoc()): ?>
        <tr>
            <td><?php echo $req['user_name']; ?></td>
            <td><?php echo $req['waste_type']; ?></td>
            <td><?php echo $req['weight_kg']; ?></td>
            <td><?php echo $req['pickup_date']; ?></td>
            <td><?php echo $req['status']; ?></td>
            <td>
                <a href="?update_status=1&id=<?php echo $req['id']; ?>&status=approved">✅ Approve</a> |
                <a href="?update_status=1&id=<?php echo $req['id']; ?>&status=completed">✔️ Complete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <h3>Registered Users</h3>
    <ul>
    <?php while($u = $users->fetch_assoc()): ?>
        <li><?php echo $u['name'] . " - " . $u['email']; ?></li>
    <?php endwhile; ?>
    </ul>
</div>
<?php include 'footer.php'; ?>
</body>
</html>