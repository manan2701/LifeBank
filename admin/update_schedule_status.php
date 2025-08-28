<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$status = isset($_POST['status']) ? $_POST['status'] : '';

if ($id && in_array($status, ['completed', 'cancelled'])) {
    // If marking as completed, increase inventory and insert into donations table
    if ($status === 'completed') {
        // Get donor's user_id, donor_id, blood group, and scheduled_date from the schedule
        $stmt = $dbh->prepare("SELECT ds.user_id, ds.scheduled_date, d.donor_id, d.blood_group FROM donation_schedule ds JOIN donors d ON ds.user_id = d.user_id WHERE ds.id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && $row['blood_group'] && $row['donor_id']) {
            // Insert into donations table (default 450ml)
            $insertDonation = $dbh->prepare("INSERT INTO donations (donor_id, donation_date, blood_group, quantity_ml) VALUES (?, CURDATE(), ?, 450)");
            $insertDonation->execute([$row['donor_id'], $row['blood_group']]);
            // Increase inventory
            $updateInv = $dbh->prepare("UPDATE inventory SET stock_units = stock_units + 1 WHERE blood_group = ?");
            $updateInv->execute([$row['blood_group']]);
            // Update donor's last donation date to the scheduled date
            $updateDonor = $dbh->prepare("UPDATE donors SET last_donation_date = ? WHERE donor_id = ?");
            $updateDonor->execute([$row['scheduled_date'], $row['donor_id']]);
        }
    }
    $stmt = $dbh->prepare("UPDATE donation_schedule SET status = ? WHERE id = ?");
    $success = $stmt->execute([$status, $id]);
    echo json_encode(['success' => $success]);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
}