<?php
require_once 'includes/config.php';
requireLogin();

if (!in_array($_SESSION['user_type'], ['Admin', 'ProjectManager'])) {
    header("Location: index.php");
    exit();
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $contractRef = sanitizeInput($_POST['contractRef']);
        $projectName = sanitizeInput($_POST['projectName']);
        $contractName = sanitizeInput($_POST['contractName']);
        $contractAmount = sanitizeInput($_POST['contractAmount']);
        $contractDescription = sanitizeInput($_POST['contractDescription']);
        $contractDuration = sanitizeInput($_POST['contractDuration']);
        $contractStartDate = sanitizeInput($_POST['contractStartDate']);
        $contractorName = sanitizeInput($_POST['contractorName']);
        $projName = sanitizeInput($_POST['projName']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO contracts (ContractRef, ProjectName, ContractName, ContractAmount, ContractDescription, ContractDuration, ContractStartDate, ContractorName, ProjName) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$contractRef, $projectName, $contractName, $contractAmount, $contractDescription, $contractDuration, $contractStartDate, $contractorName, $projName]);
            $message = 'Contract created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating contract: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $contractID = $_POST['contractID'];
        $contractRef = sanitizeInput($_POST['contractRef']);
        $projectName = sanitizeInput($_POST['projectName']);
        $contractName = sanitizeInput($_POST['contractName']);
        $contractAmount = sanitizeInput($_POST['contractAmount']);
        $contractDescription = sanitizeInput($_POST['contractDescription']);
        $contractDuration = sanitizeInput($_POST['contractDuration']);
        $contractStartDate = sanitizeInput($_POST['contractStartDate']);
        $contractorName = sanitizeInput($_POST['contractorName']);
        $projName = sanitizeInput($_POST['projName']);
        
        try {
            $stmt = $pdo->prepare("UPDATE contracts SET ContractRef = ?, ProjectName = ?, ContractName = ?, ContractAmount = ?, ContractDescription = ?, ContractDuration = ?, ContractStartDate = ?, ContractorName = ?, ProjName = ? WHERE ContractID = ?");
            $stmt->execute([$contractRef, $projectName, $contractName, $contractAmount, $contractDescription, $contractDuration, $contractStartDate, $contractorName, $projName, $contractID]);
            $message = 'Contract updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating contract: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $contractID = $_POST['contractID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM contracts WHERE ContractID = ?");
            $stmt->execute([$contractID]);
            $message = 'Contract deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting contract: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM contracts ORDER BY created_at DESC");
    $contracts = $stmt->fetchAll();
} catch(PDOException $e) {
    $contracts = [];
}

try {
    $stmt = $pdo->query("SELECT ProjName FROM projects");
    $projects = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $projects = [];
}

try {
    $stmt = $pdo->query("SELECT ContractortName FROM contractors");
    $contractors = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $contractors = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contracts - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-file-earmark-text"></i> Contracts Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Contract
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
                                <th>Ref</th>
                                <th>Contract Name</th>
                                <th>Project</th>
                                <th>Contractor</th>
                                <th>Amount</th>
                                <th>Duration</th>
                                <th>Start Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contracts as $contract): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($contract['ContractID']); ?></td>
                                <td><?php echo htmlspecialchars($contract['ContractRef']); ?></td>
                                <td><?php echo htmlspecialchars($contract['ContractName']); ?></td>
                                <td><?php echo htmlspecialchars($contract['ProjectName']); ?></td>
                                <td><?php echo htmlspecialchars($contract['ContractorName']); ?></td>
                                <td><?php echo number_format($contract['ContractAmount'], 2); ?></td>
                                <td><?php echo htmlspecialchars($contract['ContractDuration']); ?> days</td>
                                <td><?php echo htmlspecialchars($contract['ContractStartDate']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $contract['ContractID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $contract['ContractID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $contract['ContractID']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Contract</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="contractID" value="<?php echo $contract['ContractID']; ?>">
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Contract Ref</label>
                                                        <input type="text" class="form-control" name="contractRef" value="<?php echo htmlspecialchars($contract['ContractRef']); ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Contract Name</label>
                                                        <input type="text" class="form-control" name="contractName" value="<?php echo htmlspecialchars($contract['ContractName']); ?>" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Project Name</label>
                                                        <select class="form-select" name="projectName" required>
                                                            <?php foreach ($projects as $proj): ?>
                                                                <option value="<?php echo htmlspecialchars($proj); ?>" <?php echo $contract['ProjectName'] == $proj ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($proj); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Contractor Name</label>
                                                        <select class="form-select" name="contractorName" required>
                                                            <?php foreach ($contractors as $cont): ?>
                                                                <option value="<?php echo htmlspecialchars($cont); ?>" <?php echo $contract['ContractorName'] == $cont ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($cont); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Project Name (for reference)</label>
                                                    <select class="form-select" name="projName" required>
                                                        <?php foreach ($projects as $proj): ?>
                                                            <option value="<?php echo htmlspecialchars($proj); ?>" <?php echo $contract['ProjName'] == $proj ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($proj); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Contract Amount</label>
                                                        <input type="number" step="0.01" class="form-control" name="contractAmount" value="<?php echo htmlspecialchars($contract['ContractAmount']); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Duration (days)</label>
                                                        <input type="number" class="form-control" name="contractDuration" value="<?php echo htmlspecialchars($contract['ContractDuration']); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Start Date</label>
                                                        <input type="date" class="form-control" name="contractStartDate" value="<?php echo htmlspecialchars($contract['ContractStartDate']); ?>">
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Contract Description</label>
                                                    <textarea class="form-control" name="contractDescription" rows="3"><?php echo htmlspecialchars($contract['ContractDescription']); ?></textarea>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Contract</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $contract['ContractID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Contract</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this contract?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="contractID" value="<?php echo $contract['ContractID']; ?>">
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
                    <h5 class="modal-title">Add New Contract</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contract Ref</label>
                                <input type="text" class="form-control" name="contractRef" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contract Name</label>
                                <input type="text" class="form-control" name="contractName" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Project Name</label>
                                <select class="form-select" name="projectName" required>
                                    <?php foreach ($projects as $proj): ?>
                                        <option value="<?php echo htmlspecialchars($proj); ?>"><?php echo htmlspecialchars($proj); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contractor Name</label>
                                <select class="form-select" name="contractorName" required>
                                    <?php foreach ($contractors as $cont): ?>
                                        <option value="<?php echo htmlspecialchars($cont); ?>"><?php echo htmlspecialchars($cont); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Project Name (for reference)</label>
                            <select class="form-select" name="projName" required>
                                <?php foreach ($projects as $proj): ?>
                                    <option value="<?php echo htmlspecialchars($proj); ?>"><?php echo htmlspecialchars($proj); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Contract Amount</label>
                                <input type="number" step="0.01" class="form-control" name="contractAmount">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Duration (days)</label>
                                <input type="number" class="form-control" name="contractDuration">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="contractStartDate">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contract Description</label>
                            <textarea class="form-control" name="contractDescription" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Contract</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
