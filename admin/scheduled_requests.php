<?php
session_start();
require_once '../config/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
// Fetch all scheduled donation requests with donor info
$stmt = $dbh->prepare("
    SELECT ds.*, u.full_name, u.email, u.phone
    FROM donation_schedule ds
    JOIN users u ON ds.user_id = u.id
    ORDER BY ds.scheduled_date DESC, ds.scheduled_time DESC
");
$stmt->execute();
$scheduled_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="admin-container">
    <div class="page-header">
        <h1><i class="fas fa-calendar-check"></i> Scheduled Donation Requests</h1>
        <div class="search-box">
            <label for="userSearch">Search Email:</label>
            <input type="text" id="scheduleSearch" placeholder="Search scheduled requests...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table" id="scheduledTable">
            <thead>
                <tr>
                    <th onclick="sortTable(0)">ID <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(1)">Donor Name <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(2)">Contact <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(3)">Scheduled Date <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(4)">Time <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(5)">Location <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(6)">Status <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(6)">Mark<span class="sort-arrow"></span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($scheduled_requests as $req): ?>
                <tr>
                    <td><?php echo htmlspecialchars($req['id']); ?></td>
                    <td><?php echo htmlspecialchars($req['full_name']); ?></td>
                    <td>
                        <span class="contact-info">
                            <i class="fas fa-phone"></i> <?php echo htmlspecialchars($req['phone']); ?><br>
                            <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($req['email']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($req['scheduled_date'])); ?></td>
                    <td><?php echo date('h:i A', strtotime($req['scheduled_time'])); ?></td>
                    <td><?php echo htmlspecialchars($req['location']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $req['status']; ?>">
                            <?php echo ucfirst($req['status']); ?>
                        </span>
                    </td>
                    <td> <?php if ($req['status'] !== 'completed' && $req['status'] !== 'cancelled'): ?>
                            <button class="mark-btn btn btn-info btn-sm" data-id="<?php echo $req['id']; ?>" data-status="completed"><i class="fas fa-check"></i></button>
                            <button class="mark-btn btn btn-info btn-sm" data-id="<?php echo $req['id']; ?>" data-status="cancelled"><i class="fas fa-times"></i></button>
                        <?php endif; ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($scheduled_requests)): ?>
                <tr>
                    <td colspan="7" style="text-align:center;">No scheduled donation requests found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('scheduleSearch').addEventListener('keyup', function() {
    let search = this.value.toLowerCase();
    let rows = document.querySelectorAll('#scheduledTable tbody tr');
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(search) ? '' : 'none';
    });
});

document.querySelectorAll('.mark-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const status = this.getAttribute('data-status');
        if (!confirm(`Are you sure you want to mark this request as ${status}?`)) return;
        fetch('update_schedule_status.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `id=${id}&status=${status}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Update status badge and remove buttons
                const row = this.closest('tr');
                const statusCell = row.querySelector('td:last-child');
                statusCell.innerHTML = `<span class="badge badge-${status}">${status.charAt(0).toUpperCase() + status.slice(1)}</span>`;
            } else {
                alert('Failed to update status.');
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
