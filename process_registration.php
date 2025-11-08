<?php
session_start();
require_once 'config.php';

// Simple debug function
function debug_log($message) {
    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - " . $message . "\n", FILE_APPEND);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    debug_log("=== FORM SUBMISSION STARTED ===");

    // Get form data
    $fullName = trim($_POST['fullName'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $paymentMethod = trim($_POST['payment_method'] ?? '');

    // Validate required fields
    if (empty($fullName) || empty($whatsapp) || empty($country) || empty($email) || empty($paymentMethod)) {
        $_SESSION['form_data'] = $_POST;
        header('Location: index.php?error=All fields are required');
        exit;
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['form_data'] = $_POST;
        header('Location: index.php?error=Invalid email address');
        exit;
    }

    // Handle file upload
    $fileName = null;
    
    if (isset($_FILES['paymentProof']) && $_FILES['paymentProof']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['paymentProof'];
        
        // Basic file validation
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
        $maxFileSize = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            $_SESSION['form_data'] = $_POST;
            header('Location: index.php?error=Invalid file type. Please upload JPG, PNG, or PDF files only.');
            exit;
        }
        
        if ($file['size'] > $maxFileSize) {
            $_SESSION['form_data'] = $_POST;
            header('Location: index.php?error=File size too large. Maximum size is 5MB.');
            exit;
        }
        
        // Generate secure filename
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '_' . time() . '.' . $fileExtension;
        $uploadPath = 'uploads/' . $fileName;

        // Create uploads directory if it doesn't exist
        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true);
        }

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $_SESSION['form_data'] = $_POST;
            header('Location: index.php?error=File upload failed. Please try again.');
            exit;
        }
        
        debug_log("File uploaded successfully: " . $fileName);
    } else {
        $_SESSION['form_data'] = $_POST;
        header('Location: index.php?error=Please upload a valid payment proof file');
        exit;
    }

    // Save to database
    try {
        $stmt = $pdo->prepare("INSERT INTO students (full_name, whatsapp_number, country, email, payment_method, payment_proof) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$fullName, $whatsapp, $country, $email, $paymentMethod, $fileName]);
        
        $studentId = $pdo->lastInsertId();
        debug_log("Database record created with ID: " . $studentId);

        // Save notification
        $notification = "
==================================
🎓 NEW STUDENT REGISTRATION - iTeckAI Academy
==================================
👤 Name: $fullName
📱 WhatsApp: $whatsapp
🌍 Country: $country
📧 Email: $email
💳 Payment Method: $paymentMethod
🆔 Registration ID: #$studentId
⏰ Time: " . date('Y-m-d H:i:s') . "
==================================
        ";
        
        file_put_contents('notifications.txt', $notification . "\n\n", FILE_APPEND);
        
        // Clear session data
        unset($_SESSION['form_data']);
        
        // Redirect with success
        header('Location: index.php?success=Registration successful! We will contact you shortly.');
        exit;

    } catch (PDOException $e) {
        debug_log("Database error: " . $e->getMessage());
        
        // Delete uploaded file if database failed
        if ($fileName && file_exists('uploads/' . $fileName)) {
            unlink('uploads/' . $fileName);
        }
        
        $_SESSION['form_data'] = $_POST;
        header('Location: index.php?error=Registration failed. Please try again.');
        exit;
    }
} else {
    // Not a POST request
    header('Location: index.php');
    exit;
}
?>