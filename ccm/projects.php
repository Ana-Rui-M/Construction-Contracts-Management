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
        $projRef = sanitizeInput($_POST['projRef']);
        $siteName = sanitizeInput($_POST['siteName']);
        $projName = sanitizeInput($_POST['projName']);
        $projAddress = sanitizeInput($_POST['projAddress']);
        $projEmployer = sanitizeInput($_POST['projEmployer']);
        $projDescription = sanitizeInput($_POST['projDescription']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO projects (ProjRef, SiteName, ProjName, ProjAddress, ProjEmployer, ProjDescription) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$projRef, $siteName, $projName, $projAddress, $projEmployer, $projDescription]);
            $message = 'Project created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating project: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $projID = $_POST['projID'];
        $projRef = sanitizeInput($_POST['projRef']);
        $siteName = sanitizeInput($_POST['siteName']);
        $projName = sanitizeInput($_POST['projName']);
        $projAddress = sanitizeInput($_POST['projAddress']);
        $projEmployer = sanitizeInput($_POST['projEmployer']);
        $projDescription = sanitizeInput($_POST['projDescription']);
        
        try {
            $stmt = $pdo->prepare("UPDATE projects SET ProjRef = ?, SiteName = ?, ProjName = ?, ProjAddress = ?, ProjEmployer = ?, ProjDescription = ? WHERE ProjID = ?");
            $stmt->execute([$projRef, $siteName, $projName, $projAddress, $projEmployer, $projDescription, $projID]);
            $message = 'Project updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating project: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $projID = $_POST['projID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM projects WHERE ProjID = ?");
            $stmt->execute([$projID]);
            $message = 'Project deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting project: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
    $projects = $stmt->fetchAll();
} catch(PDOException $e) {
    $projects = [];
}

try {
    $stmt = $pdo->query("SELECT SiteName FROM sites");
    $sites = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $sites = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-diagram-3"></i> Projects Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Project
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
                                <th>Site</th>
                                <th>Project Name</th>
                                <th>Address</th>
                                <th>Employer</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $project): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($project['ProjID']); ?></td>
                                <td><?php echo htmlspecialchars($project['ProjRef']); ?></td>
                                <td><?php echo htmlspecialchars($project['SiteName']); ?></td>
                                <td><?php echo htmlspecialchars($project['ProjName']); ?></td>
                                <td><?php echo htmlspecialchars(substr($project['ProjAddress'], 0, 30)); ?>...</td>
                                <td><?php echo htmlspecialchars($project['ProjEmployer']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $project['ProjID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $project['ProjID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $project['ProjID']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Project</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="projID" value="<?php echo $project['ProjID']; ?>">
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Project Ref</label>
                                                        <input type="text" class="form-control" name="projRef" value="<?php echo htmlspecialchars($project['ProjRef']); ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Site Name</label>
                                                        <select class="form-select" name="siteName" required>
                                                            <?php foreach ($sites as $site): ?>
                                                                <option value="<?php echo htmlspecialchars($site); ?>" <?php echo $project['SiteName'] == $site ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($site); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Project Name</label>
                                                    <input type="text" class="form-control" name="projName" value="<?php echo htmlspecialchars($project['ProjName']); ?>" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Project Address</label>
                                                    <textarea class="form-control" name="projAddress" rows="2"><?php echo htmlspecialchars($project['ProjAddress']); ?></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Project Employer</label>
                                                    <input type="text" class="form-control" name="projEmployer" value="<?php echo htmlspecialchars($project['ProjEmployer']); ?>">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Project Description</label>
                                                    <textarea class="form-control" name="projDescription" rows="3"><?php echo htmlspecialchars($project['ProjDescription']); ?></textarea>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Project</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $project['ProjID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Project</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this project?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="projID" value="<?php echo $project['ProjID']; ?>">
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
                    <h5 class="modal-title">Add New Project</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Project Ref</label>
                                <input type="text" class="form-control" name="projRef" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Site Name</label>
                                <select class="form-select" name="siteName" required>
                                    <?php foreach ($sites as $site): ?>
                                        <option value="<?php echo htmlspecialchars($site); ?>"><?php echo htmlspecialchars($site); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Project Name</label>
                            <input type="text" class="form-control" name="projName" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Project Address</label>
                            <textarea class="form-control" name="projAddress" rows="2"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Project Employer</label>
                            <input type="text" class="form-control" name="projEmployer">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Project Description</label>
                            <textarea class="form-control" name="projDescription" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Project</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
