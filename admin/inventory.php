<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';
include 'includes/header.php';

global $dbh;

// Handle update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['blood_group'], $_POST['stock_units'])) {
    $bg = $_POST['blood_group'];
    $units = (int)$_POST['stock_units'];
    $update = $dbh->prepare("UPDATE inventory SET stock_units = ? WHERE blood_group = ?");
    $update->execute([$units, $bg]);
    echo '<div class="alert alert-success">Inventory updated for ' . htmlspecialchars($bg) . '.</div>';
}

// Fetch inventory table
$sql = "SELECT blood_group, stock_units FROM inventory ORDER BY blood_group";
$stmt = $dbh->prepare($sql);
$stmt->execute();
$inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin-container">
<div class="page-header">
        <h1><i class="fas fa-users"></i> Manage Users</h1>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Blood Group</th>
                    <th>Stock Units</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($inventory): ?>
                    <?php foreach ($inventory as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['blood_group']); ?></td>
                            <td><?php echo (int)$row['stock_units']; ?></td>
                            <td>
                                <form method="post" style="display:inline-flex; gap:4px; align-items:center;">
                                    <input type="hidden" name="blood_group" value="<?php echo htmlspecialchars($row['blood_group']); ?>">
                                    <input type="number" name="stock_units" value="<?php echo (int)$row['stock_units']; ?>" min="0" style="width:70px;">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3">No inventory data available.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
