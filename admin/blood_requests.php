<?php
session_start();
require_once '../config/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Handle request status updates
if (isset($_POST['action']) && isset($_POST['request_id'])) {
    $requestId = $_POST['request_id'];
    $action = $_POST['action'];
    $validStatuses = ['approved', 'rejected', 'fulfilled'];
    
    if (in_array($action, $validStatuses)) {
        // If fulfilling, decrease inventory for the requested blood group
        if ($action === 'fulfilled') {
            $stmt = $dbh->prepare("SELECT blood_group, units_needed FROM blood_requests WHERE id = ?");
            $stmt->execute([$requestId]);
            $req = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($req && $req['blood_group']) {
                $updateInv = $dbh->prepare("UPDATE inventory SET stock_units = GREATEST(stock_units - ?, 0) WHERE blood_group = ?");
                $updateInv->execute([$req['units_needed'], $req['blood_group']]);
            }
        }
        $stmt = $dbh->prepare("UPDATE blood_requests SET status = ? WHERE id = ?");
        $stmt->execute([$action, $requestId]);
    }
}

// Fetch all blood requests with user information
$stmt = $dbh->prepare("
    SELECT br.*, u.full_name as requester_name, u.phone, u.email
    FROM blood_requests br
    JOIN users u ON br.user_id = u.id
    ORDER BY br.requested_at DESC
");
$stmt->execute();
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="admin-container">
    <div class="page-header">
        <h1><i class="fas fa-hand-holding-medical"></i> Blood Requests</h1>
        <div class="search-box">
            <label for="userSearch">Search Email:</label>
            <input type="text" id="requestSearch" placeholder="Search requests...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table" id="requestsTable">
            <thead>
                <tr>
                    <th onclick="sortTable(0)">ID <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(1)">Patient Name <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(2)">Relation <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(3)">Blood Group <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(4)">Units <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(5)">Requester <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(6)">Contact <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(7)">Status <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(8)">Requested At <span class="sort-arrow"></span></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                <tr>
                    <td><?php echo htmlspecialchars($request['id']); ?></td>
                    <td><?php echo htmlspecialchars($request['your_name']); ?></td>
                    <td><?php echo htmlspecialchars(ucfirst($request['relation'])); ?></td>
                    <td><span class="blood-group"><?php echo htmlspecialchars($request['blood_group']); ?></span></td>
                    <td><?php echo htmlspecialchars($request['units_needed']); ?></td>
                    <td><?php echo htmlspecialchars($request['requester_name']); ?></td>
                    <td>
                        <span class="contact-info">
                            <i class="fas fa-phone"></i> <?php echo htmlspecialchars($request['phone']); ?><br>
                            <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($request['email']); ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-<?php echo $request['status']; ?>">
                            <?php echo ucfirst($request['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y H:i', strtotime($request['requested_at'])); ?></td>
                    <td>
                        <div class="action-buttons">
                            <?php if ($request['status'] === 'pending'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                    <button type="submit" name="action" value="approved" class="btn btn-success btn-sm" 
                                            title="Approve Request">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button type="submit" name="action" value="rejected" class="btn btn-danger btn-sm"
                                            title="Reject Request" 
                                            onclick="return confirm('Are you sure you want to reject this request?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            <?php elseif ($request['status'] === 'approved'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                    <?php if ($request['is_collected']): ?>
                                        <button type="submit" name="action" value="fulfilled" class="btn btn-primary btn-sm"
                                                title="Mark as Fulfilled">
                                            <i class="fas fa-check-double fulfill-icon"></i>
                                        </button>
                                    <?php endif; ?>
                                </form>
                            <?php endif; ?>
                            <button class="btn btn-info btn-sm view-details" 
                                    data-id="<?php echo $request['id']; ?>"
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
</div>

<!-- Request Details Modal -->
<div id="requestModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Request Details</h3>
        <div id="requestDetails"></div>
    </div>
</div>



<script>
document.getElementById('requestSearch').addEventListener('keyup', function() {
    let search = this.value.toLowerCase();
    let rows = document.querySelectorAll('.admin-table tbody tr');
    
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(search) ? '' : 'none';
    });
});

// Modal functionality
let modal = document.getElementById('requestModal');
let span = document.getElementsByClassName('close')[0];
let requestDetails = document.getElementById('requestDetails');

document.querySelectorAll('.view-details').forEach(button => {
    button.addEventListener('click', function() {
        let requestId = this.getAttribute('data-id');
        let row = this.closest('tr');
        
        let details = {
            'Patient Name': row.cells[1].textContent,
            'Relation': row.cells[2].textContent,
            'Blood Group': row.cells[3].textContent,
            'Units Needed': row.cells[4].textContent,
            'Requester': row.cells[5].textContent,
            'Contact': row.cells[6].textContent,
            'Status': row.cells[7].textContent,
            'Requested At': row.cells[8].textContent,
            'Additional Message': '<?php echo addslashes($request['message']); ?>'
        };
        
        let detailsHtml = '<div class="request-details">';
        for (let [key, value] of Object.entries(details)) {
            detailsHtml += `<div class="detail-item">
                <strong>${key}:</strong>
                <span>${value}</span>
            </div>`;
        }
        detailsHtml += '</div>';
        
        requestDetails.innerHTML = detailsHtml;
        modal.style.display = 'block';
    });
});

span.onclick = function() {
    modal.style.display = 'none';
}

window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

function sortTable(n) {
    var table = document.getElementById("requestsTable");
    var rows = Array.from(table.rows).slice(1); // skip header
    var switching = true;
    var dir = "desc";
    var switchcount = 0;
    while (switching) {
        switching = false;
        for (var i = 0; i < rows.length - 1; i++) {
            var shouldSwitch = false;
            var x = rows[i].getElementsByTagName("TD")[n];
            var y = rows[i + 1].getElementsByTagName("TD")[n];
            if (dir == "asc") {
                if (x.textContent.toLowerCase() > y.textContent.toLowerCase()) {
                    shouldSwitch = true;
                    break;
                }
            } else if (dir == "desc") {
                if (x.textContent.toLowerCase() < y.textContent.toLowerCase()) {
                    shouldSwitch = true;
                    break;
                }
            }
        }
        if (shouldSwitch) {
            rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
            switching = true;
            switchcount++;
        } else {
            if (switchcount == 0 && dir == "desc") {
                dir = "asc";
                switching = true;
            }
        }
    }
    updateRowBackgrounds();
}

function updateRowBackgrounds() {
    var table = document.getElementById("requestsTable");
    var rows = Array.from(table.rows).slice(1);
    rows.forEach(function(row, idx) {
        row.style.background = idx % 2 === 1 ? "#f1f5f9" : "#fff";
    });
}

document.addEventListener('DOMContentLoaded', function() {
    updateRowBackgrounds();
});
</script>

<?php include 'includes/footer.php'; ?>