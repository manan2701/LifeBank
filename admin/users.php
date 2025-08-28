<?php
session_start();
require_once '../config/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Handle user status updates
if (isset($_POST['action']) && isset($_POST['user_id'])) {
    $userId = $_POST['user_id'];

    if ($_POST['action'] === 'deactivate') {
        $stmt = $dbh->prepare("UPDATE users SET status = 'inactive' WHERE id = ?");
        $stmt->execute([$userId]);
    } elseif ($_POST['action'] === 'activate') {
        $stmt = $dbh->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        $stmt->execute([$userId]);
    }
}

// Fetch users with their donor status
$stmt = $dbh->prepare("
    SELECT u.*, 
           CASE WHEN d.user_id IS NOT NULL THEN 'Yes' ELSE 'No' END as is_donor,
           d.donation_status,
           COALESCE(u.status, 'active') as status
    FROM users u
    LEFT JOIN donors d ON u.id = d.user_id
    ORDER BY u.created_at DESC
");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="admin-container">
    <div class="page-header">
        <h1><i class="fas fa-users"></i> Manage Users</h1>
        <div class="search-box">
            <label for="userSearch">Search Email:</label>
            <input type="text" id="userSearch" placeholder="Search users...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table" id="usersTable">
            <thead>
                <tr>
                    <th onclick="sortTable(0)">ID <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(1)">Name <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(2)">Email <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(3)">Phone <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(4)">Donor Status <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(5)">Account Status <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(6)">Registration Date <span class="sort-arrow"></span></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['id']); ?></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                        <td>
                            <?php if ($user['is_donor'] === 'Yes'): ?>
                                <span class="badge badge-<?php echo $user['donation_status'] === 'active' ? 'success' : 'warning'; ?>">
                                    <?php echo $user['donation_status']; ?>
                                </span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Not a donor</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge badge-<?php echo $user['status'] === 'active' ? 'success' : 'danger'; ?>">
                                <?php echo ucfirst($user['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <div class="action-buttons">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <?php if ($user['status'] === 'active'): ?>
                                        <button type="submit" name="action" value="deactivate" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to deactivate this user?')">
                                            <i class="fas fa-user-times"></i>
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" name="action" value="activate" class="btn btn-success btn-sm">
                                            <i class="fas fa-user-check"></i>
                                        </button>
                                    <?php endif; ?>
                                </form>
                                <button class="btn btn-info btn-sm view-details"
                                    user-id="<?php echo $user['id']; ?>"
                                    onclick="showUserDetails(this)"
                                    title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div id="donorModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>Donor Details</h3>
            <div id="donorDetails"></div>
        </div>
    </div>
</div>

<script>
    let modal = document.getElementById('donorModal');
    let span = document.getElementsByClassName('close')[0];

    function showUserDetails(button) {
        let donorId = button.getAttribute('user-id');
        let row = button.closest('tr');

        let details = {
            'ID': row.cells[0].textContent,
            'Full Name': row.cells[1].textContent,
            'Email': row.cells[2].textContent,
            'Phone': row.cells[3].textContent,
            'Donor Status': row.cells[4].textContent,
            'Account Status': row.cells[5].textContent,
            'Registration Date': row.cells[6].textContent
        };

        let detailsHtml = '<div class="donor-details">';
        for (let [key, value] of Object.entries(details)) {
            detailsHtml += `<div class="detail-item">
            <strong>${key}:</strong>
            <span>${value}</span>
        </div>`;
        }
        detailsHtml += '</div>';

        document.getElementById('donorDetails').innerHTML = detailsHtml;
        modal.style.display = 'block';
    }

    span.onclick = function() {
        modal.style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }

    document.getElementById('userSearch').addEventListener('keyup', function() {
        let search = this.value.toLowerCase();
        let rows = document.querySelectorAll('.admin-table tbody tr');

        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(search) ? '' : 'none';
        });
    });
</script>

<?php include 'includes/footer.php'; ?>