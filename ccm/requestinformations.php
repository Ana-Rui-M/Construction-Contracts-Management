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
        $requestInformationRef = sanitizeInput($_POST['requestInformationRef']);
        $projectName = sanitizeInput($_POST['projectName']);
        $disciplineType = sanitizeInput($_POST['disciplineType']);
        $requestInformationDescription = sanitizeInput($_POST['requestInformationDescription']);
        $requestInformationDate = sanitizeInput($_POST['requestInformationDate']);
        $requestInformationTime = sanitizeInput($_POST['requestInformationTime']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO requestinformations (RequestInformationRef, ProjectName, DisciplineType, RequestInformationDescription, RequestInformationDate, RequestInformationTime) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$requestInformationRef, $projectName, $disciplineType, $requestInformationDescription, $requestInformationDate, $requestInformationTime]);
            $message = 'Request Information created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating request information: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $requestInformationID = $_POST['requestInformationID'];
        $requestInformationRef = sanitizeInput($_POST['requestInformationRef']);
        $projectName = sanitizeInput($_POST['projectName']);
        $disciplineType = sanitizeInput($_POST['disciplineType']);
        $requestInformationDescription = sanitizeInput($_POST['requestInformationDescription']);
        $requestInformationDate = sanitizeInput($_POST['requestInformationDate']);
        $requestInformationTime = sanitizeInput($_POST['requestInformationTime']);
        
        try {
            $stmt = $pdo->prepare("UPDATE requestinformations SET RequestInformationRef = ?, ProjectName = ?, DisciplineType = ?, RequestInformationDescription = ?, RequestInformationDate = ?, RequestInformationTime = ? WHERE RequestInformationID = ?");
            $stmt->execute([$requestInformationRef, $projectName, $disciplineType, $requestInformationDescription, $requestInformationDate, $requestInformationTime, $requestInformationID]);
            $message = 'Request Information updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating request information: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $requestInformationID = $_POST['requestInformationID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM requestinformations WHERE RequestInformationID = ?");
            $stmt->execute([$requestInformationID]);
            $message = 'Request Information deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting request information: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM requestinformations ORDER BY created_at DESC");
    $requestInformations = $stmt->fetchAll();
} catch(PDOException $e) {
    $requestInformations = [];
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
    <title>Request Informations - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-info-circle"></i> Request Informations Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Request Information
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
                                <th>Time to Reply (days)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requestInformations as $ri): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($ri['RequestInformationID']); ?></td>
                                <td><?php echo htmlspecialchars($ri['RequestInformationRef']); ?></td>
                                <td><?php echo htmlspecialchars($ri['ProjectName']); ?></td>
                                <td><?php echo htmlspecialchars($ri['DisciplineType']); ?></td>
                                <td><?php echo htmlspecialchars(substr($ri['RequestInformationDescription'], 0, 40)); ?>...</td>
                                <td><?php echo htmlspecialchars($ri['RequestInformationDate']); ?></td>
                                <td><?php echo htmlspecialchars($ri['RequestInformationTime']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $ri['RequestInformationID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $ri['RequestInformationID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $ri['RequestInformationID']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Request Information</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="requestInformationID" value="<?php echo $ri['RequestInformationID']; ?>">
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Request Information Reference</label>
                                                        <input type="text" class="form-control" name="requestInformationRef" value="<?php echo htmlspecialchars($ri['RequestInformationRef']); ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Project Name</label>
                                                        <select class="form-select" name="projectName" required>
                                                            <?php foreach ($projects as $project): ?>
                                                                <option value="<?php echo htmlspecialchars($project); ?>" <?php echo $ri['ProjectName'] == $project ? 'selected' : ''; ?>>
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
                                                                <option value="<?php echo htmlspecialchars($disc); ?>" <?php echo $ri['DisciplineType'] == $disc ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($disc); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Request Information Date</label>
                                                        <input type="date" class="form-control" name="requestInformationDate" value="<?php echo htmlspecialchars($ri['RequestInformationDate']); ?>" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Request Information Description</label>
                                                    <textarea class="form-control" name="requestInformationDescription" rows="3"><?php echo htmlspecialchars($ri['RequestInformationDescription']); ?></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Time to Reply (days)</label>
                                                    <input type="number" class="form-control" name="requestInformationTime" value="<?php echo htmlspecialchars($ri['RequestInformationTime']); ?>" required>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Request Information</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $ri['RequestInformationID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Request Information</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this request information?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="requestInformationID" value="<?php echo $ri['RequestInformationID']; ?>">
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
                    <h5 class="modal-title">Add New Request Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Request Information Reference</label>
                                <input type="text" class="form-control" name="requestInformationRef" required>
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
                                <label class="form-label">Request Information Date</label>
                                <input type="date" class="form-control" name="requestInformationDate" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Request Information Description</label>
                            <textarea class="form-control" name="requestInformationDescription" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Time to Reply (days)</label>
                            <input type="number" class="form-control" name="requestInformationTime" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Request Information</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
