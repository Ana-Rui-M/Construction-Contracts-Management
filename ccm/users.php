<?php
require_once 'includes/config.php';
requireLogin();

// Check if user has permission (Admin only)
if ($_SESSION['user_type'] != 'Admin') {
    header("Location: index.php");
    exit();
}

$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $username = sanitizeInput($_POST['username']);
        $password = $_POST['password'];
        $userType = sanitizeInput($_POST['userType']);
        
        // Handle photo upload
        $userPhoto = '';
        if (isset($_FILES['userPhoto']) && $_FILES['userPhoto']['error'] == UPLOAD_ERR_OK) {
            $uploadResult = uploadFile($_FILES['userPhoto'], 'uploads/');
            if ($uploadResult['success']) {
                $userPhoto = $uploadResult['fileName'];
            } else {
                $message = $uploadResult['message'];
                $messageType = 'danger';
            }
        }
        
        if (empty($message)) {
            try {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (UserName, userPass, UserType, UserPhoto) VALUES (?, ?, ?, ?)");
                $stmt->execute([$username, $hashedPassword, $userType, $userPhoto]);
                $message = 'User created successfully!';
                $messageType = 'success';
            } catch(PDOException $e) {
                $message = 'Error creating user: ' . $e->getMessage();
                $messageType = 'danger';
            }
        }
    }
    
    if ($action == 'update') {
        $userID = $_POST['userID'];
        $username = sanitizeInput($_POST['username']);
        $userType = sanitizeInput($_POST['userType']);
        $password = $_POST['password'];
        
        // Handle photo upload
        $userPhoto = $_POST['existingPhoto'];
        if (isset($_FILES['userPhoto']) && $_FILES['userPhoto']['error'] == UPLOAD_ERR_OK) {
            $uploadResult = uploadFile($_FILES['userPhoto'], 'uploads/');
            if ($uploadResult['success']) {
                $userPhoto = $uploadResult['fileName'];
            } else {
                $message = $uploadResult['message'];
                $messageType = 'danger';
            }
        }
        
        if (empty($message)) {
            try {
                if (!empty($password)) {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET UserName = ?, UserType = ?, UserPhoto = ?, userPass = ? WHERE UserID = ?");
                    $stmt->execute([$username, $userType, $userPhoto, $hashedPassword, $userID]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET UserName = ?, UserType = ?, UserPhoto = ? WHERE UserID = ?");
                    $stmt->execute([$username, $userType, $userPhoto, $userID]);
                }
                $message = 'User updated successfully!';
                $messageType = 'success';
            } catch(PDOException $e) {
                $message = 'Error updating user: ' . $e->getMessage();
                $messageType = 'danger';
            }
        }
    }
    
    if ($action == 'delete') {
        $userID = $_POST['userID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE UserID = ?");
            $stmt->execute([$userID]);
            $message = 'User deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting user: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

// Get all users
try {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
} catch(PDOException $e) {
    $users = [];
}

// Get user types
try {
    $stmt = $pdo->query("SELECT UserTypename FROM usertypes");
    $userTypes = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $userTypes = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-people"></i> Users Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New User
            </button>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Photo</th>
                                <th>Username</th>
                                <th>User Type</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['UserID']); ?></td>
                                <td>
                                    <?php if ($user['UserPhoto']): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($user['UserPhoto']); ?>" alt="Photo" class="rounded-circle" width="40" height="40">
                                    <?php else: ?>
                                        <i class="bi bi-person-circle fs-4"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($user['UserName']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($user['UserType']); ?></span></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $user['UserID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $user['UserID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $user['UserID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" enctype="multipart/form-data">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="userID" value="<?php echo $user['UserID']; ?>">
                                                <input type="hidden" name="existingPhoto" value="<?php echo htmlspecialchars($user['UserPhoto']); ?>">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Username</label>
                                                    <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($user['UserName']); ?>" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Password (leave blank to keep current)</label>
                                                    <input type="password" class="form-control" name="password">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">User Type</label>
                                                    <select class="form-select" name="userType" required>
                                                        <?php foreach ($userTypes as $type): ?>
                                                            <option value="<?php echo htmlspecialchars($type); ?>" <?php echo $user['UserType'] == $type ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($type); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Photo</label>
                                                    <input type="file" class="form-control" name="userPhoto" accept="image/*">
                                                    <?php if ($user['UserPhoto']): ?>
                                                        <small class="text-muted">Current: <?php echo htmlspecialchars($user['UserPhoto']); ?></small>
                                                    <?php endif; ?>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update User</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $user['UserID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this user?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="userID" value="<?php echo $user['UserID']; ?>">
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Create Modal -->
    <div class="modal fade" id="createModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">User Type</label>
                            <select class="form-select" name="userType" required>
                                <?php foreach ($userTypes as $type): ?>
                                    <option value="<?php echo htmlspecialchars($type); ?>"><?php echo htmlspecialchars($type); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" class="form-control" name="userPhoto" accept="image/*">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create User</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
