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
        $nonConformitieRef = sanitizeInput($_POST['nonConformitieRef']);
        $projectName = sanitizeInput($_POST['projectName']);
        $disciplineType = sanitizeInput($_POST['disciplineType']);
        $nonConformitieDescription = sanitizeInput($_POST['nonConformitieDescription']);
        $nonConformitieDate = sanitizeInput($_POST['nonConformitieDate']);
        $nonConformitieTime = sanitizeInput($_POST['nonConformitieTime']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO nonconformities (NonConformitieRef, ProjectName, DisciplineType, NonConformitieDescription, NonConformitieDate, NonConformitieTime) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nonConformitieRef, $projectName, $disciplineType, $nonConformitieDescription, $nonConformitieDate, $nonConformitieTime]);
            $message = 'Non-Conformity created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating non-conformity: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $nonconformitieID = $_POST['nonconformitieID'];
        $nonConformitieRef = sanitizeInput($_POST['nonConformitieRef']);
        $projectName = sanitizeInput($_POST['projectName']);
        $disciplineType = sanitizeInput($_POST['disciplineType']);
        $nonConformitieDescription = sanitizeInput($_POST['nonConformitieDescription']);
        $nonConformitieDate = sanitizeInput($_POST['nonConformitieDate']);
        $nonConformitieTime = sanitizeInput($_POST['nonConformitieTime']);
        
        try {
            $stmt = $pdo->prepare("UPDATE nonconformities SET NonConformitieRef = ?, ProjectName = ?, DisciplineType = ?, NonConformitieDescription = ?, NonConformitieDate = ?, NonConformitieTime = ? WHERE NonconformitieID = ?");
            $stmt->execute([$nonConformitieRef, $projectName, $disciplineType, $nonConformitieDescription, $nonConformitieDate, $nonConformitieTime, $nonconformitieID]);
            $message = 'Non-Conformity updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating non-conformity: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $nonconformitieID = $_POST['nonconformitieID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM nonconformities WHERE NonconformitieID = ?");
            $stmt->execute([$nonconformitieID]);
            $message = 'Non-Conformity deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting non-conformity: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM nonconformities ORDER BY created_at DESC");
    $nonconformities = $stmt->fetchAll();
} catch(PDOException $e) {
    $nonconformities = [];
}

try {
    $stmt = $pdo->query("SELECT ProjName FROM projects");
    $projects = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $projects = [];
}

try {
    $stmt = $pdo->query("SELECT DisciplineType FROM disciplines");
    $disciplines = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $disciplines = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Non-Conformities - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-exclamation-triangle"></i> Non-Conformities Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Non-Conformity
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
                                <th>Reference</th>
                                <th>Project</th>
                                <th>Discipline</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Time to Solve (days)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($nonconformities as $nc): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($nc['NonconformitieID']); ?></td>
                                <td><?php echo htmlspecialchars($nc['NonConformitieRef']); ?></td>
                                <td><?php echo htmlspecialchars($nc['ProjectName']); ?></td>
                                <td><?php echo htmlspecialchars($nc['DisciplineType']); ?></td>
                                <td><?php echo htmlspecialchars(substr($nc['NonConformitieDescription'], 0, 40)); ?>...</td>
                                <td><?php echo htmlspecialchars($nc['NonConformitieDate']); ?></td>
                                <td><?php echo htmlspecialchars($nc['NonConformitieTime']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $nc['NonconformitieID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $nc['NonconformitieID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $nc['NonconformitieID']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Non-Conformity</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="nonconformitieID" value="<?php echo $nc['NonconformitieID']; ?>">
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Non-Conformity Reference</label>
                                                        <input type="text" class="form-control" name="nonConformitieRef" value="<?php echo htmlspecialchars($nc['NonConformitieRef']); ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Project Name</label>
                                                        <select class="form-select" name="projectName" required>
                                                            <?php foreach ($projects as $project): ?>
                                                                <option value="<?php echo htmlspecialchars($project); ?>" <?php echo $nc['ProjectName'] == $project ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($project); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Discipline Type</label>
                                                        <select class="form-select" name="disciplineType" required>
                                                            <?php foreach ($disciplines as $disc): ?>
                                                                <option value="<?php echo htmlspecialchars($disc); ?>" <?php echo $nc['DisciplineType'] == $disc ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($disc); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Non-Conformity Date</label>
                                                        <input type="date" class="form-control" name="nonConformitieDate" value="<?php echo htmlspecialchars($nc['NonConformitieDate']); ?>" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Non-Conformity Description</label>
                                                    <textarea class="form-control" name="nonConformitieDescription" rows="3"><?php echo htmlspecialchars($nc['NonConformitieDescription']); ?></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Time to Solve (days)</label>
                                                    <input type="number" class="form-control" name="nonConformitieTime" value="<?php echo htmlspecialchars($nc['NonConformitieTime']); ?>" required>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Non-Conformity</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $nc['NonconformitieID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Non-Conformity</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this non-conformity?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="nonconformitieID" value="<?php echo $nc['NonconformitieID']; ?>">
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
                    <h5 class="modal-title">Add New Non-Conformity</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Non-Conformity Reference</label>
                                <input type="text" class="form-control" name="nonConformitieRef" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Project Name</label>
                                <select class="form-select" name="projectName" required>
                                    <?php foreach ($projects as $project): ?>
                                        <option value="<?php echo htmlspecialchars($project); ?>"><?php echo htmlspecialchars($project); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Discipline Type</label>
                                <select class="form-select" name="disciplineType" required>
                                    <?php foreach ($disciplines as $disc): ?>
                                        <option value="<?php echo htmlspecialchars($disc); ?>"><?php echo htmlspecialchars($disc); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Non-Conformity Date</label>
                                <input type="date" class="form-control" name="nonConformitieDate" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Non-Conformity Description</label>
                            <textarea class="form-control" name="nonConformitieDescription" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Time to Solve (days)</label>
                            <input type="number" class="form-control" name="nonConformitieTime" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Non-Conformity</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
