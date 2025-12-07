<?php
// Include database configuration
require_once 'config.php';

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get enquiry ID from URL
$enquiryId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($enquiryId <= 0) {
    header('Location: view_enquiries.php');
    exit();
}

// Fetch enquiry details
$sql = "SELECT * FROM enquiries WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $enquiryId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: view_enquiries.php');
    exit();
}

$enquiry = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiry Details - BagSales</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        header h1 {
            font-size: 2.2em;
            margin-bottom: 10px;
        }

        .content {
            padding: 40px;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #764ba2;
            transform: translateY(-2px);
        }

        .detail-section {
            margin-bottom: 30px;
            padding: 25px;
            background: #f8f9ff;
            border-radius: 10px;
            border-left: 5px solid #667eea;
        }

        .detail-section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.5em;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #333;
        }

        .detail-value {
            color: #555;
        }

        .message-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            margin-top: 10px;
            white-space: pre-wrap;
            line-height: 1.6;
        }

        .badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            margin-right: 5px;
            margin-bottom: 5px;
        }

        .badge-primary {
            background: #667eea;
            color: white;
        }

        .badge-success {
            background: #28a745;
            color: white;
        }

        .badge-info {
            background: #17a2b8;
            color: white;
        }

        @media print {
            .back-btn {
                display: none;
            }
            body {
                background: white;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📋 Enquiry Details</h1>
            <p>Enquiry ID: #<?php echo $enquiry['id']; ?></p>
        </header>

        <div class="content">
            <a href="view_enquiries.php" class="back-btn">← Back to All Enquiries</a>

            <div class="detail-section">
                <h2>Personal Information</h2>
                <div class="detail-row">
                    <div class="detail-label">Full Name:</div>
                    <div class="detail-value"><?php echo htmlspecialchars($enquiry['full_name']); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email:</div>
                    <div class="detail-value"><?php echo htmlspecialchars($enquiry['email']); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Contact Number:</div>
                    <div class="detail-value"><?php echo htmlspecialchars($enquiry['contact']); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Address:</div>
                    <div class="detail-value"><?php echo htmlspecialchars($enquiry['address']); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">City:</div>
                    <div class="detail-value"><?php echo htmlspecialchars($enquiry['city']); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Pincode:</div>
                    <div class="detail-value"><?php echo htmlspecialchars($enquiry['pincode']); ?></div>
                </div>
            </div>

            <div class="detail-section">
                <h2>Product Details</h2>
                <div class="detail-row">
                    <div class="detail-label">Product Category:</div>
                    <div class="detail-value">
                        <span class="badge badge-primary"><?php echo ucfirst(htmlspecialchars($enquiry['product_category'])); ?></span>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Preferred Materials:</div>
                    <div class="detail-value">
                        <?php 
                        $materials = explode(', ', $enquiry['materials']);
                        foreach ($materials as $material) {
                            echo '<span class="badge badge-info">' . htmlspecialchars($material) . '</span>';
                        }
                        ?>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Preferred Colors:</div>
                    <div class="detail-value">
                        <?php 
                        $colors = explode(', ', $enquiry['colors']);
                        foreach ($colors as $color) {
                            echo '<span class="badge badge-info">' . htmlspecialchars($color) . '</span>';
                        }
                        ?>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Price Range:</div>
                    <div class="detail-value"><?php echo htmlspecialchars($enquiry['price_range']); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Quantity:</div>
                    <div class="detail-value"><?php echo htmlspecialchars($enquiry['quantity']); ?></div>
                </div>
            </div>

            <div class="detail-section">
                <h2>Additional Information</h2>
                <div class="detail-row">
                    <div class="detail-label">Purchase Timeline:</div>
                    <div class="detail-value">
                        <span class="badge badge-success"><?php echo ucfirst(htmlspecialchars($enquiry['timeline'])); ?></span>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Newsletter:</div>
                    <div class="detail-value"><?php echo htmlspecialchars($enquiry['newsletter_subscription']); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Submission Date:</div>
                    <div class="detail-value"><?php echo date('d F Y, h:i A', strtotime($enquiry['submission_date'])); ?></div>
                </div>
            </div>

            <div class="detail-section">
                <h2>Enquiry Message</h2>
                <div class="message-box">
                    <?php echo htmlspecialchars($enquiry['enquiry_message']); ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>