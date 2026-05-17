<?php
require_once 'includes/config.php';
requireLogin();

if (!in_array($_SESSION['user_type'], ['Admin', 'Supervisor', 'SiteEngineer'])) {
    header("Location: index.php");
    exit();
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $contractName = sanitizeInput($_POST['contractName']);
        $timeExtensionRef = sanitizeInput($_POST['timeExtensionRef']);
        $timeExtensionDays = sanitizeInput($_POST['timeExtensionDays']);
        $timeExtensionReason = sanitizeInput($_POST['timeExtensionReason']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO timeextensions (ContractName, TimeExtensionRef, TimeExtensionDays, TimeExtensionReason) VALUES (?, ?, ?, ?)");
            $stmt->execute([$contractName, $timeExtensionRef, $timeExtensionDays, $timeExtensionReason]);
            $message = 'Time Extension created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating time extension: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $timeextensionID = $_POST['timeextensionID'];
        $contractName = sanitizeInput($_POST['contractName']);
        $timeExtensionRef = sanitizeInput($_POST['timeExtensionRef']);
        $timeExtensionDays = sanitizeInput($_POST['timeExtensionDays']);
        $timeExtensionReason = sanitizeInput($_POST['timeExtensionReason']);
        
        try {
            $stmt = $pdo->prepare("UPDATE timeextensions SET ContractName = ?, TimeExtensionRef = ?, TimeExtensionDays = ?, TimeExtensionReason = ? WHERE TimeextensionID = ?");
            $stmt->execute([$contractName, $timeExtensionRef, $timeExtensionDays, $timeExtensionReason, $timeextensionID]);
            $message = 'Time Extension updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating time extension: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $timeextensionID = $_POST['timeextensionID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM timeextensions WHERE TimeextensionID = ?");
            $stmt->execute([$timeextensionID]);
            $message = 'Time Extension deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting time extension: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM timeextensions ORDER BY created_at DESC");
    $timeExtensions = $stmt->fetchAll();
} catch(PDOException $e) {
    $timeExtensions = [];
}

try {
    $stmt = $pdo->query("SELECT ContractName FROM contracts");
    $contracts = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $contracts = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time Extensions - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-clock-history"></i> Time Extensions Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Time Extension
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
                                <th>Contract</th>
                                <th>Reference</th>
                                <th>Days</th>
                                <th>Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($timeExtensions as $ext): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($ext['TimeextensionID']); ?></td>
                                <td><?php echo htmlspecialchars($ext['ContractName']); ?></td>
                                <td><?php echo htmlspecialchars($ext['TimeExtensionRef']); ?></td>
                                <td><?php echo htmlspecialchars($ext['TimeExtensionDays']); ?></td>
                                <td><?php echo htmlspecialchars(substr($ext['TimeExtensionReason'], 0, 50)); ?>...</td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $ext['TimeextensionID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $ext['TimeextensionID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $ext['TimeextensionID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Time Extension</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="timeextensionID" value="<?php echo $ext['TimeextensionID']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Contract Name</label>
                                                    <select class="form-select" name="contractName" required>
                                                        <?php foreach ($contracts as $contract): ?>
                                                            <option value="<?php echo htmlspecialchars($contract); ?>" <?php echo $ext['ContractName'] == $contract ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($contract); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Time Extension Reference</label>
                                                    <input type="text" class="form-control" name="timeExtensionRef" value="<?php echo htmlspecialchars($ext['TimeExtensionRef']); ?>" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Time Extension Days</label>
                                                    <input type="number" class="form-control" name="timeExtensionDays" value="<?php echo htmlspecialchars($ext['TimeExtensionDays']); ?>" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Time Extension Reason</label>
                                                    <textarea class="form-control" name="timeExtensionReason" rows="3"><?php echo htmlspecialchars($ext['TimeExtensionReason']); ?></textarea>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Time Extension</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $ext['TimeextensionID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Time Extension</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this time extension?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="timeextensionID" value="<?php echo $ext['TimeextensionID']; ?>">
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
                    <h5 class="modal-title">Add New Time Extension</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="mb-3">
                            <label class="form-label">Contract Name</label>
                            <select class="form-select" name="contractName" required>
                                <?php foreach ($contracts as $contract): ?>
                                    <option value="<?php echo htmlspecialchars($contract); ?>"><?php echo htmlspecialchars($contract); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Time Extension Reference</label>
                            <input type="text" class="form-control" name="timeExtensionRef" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Time Extension Days</label>
                            <input type="number" class="form-control" name="timeExtensionDays" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Time Extension Reason</label>
                            <textarea class="form-control" name="timeExtensionReason" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Time Extension</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
