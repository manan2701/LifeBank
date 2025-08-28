<div id="requests" class="profile-section">
            <h3><i class="fas fa-hand-holding-medical"></i> Blood Requests</h3>
            <div class="section-header">
                <div class="section-actions">
                    <a href="request_blood.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> New Blood Request
                    </a>
                </div>
            </div>
            
            <?php
            // Fetch user's blood requests
            $stmt = $dbh->prepare("
                SELECT * FROM blood_requests 
                WHERE user_id = ? 
                ORDER BY requested_at DESC
            ");
            $stmt->execute([$_SESSION['user_id']]);
            $blood_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (!empty($blood_requests)): ?>
                <table class="donation-table">
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Blood Group</th>
                            <th>Units</th>
                            <th>Status</th>
                            <th>Requested Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($blood_requests as $request): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($request['your_name']); ?></td>
                                <td><?php echo htmlspecialchars($request['blood_group']); ?></td>
                                <td><?php echo htmlspecialchars($request['units_needed']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                                        <?php echo ucfirst($request['status']); ?>
                                    </span>
                                    <?php if ($request['status'] === 'approved' && !$request['is_collected']): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                            <button type="submit" name="action" value="collect" class="collect-button">
                                                <i class="fas fa-hand-holding-medical"></i> Collect
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($request['requested_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p class="empty-state-message">No blood requests found.</p>
                    <p class="empty-state-description">Click the button above to make a new blood request.</p>
                </div>
            <?php endif; ?>
        </div>