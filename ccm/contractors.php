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
        $contractorRef = sanitizeInput($_POST['contractorRef']);
        $contractorName = sanitizeInput($_POST['contractorName']);
        $contractorScope = sanitizeInput($_POST['contractorScope']);
        $contractorAddress = sanitizeInput($_POST['contractorAddress']);
        $contractorRep = sanitizeInput($_POST['contractorRep']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO contractors (ContractorRef, ContractortName, ContractorScope, ContractorAddress, ContractorRep) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$contractorRef, $contractorName, $contractorScope, $contractorAddress, $contractorRep]);
            $message = 'Contractor created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating contractor: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $contractorID = $_POST['contractorID'];
        $contractorRef = sanitizeInput($_POST['contractorRef']);
        $contractorName = sanitizeInput($_POST['contractorName']);
        $contractorScope = sanitizeInput($_POST['contractorScope']);
        $contractorAddress = sanitizeInput($_POST['contractorAddress']);
        $contractorRep = sanitizeInput($_POST['contractorRep']);
        
        try {
            $stmt = $pdo->prepare("UPDATE contractors SET ContractorRef = ?, ContractortName = ?, ContractorScope = ?, ContractorAddress = ?, ContractorRep = ? WHERE ContractorID = ?");
            $stmt->execute([$contractorRef, $contractorName, $contractorScope, $contractorAddress, $contractorRep, $contractorID]);
            $message = 'Contractor updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating contractor: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $contractorID = $_POST['contractorID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM contractors WHERE ContractorID = ?");
            $stmt->execute([$contractorID]);
            $message = 'Contractor deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting contractor: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM contractors ORDER BY created_at DESC");
    $contractors = $stmt->fetchAll();
} catch(PDOException $e) {
    $contractors = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contractors - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-person-workspace"></i> Contractors Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Contractor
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
                                <th>Contractor Name</th>
                                <th>Scope</th>
                                <th>Address</th>
                                <th>Representative</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contractors as $contractor): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($contractor['ContractorID']); ?></td>
                                <td><?php echo htmlspecialchars($contractor['ContractorRef']); ?></td>
                                <td><?php echo htmlspecialchars($contractor['ContractortName']); ?></td>
                                <td><?php echo htmlspecialchars(substr($contractor['ContractorScope'], 0, 30)); ?>...</td>
                                <td><?php echo htmlspecialchars(substr($contractor['ContractorAddress'], 0, 30)); ?>...</td>
                                <td><?php echo htmlspecialchars($contractor['ContractorRep']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $contractor['ContractorID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $contractor['ContractorID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $contractor['ContractorID']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Contractor</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="contractorID" value="<?php echo $contractor['ContractorID']; ?>">
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Contractor Ref</label>
                                                        <input type="text" class="form-control" name="contractorRef" value="<?php echo htmlspecialchars($contractor['ContractorRef']); ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Contractor Name</label>
                                                        <input type="text" class="form-control" name="contractorName" value="<?php echo htmlspecialchars($contractor['ContractortName']); ?>" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Contractor Scope</label>
                                                    <textarea class="form-control" name="contractorScope" rows="3"><?php echo htmlspecialchars($contractor['ContractorScope']); ?></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Contractor Address</label>
                                                    <textarea class="form-control" name="contractorAddress" rows="2"><?php echo htmlspecialchars($contractor['ContractorAddress']); ?></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Contractor Representative</label>
                                                    <input type="text" class="form-control" name="contractorRep" value="<?php echo htmlspecialchars($contractor['ContractorRep']); ?>">
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Contractor</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $contractor['ContractorID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Contractor</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this contractor?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="contractorID" value="<?php echo $contractor['ContractorID']; ?>">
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
                    <h5 class="modal-title">Add New Contractor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contractor Ref</label>
                                <input type="text" class="form-control" name="contractorRef" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contractor Name</label>
                                <input type="text" class="form-control" name="contractorName" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contractor Scope</label>
                            <textarea class="form-control" name="contractorScope" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contractor Address</label>
                            <textarea class="form-control" name="contractorAddress" rows="2"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contractor Representative</label>
                            <input type="text" class="form-control" name="contractorRep">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Contractor</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
