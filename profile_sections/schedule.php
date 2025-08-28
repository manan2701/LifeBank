<div id="scheduled" class="profile-section">
    <h3><i class="fas fa-calendar-check"></i> Schedule Blood Donation</h3>
    <?php if (!empty($scheduled_donations)): ?>
        <div class="scheduled-appointments">
            <h4>Upcoming Appointments</h4>
            <table class="donation-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($scheduled_donations as $appointment): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($appointment['scheduled_date'])); ?></td>
                            <td><?php echo date('h:i A', strtotime($appointment['scheduled_time'])); ?></td>
                            <td><?php echo htmlspecialchars($appointment['location']); ?></td>
                            <td>
                                <button class="btn-icon view-appointment" data-id="<?php echo $appointment['id']; ?>" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn-icon cancel-appointment" data-id="<?php echo $appointment['id']; ?>" title="Cancel Appointment">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="schedule-new-donation">
        <h4>Schedule New Donation</h4>
        <div class="schedule-form-container">
            <a href="schedule_donation.php" class="btn btn-primary schedule-btn">
                <i class="fas fa-calendar-plus"></i> Schedule New Donation
            </a>
        </div>
    </div>
</div>
