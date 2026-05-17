<?php
require_once 'includes/config.php';
requireLogin();

if (!in_array($_SESSION['user_type'], ['Admin', 'SiteEngineer'])) {
    header("Location: index.php");
    exit();
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $contractName = sanitizeInput($_POST['contractName']);
        $emissionType = sanitizeInput($_POST['emissionType']);
        $approvalDate = sanitizeInput($_POST['approvalDate']);
        $approvalType = sanitizeInput($_POST['approvalType']);
        $approvalCondition = sanitizeInput($_POST['approvalCondition']);
        $nonApprovedReason = sanitizeInput($_POST['nonApprovedReason']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO approvals (ContractName, emissionType, approvalDate, ApprovalType, ApprovalCondition, NonApprovedReason) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$contractName, $emissionType, $approvalDate, $approvalType, $approvalCondition, $nonApprovedReason]);
            $message = 'Approval created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating approval: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $approvalID = $_POST['approvalID'];
        $contractName = sanitizeInput($_POST['contractName']);
        $emissionType = sanitizeInput($_POST['emissionType']);
        $approvalDate = sanitizeInput($_POST['approvalDate']);
        $approvalType = sanitizeInput($_POST['approvalType']);
        $approvalCondition = sanitizeInput($_POST['approvalCondition']);
        $nonApprovedReason = sanitizeInput($_POST['nonApprovedReason']);
        
        try {
            $stmt = $pdo->prepare("UPDATE approvals SET ContractName = ?, emissionType = ?, approvalDate = ?, ApprovalType = ?, ApprovalCondition = ?, NonApprovedReason = ? WHERE ApprovalID = ?");
            $stmt->execute([$contractName, $emissionType, $approvalDate, $approvalType, $approvalCondition, $nonApprovedReason, $approvalID]);
            $message = 'Approval updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating approval: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $approvalID = $_POST['approvalID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM approvals WHERE ApprovalID = ?");
            $stmt->execute([$approvalID]);
            $message = 'Approval deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting approval: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM approvals ORDER BY created_at DESC");
    $approvals = $stmt->fetchAll();
} catch(PDOException $e) {
    $approvals = [];
}

try {
    $stmt = $pdo->query("SELECT ContractName FROM contracts");
    $contracts = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $contracts = [];
}

try {
    $stmt = $pdo->query("SELECT EmissionType FROM emissions");
    $emissions = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $emissions = [];
}

try {
    $stmt = $pdo->query("SELECT ApprovalType FROM approvaltypes");
    $approvalTypes = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $approvalTypes = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approvals - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-check-circle"></i> Approvals Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Approval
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
                                <th>Emission Type</th>
                                <th>Approval Date</th>
                                <th>Approval Type</th>
                                <th>Condition</th>
                                <th>Non-Approved Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($approvals as $approval): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($approval['ApprovalID']); ?></td>
                                <td><?php echo htmlspecialchars($approval['ContractName']); ?></td>
                                <td><?php echo htmlspecialchars($approval['emissionType']); ?></td>
                                <td><?php echo htmlspecialchars($approval['approvalDate']); ?></td>
                                <td><span class="badge bg-<?php echo $approval['ApprovalType'] == 'Approved' ? 'success' : ($approval['ApprovalType'] == 'Not Approved' ? 'danger' : 'warning'); ?>"><?php echo htmlspecialchars($approval['ApprovalType']); ?></span></td>
                                <td><?php echo htmlspecialchars(substr($approval['ApprovalCondition'], 0, 30)); ?>...</td>
                                <td><?php echo htmlspecialchars(substr($approval['NonApprovedReason'], 0, 30)); ?>...</td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $approval['ApprovalID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $approval['ApprovalID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $approval['ApprovalID']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Approval</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="approvalID" value="<?php echo $approval['ApprovalID']; ?>">
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Contract Name</label>
                                                        <select class="form-select" name="contractName" required>
                                                            <?php foreach ($contracts as $contract): ?>
                                                                <option value="<?php echo htmlspecialchars($contract); ?>" <?php echo $approval['ContractName'] == $contract ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($contract); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Emission Type</label>
                                                        <select class="form-select" name="emissionType" required>
                                                            <?php foreach ($emissions as $emission): ?>
                                                                <option value="<?php echo htmlspecialchars($emission); ?>" <?php echo $approval['emissionType'] == $emission ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($emission); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Approval Date</label>
                                                        <input type="date" class="form-control" name="approvalDate" value="<?php echo htmlspecialchars($approval['approvalDate']); ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Approval Type</label>
                                                        <select class="form-select" name="approvalType" required>
                                                            <?php foreach ($approvalTypes as $type): ?>
                                                                <option value="<?php echo htmlspecialchars($type); ?>" <?php echo $approval['ApprovalType'] == $type ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($type); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Approval Condition</label>
                                                    <textarea class="form-control" name="approvalCondition" rows="3"><?php echo htmlspecialchars($approval['ApprovalCondition']); ?></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Non-Approved Reason</label>
                                                    <textarea class="form-control" name="nonApprovedReason" rows="3"><?php echo htmlspecialchars($approval['NonApprovedReason']); ?></textarea>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Approval</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $approval['ApprovalID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Approval</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this approval?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="approvalID" value="<?php echo $approval['ApprovalID']; ?>">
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
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Approval</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contract Name</label>
                                <select class="form-select" name="contractName" required>
                                    <?php foreach ($contracts as $contract): ?>
                                        <option value="<?php echo htmlspecialchars($contract); ?>"><?php echo htmlspecialchars($contract); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Emission Type</label>
                                <select class="form-select" name="emissionType" required>
                                    <?php foreach ($emissions as $emission): ?>
                                        <option value="<?php echo htmlspecialchars($emission); ?>"><?php echo htmlspecialchars($emission); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Approval Date</label>
                                <input type="date" class="form-control" name="approvalDate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Approval Type</label>
                                <select class="form-select" name="approvalType" required>
                                    <?php foreach ($approvalTypes as $type): ?>
                                        <option value="<?php echo htmlspecialchars($type); ?>"><?php echo htmlspecialchars($type); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Approval Condition</label>
                            <textarea class="form-control" name="approvalCondition" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Non-Approved Reason</label>
                            <textarea class="form-control" name="nonApprovedReason" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Approval</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
