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
        $interinPayDate = sanitizeInput($_POST['interinPayDate']);
        $interinPaymentRef = sanitizeInput($_POST['interinPaymentRef']);
        $interinPaymentAmount = sanitizeInput($_POST['interinPaymentAmount']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO interinpayments (ContractID, InterinPayDate, InterinPaymentRef, InterinPaymentAmount) VALUES (?, ?, ?, ?)");
            $stmt->execute([$contractID, $interinPayDate, $interinPaymentRef, $interinPaymentAmount]);
            $message = 'Interin Payment created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating interin payment: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $interinPaymentID = $_POST['interinPaymentID'];
        $contractID = sanitizeInput($_POST['contractID']);
        $interinPayDate = sanitizeInput($_POST['interinPayDate']);
        $interinPaymentRef = sanitizeInput($_POST['interinPaymentRef']);
        $interinPaymentAmount = sanitizeInput($_POST['interinPaymentAmount']);
        
        try {
            $stmt = $pdo->prepare("UPDATE interinpayments SET ContractID = ?, InterinPayDate = ?, InterinPaymentRef = ?, InterinPaymentAmount = ? WHERE InterinPaymentID = ?");
            $stmt->execute([$contractID, $interinPayDate, $interinPaymentRef, $interinPaymentAmount, $interinPaymentID]);
            $message = 'Interin Payment updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating interin payment: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $interinPaymentID = $_POST['interinPaymentID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM interinpayments WHERE InterinPaymentID = ?");
            $stmt->execute([$interinPaymentID]);
            $message = 'Interin Payment deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting interin payment: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT ip.*, c.ContractName FROM interinpayments ip LEFT JOIN contracts c ON ip.ContractID = c.ContractID ORDER BY ip.created_at DESC");
    $payments = $stmt->fetchAll();
} catch(PDOException $e) {
    $payments = [];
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
    <title>Interin Payments - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-currency-dollar"></i> Interin Payments Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Payment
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
                                <th>Payment Date</th>
                                <th>Reference</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($payment['InterinPaymentID']); ?></td>
                                <td><?php echo htmlspecialchars($payment['ContractName'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($payment['InterinPayDate']); ?></td>
                                <td><?php echo htmlspecialchars($payment['InterinPaymentRef']); ?></td>
                                <td><?php echo number_format($payment['InterinPaymentAmount'], 2); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $payment['InterinPaymentID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $payment['InterinPaymentID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $payment['InterinPaymentID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Interin Payment</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="interinPaymentID" value="<?php echo $payment['InterinPaymentID']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Contract</label>
                                                    <select class="form-select" name="contractID" required>
                                                        <?php foreach ($contracts as $contract): ?>
                                                            <option value="<?php echo htmlspecialchars($contract['ContractID']); ?>" <?php echo $payment['ContractID'] == $contract['ContractID'] ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($contract['ContractName']); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Payment Date</label>
                                                    <input type="date" class="form-control" name="interinPayDate" value="<?php echo htmlspecialchars($payment['InterinPayDate']); ?>" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Payment Reference</label>
                                                    <input type="text" class="form-control" name="interinPaymentRef" value="<?php echo htmlspecialchars($payment['InterinPaymentRef']); ?>" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Amount</label>
                                                    <input type="number" step="0.01" class="form-control" name="interinPaymentAmount" value="<?php echo htmlspecialchars($payment['InterinPaymentAmount']); ?>" required>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Payment</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $payment['InterinPaymentID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Interin Payment</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this payment?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="interinPaymentID" value="<?php echo $payment['InterinPaymentID']; ?>">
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
                    <h5 class="modal-title">Add New Interin Payment</h5>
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
                            <label class="form-label">Payment Date</label>
                            <input type="date" class="form-control" name="interinPayDate" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Payment Reference</label>
                            <input type="text" class="form-control" name="interinPaymentRef" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" class="form-control" name="interinPaymentAmount" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Payment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
