<?php
session_start();
require_once 'config.php';

// Enhanced authentication
$admin_user = 'admin';
$admin_pass = 'password123'; // Change this password in production

if (!isset($_SERVER['PHP_AUTH_USER']) || 
    $_SERVER['PHP_AUTH_USER'] != $admin_user || 
    $_SERVER['PHP_AUTH_PW'] != $admin_pass) {
    
    header("WWW-Authenticate: Basic realm=\"iTeckAI Admin\"");
    header('HTTP/1.0 401 Unauthorized');
    echo 'Authentication required';
    exit;
}

// Handle actions
if (isset($_POST['action'])) {
    try {
        if ($_POST['action'] === 'update_status') {
            $stmt = $pdo->prepare("UPDATE students SET status = ? WHERE id = ?");
            $stmt->execute([$_POST['status'], $_POST['id']]);
            $_SESSION['flash_message'] = "Status updated successfully";
        } elseif ($_POST['action'] === 'delete') {
            // Get file path before deletion
            $stmt = $pdo->prepare("SELECT payment_proof FROM students WHERE id = ?");
            $stmt->execute([$_POST['id']]);
            $student = $stmt->fetch();
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
            $stmt->execute([$_POST['id']]);
            
            // Delete file
            if ($student && $student['payment_proof'] && file_exists('uploads/' . $student['payment_proof'])) {
                unlink('uploads/' . $student['payment_proof']);
            }
            
            $_SESSION['flash_message'] = "Registration deleted successfully";
        }
        header('Location: admin.php');
        exit;
    } catch(PDOException $e) {
        error_log("Admin action error: " . $e->getMessage());
        die("Error: " . $e->getMessage());
    }
}

// Get all registrations with search and filter
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

$sql = "SELECT * FROM students WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (full_name LIKE ? OR email LIKE ? OR whatsapp_number LIKE ?)";
    $search_term = "%$search%";
    $params = array_merge($params, [$search_term, $search_term, $search_term]);
}

if ($status_filter) {
    $sql .= " AND status = ?";
    $params[] = $status_filter;
}

$sql .= " ORDER BY registration_date DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    die("Error: " . $e->getMessage());
}

// Statistics
$total_students = count($students);
$pending_count = 0;
$approved_count = 0;
$rejected_count = 0;

foreach ($students as $student) {
    switch ($student['status']) {
        case 'pending': $pending_count++; break;
        case 'approved': $approved_count++; break;
        case 'rejected': $rejected_count++; break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iTeckAI Academy - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #7c3aed;
            --accent: #f59e0b;
            --success: #10b981;
            --warning: #f59e0b;
            --error: #ef4444;
            --dark: #1e293b;
            --light: #f8fafc;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .admin-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .admin-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .flash-message {
            margin: 20px 30px 0;
            padding: 15px;
            background: var(--success);
            color: white;
            border-radius: 10px;
            text-align: center;
            animation: slideIn 0.5s ease;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left: 5px solid var(--primary);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card.pending { border-left-color: var(--warning); }
        .stat-card.approved { border-left-color: var(--success); }
        .stat-card.rejected { border-left-color: var(--error); }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .filters {
            display: flex;
            gap: 15px;
            margin: 0 30px 20px;
            flex-wrap: wrap;
        }
        
        .search-box, .filter-select {
            padding: 12px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            flex: 1;
            min-width: 200px;
        }
        
        .search-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .search-btn:hover {
            background: var(--primary-dark);
        }
        
        .table-container {
            margin: 30px;
            overflow-x: auto;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        th {
            background: var(--primary);
            color: white;
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        
        tr:hover {
            background: #f8fafc;
        }
        
        .status-pending { color: var(--warning); font-weight: bold; }
        .status-approved { color: var(--success); font-weight: bold; }
        .status-rejected { color: var(--error); font-weight: bold; }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .btn-approve { background: var(--success); color: white; }
        .btn-reject { background: var(--error); color: white; }
        .btn-delete { background: #64748b; color: white; }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
        
        .proof-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .proof-link:hover {
            text-decoration: underline;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 768px) {
            .filters {
                flex-direction: column;
            }
            
            th, td {
                padding: 10px 5px;
                font-size: 0.9rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1><i class="fas fa-shield-alt"></i> iTeckAI Academy - Admin Panel</h1>
            <p>Total Registrations: <?php echo $total_students; ?></p>
        </div>
        
        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="flash-message">
                <?php echo $_SESSION['flash_message']; unset($_SESSION['flash_message']); ?>
            </div>
        <?php endif; ?>
        
        <!-- Notifications Section -->
        <div style="margin: 30px; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            <h3 style="color: var(--primary); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-bell"></i> Recent Registrations
            </h3>
            
            <?php
            // Display recent notifications from file
            if (file_exists('notifications.txt')) {
                $notifications = file_get_contents('notifications.txt');
                $notification_blocks = explode("\n\n", $notifications);
                $recent_notifications = array_slice($notification_blocks, -5); // Last 5 registrations
                
                echo '<div style="background: #f8fafc; padding: 20px; border-radius: 10px; font-family: monospace; white-space: pre-wrap; font-size: 14px; max-height: 400px; overflow-y: auto;">';
                foreach (array_reverse($recent_notifications) as $notification) {
                    if (trim($notification)) {
                        echo htmlspecialchars($notification) . "\n<hr style='margin: 15px 0; border-color: #e2e8f0;'>\n";
                    }
                }
                echo '</div>';
                
                echo '<p style="margin-top: 15px; text-align: center; color: #64748b;">';
                echo '<i class="fas fa-info-circle"></i> Notifications are saved to <strong>notifications.txt</strong> - ';
                echo '<a href="notifications.txt" target="_blank" style="color: var(--primary);">View All Notifications</a>';
                echo '</p>';
            } else {
                echo '<div style="background: #f0f9ff; padding: 20px; border-radius: 10px; text-align: center; color: #0369a1;">';
                echo '<i class="fas fa-info-circle"></i> No notifications yet. Notifications will appear here when students register.';
                echo '</div>';
            }
            ?>
        </div>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_students; ?></div>
                <div>Total Students</div>
            </div>
            <div class="stat-card pending">
                <div class="stat-number"><?php echo $pending_count; ?></div>
                <div>Pending</div>
            </div>
            <div class="stat-card approved">
                <div class="stat-number"><?php echo $approved_count; ?></div>
                <div>Approved</div>
            </div>
            <div class="stat-card rejected">
                <div class="stat-number"><?php echo $rejected_count; ?></div>
                <div>Rejected</div>
            </div>
        </div>
        
        <form method="GET" class="filters">
            <input type="text" name="search" class="search-box" placeholder="Search by name, email, or WhatsApp..." value="<?php echo htmlspecialchars($search); ?>">
            <select name="status" class="filter-select">
                <option value="">All Status</option>
                <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="approved" <?php echo $status_filter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
            </select>
            <button type="submit" class="search-btn"><i class="fas fa-search"></i> Search</button>
            <a href="admin.php" class="search-btn" style="background: #64748b; text-decoration: none; display: inline-flex; align-items: center; justify-content: center;"><i class="fas fa-refresh"></i> Reset</a>
        </form>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>WhatsApp</th>
                        <th>Country</th>
                        <th>Email</th>
                        <th>Payment Method</th>
                        <th>Payment Proof</th>
                        <th>Registration Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="10" style="text-align: center; padding: 40px; color: #64748b;">
                                <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                                No registrations found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo $student['id']; ?></td>
                            <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['whatsapp_number']); ?></td>
                            <td><?php echo htmlspecialchars($student['country']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo htmlspecialchars($student['payment_method']); ?></td>
                            <td>
                                <?php if ($student['payment_proof'] && file_exists('uploads/' . $student['payment_proof'])): ?>
                                    <a href="uploads/<?php echo $student['payment_proof']; ?>" target="_blank" class="proof-link">
                                        <i class="fas fa-eye"></i> View Proof
                                    </a>
                                <?php else: ?>
                                    <span style="color: #64748b;">No Proof</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M j, Y g:i A', strtotime($student['registration_date'])); ?></td>
                            <td class="status-<?php echo $student['status']; ?>">
                                <?php echo ucfirst($student['status']); ?>
                            </td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                    <div class="action-buttons">
                                        <button type="submit" name="action" value="update_status" class="btn btn-approve" onclick="this.form.querySelector('input[name=status]').value='approved'">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                        <button type="submit" name="action" value="update_status" class="btn btn-reject" onclick="this.form.querySelector('input[name=status]').value='rejected'">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                        <button type="submit" name="action" value="delete" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this registration? This action cannot be undone.')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                    <input type="hidden" name="status">
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>