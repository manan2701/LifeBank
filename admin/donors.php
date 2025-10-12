<?php
session_start();
require_once '../config/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Handle donor status updates
if (isset($_POST['action']) && isset($_POST['donor_id'])) {
    $donorId = $_POST['donor_id'];
    
    if ($_POST['action'] === 'deactivate') {
        $stmt = $dbh->prepare("UPDATE donors SET donation_status = 'inactive' WHERE donor_id = ?");
        $stmt->execute([$donorId]);
    } elseif ($_POST['action'] === 'activate') {
        // Check eligibility based on last donation date
        $stmt = $dbh->prepare("SELECT last_donation_date FROM donors WHERE donor_id = ?");
        $stmt->execute([$donorId]);
        $donor = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($donor['last_donation_date']) {
            $last_donation = strtotime($donor['last_donation_date']);
            $three_months_ago = strtotime('-3 months');
            
            if ($last_donation > $three_months_ago) {
                $next_eligible_date = date('Y-m-d', strtotime('+3 months', $last_donation));
                $_SESSION['activation_error'] = "This donor cannot be activated until " . date('M d, Y', strtotime($next_eligible_date));
                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }
        
        $stmt = $dbh->prepare("UPDATE donors SET donation_status = 'active' WHERE donor_id = ?");
        $stmt->execute([$donorId]);
    }
}

// Fetch all donors with their user information and donation history
$stmt = $dbh->prepare("
    SELECT 
        d.*,
        u.full_name,
        u.email,
        u.phone,
        u.address,
        TIMESTAMPDIFF(YEAR, u.dob, CURDATE()) as age,
        (SELECT COUNT(*) FROM donations WHERE donor_id = d.donor_id) as total_donations,
        (SELECT SUM(quantity_ml) FROM donations WHERE donor_id = d.donor_id) as total_quantity
    FROM donors d
    JOIN users u ON d.user_id = u.id
    ORDER BY d.donation_status DESC, d.last_donation_date DESC
");
$stmt->execute();
$donors = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="admin-container">
    <?php if (isset($_SESSION['activation_error'])): ?>
    <div class="alert alert-warning alert-dismissible">
        <i class="fas fa-exclamation-circle"></i>
        <?php 
        echo $_SESSION['activation_error'];
        unset($_SESSION['activation_error']);
        ?>
        <button type="button" class="close-alert">&times;</button>
    </div>
    <?php endif; ?>

    <div class="page-header">
        <h1><i class="fas fa-user-shield"></i> Manage Donors</h1>
        <div class="search-box">
            <label for="userSearch">Search Email:</label>
            <input type="text" id="donorSearch" placeholder="Search donors...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table" id="donorsTable">
            <thead>
                <tr>
                    <th onclick="sortTable(0)">ID <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(1)">Name <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(2)">Blood Group <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(3)">Age <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(4)">Contact <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(5)">Total Donations <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(6)">Last Donation <span class="sort-arrow"></span></th>
                    <th onclick="sortTable(7)">Status <span class="sort-arrow"></span></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donors as $donor): ?>
                <tr>
                    <td><?php echo htmlspecialchars($donor['donor_id']); ?></td>
                    <td><?php echo htmlspecialchars($donor['full_name']); ?></td>
                    <td>
                        <span class="blood-group"><?php echo htmlspecialchars($donor['blood_group']); ?></span>
                    </td>
                    <td><?php echo htmlspecialchars($donor['age']); ?> years</td>
                    <td>
                        <span class="contact-info">
                            <i class="fas fa-phone"></i> <?php echo htmlspecialchars($donor['phone']); ?><br>
                            <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($donor['email']); ?>
                        </span>
                    </td>
                    <td>
                        <div class="donation-stats">
                            <span class="donation-count"><?php echo htmlspecialchars($donor['total_donations']); ?></span>
                            <?php if ($donor['total_quantity']): ?>
                                <small>(<?php echo htmlspecialchars($donor['total_quantity']); ?> ml)</small>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <?php if ($donor['last_donation_date']): ?>
                            <?php echo date('M d, Y', strtotime($donor['last_donation_date'])); ?>
                        <?php else: ?>
                            No donations yet
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-<?php echo $donor['donation_status'] === 'active' ? 'success' : 'danger'; ?>">
                            <?php echo ucfirst($donor['donation_status']); ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="donor_id" value="<?php echo $donor['donor_id']; ?>">
                                <?php if ($donor['donation_status'] === 'active'): ?>
                                    <button type="submit" name="action" value="deactivate" class="btn btn-danger btn-sm" 
                                            onclick="return confirm('Are you sure you want to deactivate this donor?')">
                                        <i class="fas fa-user-times"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="action" value="activate" class="btn btn-success btn-sm">
                                        <i class="fas fa-user-check"></i>
                                    </button>
                                <?php endif; ?>
                            </form>
                            <button class="btn btn-info btn-sm view-details" 
                                    data-id="<?php echo $donor['donor_id']; ?>"
                                    onclick="showDonorDetails(this)"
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

<!-- Donor Details Modal -->
<div id="donorModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Donor Details</h3>
        <div id="donorDetails"></div>
    </div>
</div>

<style>

</style>

<script>
document.getElementById('donorSearch').addEventListener('keyup', function() {
    let search = this.value.toLowerCase();
    let rows = document.querySelectorAll('.admin-table tbody tr');
    
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(search) ? '' : 'none';
    });
});

// Close alert functionality with animation
document.querySelectorAll('.close-alert').forEach(button => {
    button.addEventListener('click', function() {
        const alert = this.closest('.alert');
        alert.style.animation = 'slideOut 0.3s ease-out forwards';
        setTimeout(() => {
            alert.style.display = 'none';
        }, 300);
    });
});

// Auto dismiss alerts after 5 seconds
document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
        if (alert) {
            alert.style.animation = 'slideOut 0.3s ease-out forwards';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 300);
        }
    }, 5000);
});

// Modal functionality
let modal = document.getElementById('donorModal');
let span = document.getElementsByClassName('close')[0];

function showDonorDetails(button) {
    let donorId = button.getAttribute('data-id');
    let row = button.closest('tr');
    
    let details = {
        'Full Name': row.cells[1].textContent,
        'Blood Group': row.cells[2].textContent,
        'Age': row.cells[3].textContent,
        'Contact': row.cells[4].textContent,
        'Total Donations': row.cells[5].textContent,
        'Last Donation': row.cells[6].textContent,
        'Status': row.cells[7].textContent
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

function sortTable(n) {
    var table = document.getElementById("donorsTable");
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
    var table = document.getElementById("donorsTable");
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