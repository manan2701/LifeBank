<div id="profile" class="profile-section active">
            <?php if ($user['donor_id']): ?>
            <div class="profile-stats">
                <div class="stat-card">
                    <h3>Total Donations</h3>
                    <p class="stat-number"><?php echo count($donations); ?></p>
                    <p class="stat-label">Times Donated</p>
                </div>
                <div class="stat-card">
                    <h3>Total Units</h3>
                    <p class="stat-number"><?php echo $total_units; ?></p>
                    <p class="stat-label">Units of Blood</p>
                </div>
                <div class="stat-card">
                    <h3>Next Eligible Date</h3>
                    <p><?php 
                        if ($user['last_donation_date']) {
                            $last_donation = strtotime($user['last_donation_date']);
                            $next_eligible = date('M d, Y', strtotime('+3 months', $last_donation));
                            echo $next_eligible;
                        } else {
                            echo 'Eligible now';
                        }
                    ?></p>
                    <p class="stat-label">For Next Donation</p>
                </div>
            </div>
            <?php endif; ?>

            <div class="profile-details-section">
                <h3><i class="fas fa-user-circle"></i> Personal Information</h3>
                <div class="details-grid">
                    <div class="detail-item">
                        <span class="detail-label">Full Name</span>
                        <span class="detail-value"><?php echo htmlspecialchars($user['full_name']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Email</span>
                        <span class="detail-value"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Phone</span>
                        <span class="detail-value"><?php echo htmlspecialchars($user['phone']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Address</span>
                        <span class="detail-value"><?php echo htmlspecialchars($user['address']); ?></span>
                    </div>
                    <?php if ($user['donor_id']): ?>
                        <div class="detail-item">
                            <span class="detail-label">Blood Group</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user['blood_group']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Age</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user['age']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Weight</span>
                            <span class="detail-value"><?php echo htmlspecialchars($user['weight']); ?> kg</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Donor Status</span>
                            <span class="detail-value status-badge status-<?php echo strtolower($user['donation_status']); ?>">
                                <?php echo htmlspecialchars(ucfirst($user['donation_status'])); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>