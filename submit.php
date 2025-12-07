<?php
header('Content-Type: application/json');

// Include database configuration
require_once 'config.php';

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]);
    exit();
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Get form data and sanitize
$fullName = $conn->real_escape_string(trim($_POST['fullName']));
$email = $conn->real_escape_string(trim($_POST['email']));
$contact = $conn->real_escape_string(trim($_POST['contact']));
$address = $conn->real_escape_string(trim($_POST['address']));
$city = $conn->real_escape_string(trim($_POST['city']));
$pincode = $conn->real_escape_string(trim($_POST['pincode']));
$productCategory = $conn->real_escape_string($_POST['productCategory']);
$priceRange = $conn->real_escape_string($_POST['priceRange']);
$quantity = intval($_POST['quantity']);
$timeline = $conn->real_escape_string($_POST['timeline']);
$enquiry = $conn->real_escape_string(trim($_POST['enquiry']));
$newsletter = isset($_POST['newsletter']) ? 'Yes' : 'No';

// Handle checkbox arrays
$materials = isset($_POST['material']) ? implode(', ', $_POST['material']) : '';
$materials = $conn->real_escape_string($materials);

$colors = isset($_POST['colors']) ? implode(', ', $_POST['colors']) : '';
$colors = $conn->real_escape_string($colors);

// Validate required fields
if (empty($fullName) || empty($email) || empty($contact) || empty($address)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'All required fields must be filled'
    ]);
    exit();
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid email format'
    ]);
    exit();
}

// Validate contact number (10 digits)
if (!preg_match('/^[0-9]{10}$/', $contact)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Contact number must be 10 digits'
    ]);
    exit();
}

// Prepare SQL statement (removed submission_date from INSERT as it auto-generates)
$sql = "INSERT INTO enquiries (
    full_name, 
    email, 
    contact, 
    address, 
    city, 
    pincode, 
    product_category, 
    materials, 
    colors, 
    price_range, 
    quantity, 
    timeline, 
    enquiry_message, 
    newsletter_subscription
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Prepare statement failed: ' . $conn->error
    ]);
    exit();
}

// Bind parameters - FIXED: 14 parameters, 14 values
// s = string, i = integer
$stmt->bind_param(
    "ssssssssssssss",  // 14 's' for 14 string parameters (quantity will be converted to string)
    $fullName,          // 1
    $email,             // 2
    $contact,           // 3
    $address,           // 4
    $city,              // 5
    $pincode,           // 6
    $productCategory,   // 7
    $materials,         // 8
    $colors,            // 9
    $priceRange,        // 10
    $quantity,          // 11
    $timeline,          // 12
    $enquiry,           // 13
    $newsletter         // 14
);

// Execute statement
if ($stmt->execute()) {
    $insertId = $stmt->insert_id;
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Enquiry submitted successfully',
        'enquiry_id' => $insertId
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to insert record: ' . $stmt->error
    ]);
}

// Close statement and connection
$stmt->close();
$conn->close();
?>