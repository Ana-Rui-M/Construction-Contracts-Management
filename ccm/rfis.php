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
        $contractID = sanitizeInput($_POST['contractID']);
        $rifRef = sanitizeInput($_POST['rifRef']);
        $rifDate = sanitizeInput($_POST['rifDate']);
        $rifDescription = sanitizeInput($_POST['rifDescription']);
        $rifStatus = sanitizeInput($_POST['rifStatus']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO rfis (ContractID, RifRef, RifDate, RifDescription, RifStatus) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$contractID, $rifRef, $rifDate, $rifDescription, $rifStatus]);
            $message = 'RFI created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating RFI: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $rifID = $_POST['rifID'];
        $contractID = sanitizeInput($_POST['contractID']);
        $rifRef = sanitizeInput($_POST['rifRef']);
        $rifDate = sanitizeInput($_POST['rifDate']);
        $rifDescription = sanitizeInput($_POST['rifDescription']);
        $rifStatus = sanitizeInput($_POST['rifStatus']);
        
        try {
            $stmt = $pdo->prepare("UPDATE rfis SET ContractID = ?, RifRef = ?, RifDate = ?, RifDescription = ?, RifStatus = ? WHERE RifID = ?");
            $stmt->execute([$contractID, $rifRef, $rifDate, $rifDescription, $rifStatus, $rifID]);
            $message = 'RFI updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating RFI: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $rifID = $_POST['rifID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM rfis WHERE RifID = ?");
            $stmt->execute([$rifID]);
            $message = 'RFI deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting RFI: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT r.*, c.ContractName FROM rfis r LEFT JOIN contracts c ON r.ContractID = c.ContractID ORDER BY r.created_at DESC");
    $rfis = $stmt->fetchAll();
} catch(PDOException $e) {
    $rfis = [];
}

try {
    $stmt = $pdo->query("SELECT ContractID, ContractName FROM contracts");
    $contracts = $stmt->fetchAll();
} catch(PDOException $e) {
    $contracts = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RFI - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-clipboard-check"></i> Request for Inspection (RFI)</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New RFI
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
                                <th>Date</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rfis as $rfi): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($rfi['RifID']); ?></td>
                                <td><?php echo htmlspecialchars($rfi['ContractName'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($rfi['RifRef']); ?></td>
                                <td><?php echo htmlspecialchars($rfi['RifDate']); ?></td>
                                <td><?php echo htmlspecialchars(substr($rfi['RifDescription'], 0, 50)); ?>...</td>
                                <td><span class="badge bg-<?php echo $rfi['RifStatus'] == 'Pending' ? 'warning' : ($rfi['RifStatus'] == 'Approved' ? 'success' : 'secondary'); ?>"><?php echo htmlspecialchars($rfi['RifStatus'] ?? 'Pending'); ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $rfi['RifID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $rfi['RifID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $rfi['RifID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit RFI</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="rifID" value="<?php echo $rfi['RifID']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Contract</label>
                                                    <select class="form-select" name="contractID" required>
                                                        <?php foreach ($contracts as $contract): ?>
                                                            <option value="<?php echo htmlspecialchars($contract['ContractID']); ?>" <?php echo $rfi['ContractID'] == $contract['ContractID'] ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($contract['ContractName']); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">RFI Reference</label>
                                                    <input type="text" class="form-control" name="rifRef" value="<?php echo htmlspecialchars($rfi['RifRef']); ?>" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">RFI Date</label>
                                                    <input type="date" class="form-control" name="rifDate" value="<?php echo htmlspecialchars($rfi['RifDate']); ?>" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">RFI Description</label>
                                                    <textarea class="form-control" name="rifDescription" rows="3"><?php echo htmlspecialchars($rfi['RifDescription']); ?></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">RFI Status</label>
                                                    <select class="form-select" name="rifStatus">
                                                        <option value="Pending" <?php echo $rfi['RifStatus'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="Approved" <?php echo $rfi['RifStatus'] == 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                                        <option value="Rejected" <?php echo $rfi['RifStatus'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                    </select>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update RFI</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $rfi['RifID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete RFI</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this RFI?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="rifID" value="<?php echo $rfi['RifID']; ?>">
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
                    <h5 class="modal-title">Add New RFI</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="mb-3">
                            <label class="form-label">Contract</label>
                            <select class="form-select" name="contractID" required>
                                <?php foreach ($contracts as $contract): ?>
                                    <option value="<?php echo htmlspecialchars($contract['ContractID']); ?>"><?php echo htmlspecialchars($contract['ContractName']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">RFI Reference</label>
                            <input type="text" class="form-control" name="rifRef" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">RFI Date</label>
                            <input type="date" class="form-control" name="rifDate" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">RFI Description</label>
                            <textarea class="form-control" name="rifDescription" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">RFI Status</label>
                            <select class="form-select" name="rifStatus">
                                <option value="Pending">Pending</option>
                                <option value="Approved">Approved</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create RFI</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
