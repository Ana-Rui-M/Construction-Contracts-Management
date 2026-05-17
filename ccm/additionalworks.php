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
        $additionalRef = sanitizeInput($_POST['additionalRef']);
        $additionalSource = sanitizeInput($_POST['additionalSource']);
        $additionalAmount = sanitizeInput($_POST['additionalAmount']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO additionalworks (ContractName, AdditionalRef, AdditionalSource, AdditionalAmount) VALUES (?, ?, ?, ?)");
            $stmt->execute([$contractName, $additionalRef, $additionalSource, $additionalAmount]);
            $message = 'Additional Work created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating additional work: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $additionalID = $_POST['additionalID'];
        $contractName = sanitizeInput($_POST['contractName']);
        $additionalRef = sanitizeInput($_POST['additionalRef']);
        $additionalSource = sanitizeInput($_POST['additionalSource']);
        $additionalAmount = sanitizeInput($_POST['additionalAmount']);
        
        try {
            $stmt = $pdo->prepare("UPDATE additionalworks SET ContractName = ?, AdditionalRef = ?, AdditionalSource = ?, AdditionalAmount = ? WHERE AdditionalID = ?");
            $stmt->execute([$contractName, $additionalRef, $additionalSource, $additionalAmount, $additionalID]);
            $message = 'Additional Work updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating additional work: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $additionalID = $_POST['additionalID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM additionalworks WHERE AdditionalID = ?");
            $stmt->execute([$additionalID]);
            $message = 'Additional Work deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting additional work: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM additionalworks ORDER BY created_at DESC");
    $additionalWorks = $stmt->fetchAll();
} catch(PDOException $e) {
    $additionalWorks = [];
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
    <title>Additional Works - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-plus-circle"></i> Additional Works Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Additional Work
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
                                <th>Source</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($additionalWorks as $work): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($work['AdditionalID']); ?></td>
                                <td><?php echo htmlspecialchars($work['ContractName']); ?></td>
                                <td><?php echo htmlspecialchars($work['AdditionalRef']); ?></td>
                                <td><?php echo htmlspecialchars($work['AdditionalSource']); ?></td>
                                <td><?php echo number_format($work['AdditionalAmount'], 2); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $work['AdditionalID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $work['AdditionalID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $work['AdditionalID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Additional Work</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="additionalID" value="<?php echo $work['AdditionalID']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Contract Name</label>
                                                    <select class="form-select" name="contractName" required>
                                                        <?php foreach ($contracts as $contract): ?>
                                                            <option value="<?php echo htmlspecialchars($contract); ?>" <?php echo $work['ContractName'] == $contract ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($contract); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Additional Reference</label>
                                                    <input type="text" class="form-control" name="additionalRef" value="<?php echo htmlspecialchars($work['AdditionalRef']); ?>" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Additional Source</label>
                                                    <input type="text" class="form-control" name="additionalSource" value="<?php echo htmlspecialchars($work['AdditionalSource']); ?>">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Additional Amount</label>
                                                    <input type="number" step="0.01" class="form-control" name="additionalAmount" value="<?php echo htmlspecialchars($work['AdditionalAmount']); ?>" required>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Additional Work</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $work['AdditionalID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Additional Work</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this additional work?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="additionalID" value="<?php echo $work['AdditionalID']; ?>">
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
                    <h5 class="modal-title">Add New Additional Work</h5>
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
                            <label class="form-label">Additional Reference</label>
                            <input type="text" class="form-control" name="additionalRef" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Additional Source</label>
                            <input type="text" class="form-control" name="additionalSource">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Additional Amount</label>
                            <input type="number" step="0.01" class="form-control" name="additionalAmount" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Additional Work</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
