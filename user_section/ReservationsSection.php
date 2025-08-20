<?php
class ReservationsSection
{
    private $conn;
    private $userId;
    public function __construct($conn, $userId)
    {
        $this->conn = $conn;
        $this->userId = $userId;
    }
    public function render()
    {
        ob_start();
        $conn = $this->conn;
        $user_id = $this->userId;
        // Get customer info
        $customer_id = null;
        $customer_exists = false;
        $customer_info = [];
        if ($user_id) {
            $stmt = $conn->prepare("SELECT * FROM customer WHERE User_ID = :user_id");
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $customer_id = $row['Customer_ID'];
                $customer_exists = true;
                $customer_info = $row;
            }
        }
        // Get available tables
        $tables = [];
        $stmt = $conn->prepare("SELECT * FROM table_info WHERE Status = 'Available' ORDER BY Table_ID");
        $stmt->execute();
        $tables = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Get user's reservations
        $reservations = [];
        if ($customer_id) {
            $stmt = $conn->prepare("SELECT r.*, t.Location, t.Capacity 
                FROM reservation r
                JOIN table_info t ON r.Table_ID = t.Table_ID
                WHERE r.Customer_ID = :customer_id
                ORDER BY r.Reservation_DateTime DESC");
            $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_INT);
            $stmt->execute();
            $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
?>
        <link rel="stylesheet" href="../assets/css/reservation.css">
        <div class="reservation-container enhanced-bg" style="max-width: 900px; margin: 0 auto;">
            <div class="menu-card enhanced-card">
                <h3 class="card-title">Your Information</h3>
                <form method="post" action="" class="customer-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" value="<?= $customer_exists ? htmlspecialchars($customer_info['First_Name']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" value="<?= $customer_exists ? htmlspecialchars($customer_info['Last_Name']) : '' ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?= $customer_exists ? htmlspecialchars($customer_info['Phone']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="<?= $customer_exists ? htmlspecialchars($customer_info['Email']) : '' ?>" required>
                        </div>
                    </div>
                    <button type="submit" name="save_customer_info" class="menu-btn">
                        <?= $customer_exists ? 'Update Information' : 'Save Information' ?>
                    </button>
                </form>
            </div>
            <hr class="section-divider" />
            <div class="menu-card enhanced-card">
                <h3 class="card-title">Make a Reservation</h3>
                <form method="post" action="" class="reservation-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="table_id">Table</label>
                            <select id="table_id" name="table_id" required <?= !$customer_exists ? 'disabled' : '' ?>>
                                <option value="">Select a table</option>
                                <?php foreach ($tables as $table): ?>
                                    <option value="<?= $table['Table_ID'] ?>">
                                        Table #<?= $table['Table_ID'] ?> - <?= $table['Location'] ?> (Capacity: <?= $table['Capacity'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="number_of_people">Number of People</label>
                            <input type="number" id="number_of_people" name="number_of_people" min="1" max="20" required <?= !$customer_exists ? 'disabled' : '' ?>>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="reservation_date">Date</label>
                            <input type="date" id="reservation_date" name="reservation_date" min="<?= date('Y-m-d') ?>" required <?= !$customer_exists ? 'disabled' : '' ?>>
                        </div>
                        <div class="form-group">
                            <label for="reservation_time">Time</label>
                            <input type="time" id="reservation_time" name="reservation_time" min="10:00" max="22:00" required <?= !$customer_exists ? 'disabled' : '' ?>>
                            <small>Restaurant hours: 10:00 AM - 10:00 PM</small>
                        </div>
                    </div>
                    <button type="submit" name="make_reservation" class="menu-btn" <?= !$customer_exists ? 'disabled' : '' ?>>
                        Make Reservation
                    </button>
                </form>
            </div>
            <hr class="section-divider" />
            <div class="menu-card enhanced-card">
                <h3 class="card-title">My Reservations</h3>
                <?php if (empty($reservations)): ?>
                    <p class="info-text">You don't have any reservations yet.</p>
                <?php else: ?>
                    <div class="menu-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Reservation ID</th>
                                    <th>Date & Time</th>
                                    <th>Table</th>
                                    <th>Location</th>
                                    <th>Number of People</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reservations as $reservation):
                                    $reservation_date = new \DateTime($reservation['Reservation_DateTime']);
                                    $is_upcoming = $reservation_date > new \DateTime();
                                ?>
                                    <tr>
                                        <td><span class="reservation-id">#<?= $reservation['Reservation_ID'] ?></span></td>
                                        <td>
                                            <?= date('M d, Y - h:i A', strtotime($reservation['Reservation_DateTime'])) ?>
                                            <?php if ($is_upcoming): ?>
                                                <span class="status-badge status-upcoming">Upcoming</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>Table #<?= $reservation['Table_ID'] ?></td>
                                        <td><?= $reservation['Location'] ?></td>
                                        <td><?= $reservation['Number_Of_People'] ?></td>
                                        <td>
                                            <?php if ($is_upcoming): ?>
                                                <form method="post" action="" style="display: inline;">
                                                    <input type="hidden" name="reservation_id" value="<?= $reservation['Reservation_ID'] ?>">
                                                    <button type="submit" name="cancel_reservation" class="menu-btn btn-danger" onclick="return confirm('Are you sure you want to cancel this reservation?')">Cancel</button>
                                                </form>
                                            <?php else: ?>
                                                <span style="color: #888; font-size: 0.875rem;">Completed</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Show appropriate number of people based on table capacity
                const tableSelect = document.getElementById('table_id');
                const peopleInput = document.getElementById('number_of_people');
                if (tableSelect && peopleInput) {
                    tableSelect.addEventListener('change', function() {
                        const selectedOption = this.options[this.selectedIndex];
                        if (selectedOption.value) {
                            const capacityText = selectedOption.text.match(/Capacity: (\d+)/);
                            if (capacityText && capacityText[1]) {
                                const maxCapacity = parseInt(capacityText[1]);
                                peopleInput.max = maxCapacity;
                                peopleInput.setAttribute('placeholder', `Max ${maxCapacity} people`);
                            }
                        }
                    });
                }
            });
        </script>
<?php
        return ob_get_clean();
    }
}
