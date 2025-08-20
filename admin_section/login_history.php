<?php
require_once __DIR__ . '/../config/databaseConnector.php';
require_once __DIR__ . '/LoginRecord.php';

$loginRecord = new LoginRecord($conn);
$uniqueUsers = $loginRecord->getUniqueUsers();
$stats = $loginRecord->getUserStats();

// Handle user history request
$selectedUserId = null;
$userHistory = [];
$selectedUsername = '';

if (isset($_GET['view_history']) && is_numeric($_GET['view_history'])) {
    $selectedUserId = $_GET['view_history'];
    $userHistory = $loginRecord->getUserLoginHistory($selectedUserId);
    
    // Get username for the selected user
    foreach ($uniqueUsers as $user) {
        if ($user['user_id'] == $selectedUserId) {
            $selectedUsername = $user['username'];
            break;
        }
    }
}
?>
<link rel="stylesheet" href="../assets/css/customers.css">
<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    color: #03733F;
}

.stat-label {
    color: #666;
    font-size: 0.9rem;
    margin-top: 0.5rem;
}

.user-row {
    cursor: pointer;
    transition: background-color 0.2s;
}

.user-row:hover {
    background-color: #f8f9fa;
}

.view-more-btn {
    background: #03733F;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.9rem;
    text-decoration: none;
    display: inline-block;
}

.view-more-btn:hover {
    background: #035931;
    color: white;
    text-decoration: none;
}

.back-btn {
    background: #6c757d;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.9rem;
    text-decoration: none;
    display: inline-block;
    margin-bottom: 1rem;
}

.back-btn:hover {
    background: #5a6268;
    color: white;
    text-decoration: none;
}

.success-rate {
    font-size: 0.9rem;
    color: #666;
}

.success-rate .success {
    color: #03733F;
}

.success-rate .failed {
    color: #DC3545;
}

.history-section {
    margin-top: 2rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
}

.history-title {
    color: #03733F;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
</style>

<div class="dashboard-content">
    <h1>
        <ion-icon name="time-outline"></ion-icon>
        Login History
    </h1>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['unique_users'] ?? 0 ?></div>
            <div class="stat-label">Unique Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total_logins'] ?? 0 ?></div>
            <div class="stat-label">Total Logins</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['successful_logins'] ?? 0 ?></div>
            <div class="stat-label">Successful Logins</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['failed_logins'] ?? 0 ?></div>
            <div class="stat-label">Failed Logins</div>
        </div>
    </div>
    
    <?php if ($selectedUserId && !empty($userHistory)): ?>
        <!-- User History View -->
        <div class="history-section">
            <a href="?page=login_history" class="back-btn">
                <ion-icon name="arrow-back-outline"></ion-icon>
                Back to Summary
            </a>
            
            <h2 class="history-title">
                <ion-icon name="person-outline"></ion-icon>
                Login History - <?= htmlspecialchars($selectedUsername) ?>
            </h2>
            
            <div class="card menu-card">
                <div class="card-body menu-table-wrapper">
                    <table class="menu-table">
                        <thead>
                            <tr>
                                <th>Login Time</th>
                                <th>IP Address</th>
                                <th>Status</th>
                                <th>Username at Login</th>
                                <th>Role at Login</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($userHistory as $record): ?>
                                <tr>
                                    <td><?= htmlspecialchars($record['login_time']) ?></td>
                                    <td><?= htmlspecialchars($record['ip_address']) ?></td>
                                    <td>
                                        <?php if (strtolower($record['status']) === 'success'): ?>
                                            <span style="color: #03733F;">Success</span>
                                        <?php else: ?>
                                            <span style="color: #DC3545;">Failed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($record['username']) ?>
                                        <?php if (!empty($record['current_username']) && $record['current_username'] !== $record['username']): ?>
                                            <br><small>(Now: <?= htmlspecialchars($record['current_username']) ?>)</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($record['role']) ?>
                                        <?php if (!empty($record['current_role']) && $record['current_role'] !== $record['role']): ?>
                                            <br><small>(Now: <?= htmlspecialchars($record['current_role']) ?>)</small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- User Summary View -->
        <div class="card menu-card">
            <h2 class="card-title">User Login Summary</h2>
            <div class="card-body menu-table-wrapper">
                <table class="menu-table" id="loginHistoryTable">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Login Count</th>
                            <th>Success Rate</th>
                            <th>Last Login</th>
                            <th>First Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($uniqueUsers) > 0): ?>
                            <?php foreach ($uniqueUsers as $user): ?>
                                <tr class="user-row" data-user-id="<?= htmlspecialchars($user['user_id']) ?>">
                                    <td>
                                        <?= htmlspecialchars($user['username']) ?>
                                        <?php if (!empty($user['current_username']) && $user['current_username'] !== $user['username']): ?>
                                            <br><small>(Now: <?= htmlspecialchars($user['current_username']) ?>)</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($user['role']) ?>
                                        <?php if (!empty($user['current_role']) && $user['current_role'] !== $user['role']): ?>
                                            <br><small>(Now: <?= htmlspecialchars($user['current_role']) ?>)</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($user['login_count']) ?></td>
                                    <td>
                                        <?php 
                                        $totalLogins = $user['login_count'];
                                        $successRate = $totalLogins > 0 ? round(($user['successful_logins'] / $totalLogins) * 100, 1) : 0;
                                        ?>
                                        <span class="success-rate">
                                            <span class="success"><?= $user['successful_logins'] ?> successful</span> / 
                                            <span class="failed"><?= $user['failed_logins'] ?> failed</span>
                                            <br><small>(<?= $successRate ?>% success rate)</small>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($user['last_login']) ?></td>
                                    <td><?= htmlspecialchars($user['first_login']) ?></td>
                                    <td>
                                        <a href="?page=login_history&view_history=<?= $user['user_id'] ?>" class="view-more-btn">
                                            View History
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No login records found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>