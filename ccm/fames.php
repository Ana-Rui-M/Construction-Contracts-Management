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
        $fameRef = sanitizeInput($_POST['fameRef']);
        $fameDate = sanitizeInput($_POST['fameDate']);
        $disciplineType = sanitizeInput($_POST['disciplineType']);
        $projectName = sanitizeInput($_POST['projectName']);
        $fameMat = sanitizeInput($_POST['fameMat']);
        $fameBrand = sanitizeInput($_POST['fameBrand']);
        $fameModel = sanitizeInput($_POST['fameModel']);
        $fameLocal = sanitizeInput($_POST['fameLocal']);
        $fameQuant = sanitizeInput($_POST['fameQuant']);
        $submissionType = sanitizeInput($_POST['submissionType']);
        $fameDocs = sanitizeInput($_POST['fameDocs']);
        $fameSample = sanitizeInput($_POST['fameSample']);
        $fameSourceCountry = sanitizeInput($_POST['fameSourceCountry']);
        $fameSupplier = sanitizeInput($_POST['fameSupplier']);
        $fameApprovDate = sanitizeInput($_POST['fameApprovDate']);
        $contractName = sanitizeInput($_POST['contractName']);
        $submType = sanitizeInput($_POST['submType']);
        
        $famePhotoSample = '';
        $fameattachments = '';
        $fameUpload = '';
        
        if (isset($_FILES['famePhotoSample']) && $_FILES['famePhotoSample']['error'] == UPLOAD_ERR_OK) {
            $uploadResult = uploadFile($_FILES['famePhotoSample'], 'uploads/');
            if ($uploadResult['success']) {
                $famePhotoSample = $uploadResult['fileName'];
            }
        }
        
        if (isset($_FILES['fameattachments']) && $_FILES['fameattachments']['error'] == UPLOAD_ERR_OK) {
            $uploadResult = uploadFile($_FILES['fameattachments'], 'uploads/');
            if ($uploadResult['success']) {
                $fameattachments = $uploadResult['fileName'];
            }
        }
        
        if (isset($_FILES['fameUpload']) && $_FILES['fameUpload']['error'] == UPLOAD_ERR_OK) {
            $uploadResult = uploadFile($_FILES['fameUpload'], 'uploads/');
            if ($uploadResult['success']) {
                $fameUpload = $uploadResult['fileName'];
            }
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO fames (FameRef, FameDate, DisciplineType, ProjectName, FameMat, FameBrand, FameModel, FameLocal, FameQuant, SubmissionType, FameDocs, FamePhotoSample, FameSample, FameSourceCountry, FameSupplier, Fameattachments, FameUpload, FameApprovDate, ContractName, SubmType) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$fameRef, $fameDate, $disciplineType, $projectName, $fameMat, $fameBrand, $fameModel, $fameLocal, $fameQuant, $submissionType, $fameDocs, $famePhotoSample, $fameSample, $fameSourceCountry, $fameSupplier, $fameattachments, $fameUpload, $fameApprovDate, $contractName, $submType]);
            $message = 'FAME created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating FAME: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $fameID = $_POST['fameID'];
        $fameRef = sanitizeInput($_POST['fameRef']);
        $fameDate = sanitizeInput($_POST['fameDate']);
        $disciplineType = sanitizeInput($_POST['disciplineType']);
        $projectName = sanitizeInput($_POST['projectName']);
        $fameMat = sanitizeInput($_POST['fameMat']);
        $fameBrand = sanitizeInput($_POST['fameBrand']);
        $fameModel = sanitizeInput($_POST['fameModel']);
        $fameLocal = sanitizeInput($_POST['fameLocal']);
        $fameQuant = sanitizeInput($_POST['fameQuant']);
        $submissionType = sanitizeInput($_POST['submissionType']);
        $fameDocs = sanitizeInput($_POST['fameDocs']);
        $fameSample = sanitizeInput($_POST['fameSample']);
        $fameSourceCountry = sanitizeInput($_POST['fameSourceCountry']);
        $fameSupplier = sanitizeInput($_POST['fameSupplier']);
        $fameApprovDate = sanitizeInput($_POST['fameApprovDate']);
        $contractName = sanitizeInput($_POST['contractName']);
        $submType = sanitizeInput($_POST['submType']);
        
        $famePhotoSample = $_POST['existingPhotoSample'];
        $fameattachments = $_POST['existingAttachments'];
        $fameUpload = $_POST['existingUpload'];
        
        if (isset($_FILES['famePhotoSample']) && $_FILES['famePhotoSample']['error'] == UPLOAD_ERR_OK) {
            $uploadResult = uploadFile($_FILES['famePhotoSample'], 'uploads/');
            if ($uploadResult['success']) {
                $famePhotoSample = $uploadResult['fileName'];
            }
        }
        
        if (isset($_FILES['fameattachments']) && $_FILES['fameattachments']['error'] == UPLOAD_ERR_OK) {
            $uploadResult = uploadFile($_FILES['fameattachments'], 'uploads/');
            if ($uploadResult['success']) {
                $fameattachments = $uploadResult['fileName'];
            }
        }
        
        if (isset($_FILES['fameUpload']) && $_FILES['fameUpload']['error'] == UPLOAD_ERR_OK) {
            $uploadResult = uploadFile($_FILES['fameUpload'], 'uploads/');
            if ($uploadResult['success']) {
                $fameUpload = $uploadResult['fileName'];
            }
        }
        
        try {
            $stmt = $pdo->prepare("UPDATE fames SET FameRef = ?, FameDate = ?, DisciplineType = ?, ProjectName = ?, FameMat = ?, FameBrand = ?, FameModel = ?, FameLocal = ?, FameQuant = ?, SubmissionType = ?, FameDocs = ?, FamePhotoSample = ?, FameSample = ?, FameSourceCountry = ?, FameSupplier = ?, Fameattachments = ?, FameUpload = ?, FameApprovDate = ?, ContractName = ?, SubmType = ? WHERE FameID = ?");
            $stmt->execute([$fameRef, $fameDate, $disciplineType, $projectName, $fameMat, $fameBrand, $fameModel, $fameLocal, $fameQuant, $submissionType, $fameDocs, $famePhotoSample, $fameSample, $fameSourceCountry, $fameSupplier, $fameattachments, $fameUpload, $fameApprovDate, $contractName, $submType, $fameID]);
            $message = 'FAME updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating FAME: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $fameID = $_POST['fameID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM fames WHERE FameID = ?");
            $stmt->execute([$fameID]);
            $message = 'FAME deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting FAME: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM fames ORDER BY created_at DESC");
    $fames = $stmt->fetchAll();
} catch(PDOException $e) {
    $fames = [];
}

try {
    $stmt = $pdo->query("SELECT DisciplineType FROM disciplines");
    $disciplines = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $disciplines = [];
}

try {
    $stmt = $pdo->query("SELECT ProjName FROM projects");
    $projects = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $projects = [];
}

try {
    $stmt = $pdo->query("SELECT SubmissionType FROM submissions");
    $submissions = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $submissions = [];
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
    <title>FAMES - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-box-seam"></i> FAMES - Formal Approval of Material</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New FAME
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
                                <th>Date</th>
                                <th>Discipline</th>
                                <th>Project</th>
                                <th>Material</th>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Quantity</th>
                                <th>Submission</th>
                                <th>Contract</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fames as $fame): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fame['FameID']); ?></td>
                                <td><?php echo htmlspecialchars($fame['FameRef']); ?></td>
                                <td><?php echo htmlspecialchars($fame['FameDate']); ?></td>
                                <td><?php echo htmlspecialchars($fame['DisciplineType']); ?></td>
                                <td><?php echo htmlspecialchars($fame['ProjectName']); ?></td>
                                <td><?php echo htmlspecialchars($fame['FameMat']); ?></td>
                                <td><?php echo htmlspecialchars($fame['FameBrand']); ?></td>
                                <td><?php echo htmlspecialchars($fame['FameModel']); ?></td>
                                <td><?php echo htmlspecialchars($fame['FameQuant']); ?></td>
                                <td><?php echo htmlspecialchars($fame['SubmissionType']); ?></td>
                                <td><?php echo htmlspecialchars($fame['ContractName']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $fame['FameID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $fame['FameID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $fame['FameID']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit FAME</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" enctype="multipart/form-data">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="fameID" value="<?php echo $fame['FameID']; ?>">
                                                <input type="hidden" name="existingPhotoSample" value="<?php echo htmlspecialchars($fame['FamePhotoSample']); ?>">
                                                <input type="hidden" name="existingAttachments" value="<?php echo htmlspecialchars($fame['Fameattachments']); ?>">
                                                <input type="hidden" name="existingUpload" value="<?php echo htmlspecialchars($fame['FameUpload']); ?>">
                                                
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">FAME Ref</label>
                                                        <input type="text" class="form-control" name="fameRef" value="<?php echo htmlspecialchars($fame['FameRef']); ?>" required>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">FAME Date</label>
                                                        <input type="date" class="form-control" name="fameDate" value="<?php echo htmlspecialchars($fame['FameDate']); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Discipline Type</label>
                                                        <select class="form-select" name="disciplineType">
                                                            <?php foreach ($disciplines as $disc): ?>
                                                                <option value="<?php echo htmlspecialchars($disc); ?>" <?php echo $fame['DisciplineType'] == $disc ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($disc); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Project Name</label>
                                                        <select class="form-select" name="projectName">
                                                            <?php foreach ($projects as $proj): ?>
                                                                <option value="<?php echo htmlspecialchars($proj); ?>" <?php echo $fame['ProjectName'] == $proj ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($proj); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Contract Name</label>
                                                        <select class="form-select" name="contractName">
                                                            <?php foreach ($contracts as $cont): ?>
                                                                <option value="<?php echo htmlspecialchars($cont); ?>" <?php echo $fame['ContractName'] == $cont ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($cont); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Material/Equip</label>
                                                        <input type="text" class="form-control" name="fameMat" value="<?php echo htmlspecialchars($fame['FameMat']); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Brand</label>
                                                        <input type="text" class="form-control" name="fameBrand" value="<?php echo htmlspecialchars($fame['FameBrand']); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Model</label>
                                                        <input type="text" class="form-control" name="fameModel" value="<?php echo htmlspecialchars($fame['FameModel']); ?>">
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Local</label>
                                                        <input type="text" class="form-control" name="fameLocal" value="<?php echo htmlspecialchars($fame['FameLocal']); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Quantity</label>
                                                        <input type="number" step="0.01" class="form-control" name="fameQuant" value="<?php echo htmlspecialchars($fame['FameQuant']); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Approval Date</label>
                                                        <input type="date" class="form-control" name="fameApprovDate" value="<?php echo htmlspecialchars($fame['FameApprovDate']); ?>">
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Submission Type</label>
                                                        <select class="form-select" name="submissionType">
                                                            <?php foreach ($submissions as $sub): ?>
                                                                <option value="<?php echo htmlspecialchars($sub); ?>" <?php echo $fame['SubmissionType'] == $sub ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($sub); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Subm Type</label>
                                                        <select class="form-select" name="submType">
                                                            <?php foreach ($submissions as $sub): ?>
                                                                <option value="<?php echo htmlspecialchars($sub); ?>" <?php echo $fame['SubmType'] == $sub ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($sub); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Sample Ref</label>
                                                        <input type="text" class="form-control" name="fameSample" value="<?php echo htmlspecialchars($fame['FameSample']); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Source Country</label>
                                                        <input type="text" class="form-control" name="fameSourceCountry" value="<?php echo htmlspecialchars($fame['FameSourceCountry']); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Supplier</label>
                                                        <input type="text" class="form-control" name="fameSupplier" value="<?php echo htmlspecialchars($fame['FameSupplier']); ?>">
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Reference Documents</label>
                                                    <textarea class="form-control" name="fameDocs" rows="2"><?php echo htmlspecialchars($fame['FameDocs']); ?></textarea>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Photo Sample</label>
                                                        <input type="file" class="form-control" name="famePhotoSample" accept="image/*">
                                                        <?php if ($fame['FamePhotoSample']): ?>
                                                            <small class="text-muted">Current: <?php echo htmlspecialchars($fame['FamePhotoSample']); ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Attachments</label>
                                                        <input type="file" class="form-control" name="fameattachments">
                                                        <?php if ($fame['Fameattachments']): ?>
                                                            <small class="text-muted">Current: <?php echo htmlspecialchars($fame['Fameattachments']); ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Upload File</label>
                                                        <input type="file" class="form-control" name="fameUpload">
                                                        <?php if ($fame['FameUpload']): ?>
                                                            <small class="text-muted">Current: <?php echo htmlspecialchars($fame['FameUpload']); ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update FAME</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $fame['FameID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete FAME</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this FAME?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="fameID" value="<?php echo $fame['FameID']; ?>">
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
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New FAME</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">FAME Ref</label>
                                <input type="text" class="form-control" name="fameRef" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">FAME Date</label>
                                <input type="date" class="form-control" name="fameDate">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Discipline Type</label>
                                <select class="form-select" name="disciplineType">
                                    <?php foreach ($disciplines as $disc): ?>
                                        <option value="<?php echo htmlspecialchars($disc); ?>"><?php echo htmlspecialchars($disc); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Project Name</label>
                                <select class="form-select" name="projectName">
                                    <?php foreach ($projects as $proj): ?>
                                        <option value="<?php echo htmlspecialchars($proj); ?>"><?php echo htmlspecialchars($proj); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contract Name</label>
                                <select class="form-select" name="contractName">
                                    <?php foreach ($contracts as $cont): ?>
                                        <option value="<?php echo htmlspecialchars($cont); ?>"><?php echo htmlspecialchars($cont); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Material/Equip</label>
                                <input type="text" class="form-control" name="fameMat">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Brand</label>
                                <input type="text" class="form-control" name="fameBrand">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Model</label>
                                <input type="text" class="form-control" name="fameModel">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Local</label>
                                <input type="text" class="form-control" name="fameLocal">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" step="0.01" class="form-control" name="fameQuant">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Approval Date</label>
                                <input type="date" class="form-control" name="fameApprovDate">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Submission Type</label>
                                <select class="form-select" name="submissionType">
                                    <?php foreach ($submissions as $sub): ?>
                                        <option value="<?php echo htmlspecialchars($sub); ?>"><?php echo htmlspecialchars($sub); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subm Type</label>
                                <select class="form-select" name="submType">
                                    <?php foreach ($submissions as $sub): ?>
                                        <option value="<?php echo htmlspecialchars($sub); ?>"><?php echo htmlspecialchars($sub); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Sample Ref</label>
                                <input type="text" class="form-control" name="fameSample">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Source Country</label>
                                <input type="text" class="form-control" name="fameSourceCountry">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Supplier</label>
                                <input type="text" class="form-control" name="fameSupplier">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Reference Documents</label>
                            <textarea class="form-control" name="fameDocs" rows="2"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Photo Sample</label>
                                <input type="file" class="form-control" name="famePhotoSample" accept="image/*">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Attachments</label>
                                <input type="file" class="form-control" name="fameattachments">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Upload File</label>
                                <input type="file" class="form-control" name="fameUpload">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create FAME</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
