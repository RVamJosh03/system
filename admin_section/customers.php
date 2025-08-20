<?php
require_once __DIR__ . '/../config/databaseConnector.php';
require_once __DIR__ . '/Customer.php';
$customerObj = new Customer($conn);
$customers = $customerObj->getAll();
?>
<link rel="stylesheet" href="../assets/css/customers.css">
<div class="dashboard-content">
    <h1>
        <ion-icon name="people-outline"></ion-icon>
        Customers
    </h1>
    <div class="card menu-card">
        <h2 class="card-title">All Customers</h2>
        <div class="card-body menu-table-wrapper">
            <table class="menu-table" id="customerTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($customers) > 0): ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?= htmlspecialchars(trim(($customer['First_Name'] ?? '') . ' ' . ($customer['Last_Name'] ?? ''))) ?></td>
                                <td><?= htmlspecialchars($customer['Email'] ?? $customer['User_Email']) ?></td>
                                <td><?= htmlspecialchars($customer['Phone']) ?></td>
                                <td><?= htmlspecialchars($customer['Created_At']) ?></td>
                                <td><span style="color: #03733F;">Active</span></td>
                                <td>
                                    <button class="menu-btn edit-btn">
                                        <ion-icon name="eye-outline"></ion-icon> View
                                    </button>
                                    <button class="menu-btn btn-danger delete-btn">
                                        <ion-icon name="remove-circle-outline"></ion-icon> Deactivate
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No customers found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <button class="add-menu-btn" id="addCustomerBtn">
        <ion-icon name="add-circle-outline"></ion-icon> Add New Customer
    </button>
</div>