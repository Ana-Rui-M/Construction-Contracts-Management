<?php
require_once 'includes/config.php';
requireLogin();

// Check permission
if (!in_array($_SESSION['user_type'], ['Admin', 'ProjectManager'])) {
    header("Location: index.php");
    exit();
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $siteRef = sanitizeInput($_POST['siteRef']);
        $siteName = sanitizeInput($_POST['siteName']);
        $siteAddress = sanitizeInput($_POST['siteAddress']);
        $siteEmployer = sanitizeInput($_POST['siteEmployer']);
        $siteDescription = sanitizeInput($_POST['siteDescription']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO sites (SiteRef, SiteName, SiteAddress, SiteEmployer, SiteDescription) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$siteRef, $siteName, $siteAddress, $siteEmployer, $siteDescription]);
            $message = 'Site created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating site: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $siteID = $_POST['siteID'];
        $siteRef = sanitizeInput($_POST['siteRef']);
        $siteName = sanitizeInput($_POST['siteName']);
        $siteAddress = sanitizeInput($_POST['siteAddress']);
        $siteEmployer = sanitizeInput($_POST['siteEmployer']);
        $siteDescription = sanitizeInput($_POST['siteDescription']);
        
        try {
            $stmt = $pdo->prepare("UPDATE sites SET SiteRef = ?, SiteName = ?, SiteAddress = ?, SiteEmployer = ?, SiteDescription = ? WHERE SiteID = ?");
            $stmt->execute([$siteRef, $siteName, $siteAddress, $siteEmployer, $siteDescription, $siteID]);
            $message = 'Site updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating site: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $siteID = $_POST['siteID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM sites WHERE SiteID = ?");
            $stmt->execute([$siteID]);
            $message = 'Site deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting site: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM sites ORDER BY created_at DESC");
    $sites = $stmt->fetchAll();
} catch(PDOException $e) {
    $sites = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sites - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-geo-alt"></i> Sites Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Site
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
                                <th>Site Name</th>
                                <th>Address</th>
                                <th>Employer</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sites as $site): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($site['SiteID']); ?></td>
                                <td><?php echo htmlspecialchars($site['SiteRef']); ?></td>
                                <td><?php echo htmlspecialchars($site['SiteName']); ?></td>
                                <td><?php echo htmlspecialchars($site['SiteAddress']); ?></td>
                                <td><?php echo htmlspecialchars($site['SiteEmployer']); ?></td>
                                <td><?php echo htmlspecialchars(substr($site['SiteDescription'], 0, 50)); ?>...</td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $site['SiteID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $site['SiteID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $site['SiteID']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Site</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="siteID" value="<?php echo $site['SiteID']; ?>">
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Site Ref</label>
                                                        <input type="text" class="form-control" name="siteRef" value="<?php echo htmlspecialchars($site['SiteRef']); ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Site Name</label>
                                                        <input type="text" class="form-control" name="siteName" value="<?php echo htmlspecialchars($site['SiteName']); ?>" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Site Address</label>
                                                    <textarea class="form-control" name="siteAddress" rows="2"><?php echo htmlspecialchars($site['SiteAddress']); ?></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Site Employer</label>
                                                    <input type="text" class="form-control" name="siteEmployer" value="<?php echo htmlspecialchars($site['SiteEmployer']); ?>">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Site Description</label>
                                                    <textarea class="form-control" name="siteDescription" rows="3"><?php echo htmlspecialchars($site['SiteDescription']); ?></textarea>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Site</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $site['SiteID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Site</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this site?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="siteID" value="<?php echo $site['SiteID']; ?>">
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
                    <h5 class="modal-title">Add New Site</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Site Ref</label>
                                <input type="text" class="form-control" name="siteRef" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Site Name</label>
                                <input type="text" class="form-control" name="siteName" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Site Address</label>
                            <textarea class="form-control" name="siteAddress" rows="2"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Site Employer</label>
                            <input type="text" class="form-control" name="siteEmployer">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Site Description</label>
                            <textarea class="form-control" name="siteDescription" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Site</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
