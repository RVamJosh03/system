<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/webp" href="../assets/logo.webp">
    <title>Return & Refund Policy | COSCA Restaurant</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        ::-webkit-scrollbar {
            width: 8px;
            z-index: 0;
        }

        ::-webkit-scrollbar-track {
            background: rgba(1, 83, 46, 0.63);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgb(2, 75, 54);
            border-radius: 4px;
            transition: background 0.2s ease;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #f28f16;
        }

        ::-webkit-scrollbar-thumb:active {
            background: #012f1a;
        }

        body {
            background-image: linear-gradient(rgba(2, 46, 26, 0.85), rgba(12, 103, 76, 0.85)), url('../assets/images/building.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            display: flex;
            flex-direction: column;
            width: 800px;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid white;
            box-shadow: 0 15px 30px rgb(13, 13, 13);
        }

        .header {
            background-color: #035931;
            color: white;
            padding: 30px 40px;
            position: relative;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1rem;
            opacity: 0.9;
        }

        .content {
            padding: 40px;
            background-color: #f8f9fa;
        }

        .policy-section {
            margin-bottom: 30px;
        }

        .policy-section h2 {
            color: #035931;
            font-size: 1.5rem;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #03733F;
        }

        .policy-section p {
            margin-bottom: 15px;
            line-height: 1.6;
            color: #333;
        }

        .policy-section ul {
            margin-left: 20px;
            margin-bottom: 15px;
        }

        .policy-section li {
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .back-button {
            display: inline-block;
            background-color: #03733F;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            margin-top: 20px;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #F28F16;
        }

        .footer {
            background-color: #D2D9D8;
            padding: 20px 40px;
            text-align: center;
            color: #035931;
            font-size: 0.9rem;
        }

        @media (max-width: 850px) {
            .container {
                width: 95%;
            }
        }

        .bgDesign {
            background-image: linear-gradient(rgba(2, 46, 26, 0.85), rgba(12, 103, 76, 0.85)), url('assets/building.jpg');
            background-size: 100%;
            background-repeat: no-repeat;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header bgDesign">
            <h1>COSCA Restaurant</h1>
            <p>Return & Refund Policy</p>
        </div>

        <div class="content">
            <div class="policy-section">
                <h2>Billing Discrepancies</h2>
                <p>At COSCA, we strive to ensure accurate billing for all our customers. We encourage you to review your bill before making any payment.</p>
                <p>If you notice any discrepancies or errors on your bill:</p>
                <ul>
                    <li>Immediately notify any staff member who will address the issue promptly</li>
                    <li>Our management team will investigate the concern and verify the charges</li>
                    <li>Any confirmed errors will be rectified on the spot</li>
                </ul>
            </div>

            <div class="policy-section">
                <h2>Refund Process</h2>
                <p>In cases where you have been overcharged or charged incorrectly:</p>
                <ul>
                    <li>Refunds will be processed via the original payment method</li>
                    <li>Cash refunds are available for cash payments</li>
                    <li>Credit/debit card refunds may take 3-5 business days to appear on your account</li>
                    <li>Food that has already been consumed is non-refundable</li>
                </ul>
                <p>We reserve the right to verify all refund claims before processing.</p>
            </div>

            <div class="policy-section">
                <h2>Reservation Cancellations</h2>
                <p>We understand that plans can change. Our reservation cancellation policy is as follows:</p>
                <ul>
                    <li>Cancellations made at least 24 hours before your reservation time will receive a full refund of any deposits</li>
                    <li>Cancellations made within 24 hours of reservation time may be subject to a cancellation fee</li>
                    <li>No-shows will forfeit any deposits or pre-payments made</li>
                    <li>Food that has already been prepared for your reservation is non-refundable</li>
                </ul>
            </div>

            <div class="policy-section">
                <h2>Special Events & Large Groups</h2>
                <p>For special events, private dining, and large group reservations:</p>
                <ul>
                    <li>A deposit may be required to secure your reservation</li>
                    <li>Cancellation policies may differ from standard reservations</li>
                    <li>Specific terms will be provided at the time of booking</li>
                </ul>
                <p>We reserve the right to modify these policies for special circumstances.</p>
            </div>

            <!-- for Developement purpose only -->
            <!-- <a href="signuppage.php" class="back-button"><i class="fas fa-arrow-left"></i> Back to Create Account</a> -->

        </div>

        <div class="footer">
            <p>&copy; 2025 COSCA Restaurant Reservation and Billing System. All rights reserved.</p>
        </div>
    </div>
</body>

</html>