<?php
require_once 'includes/config.php';
requireLogin();

// Get user info
$userType = $_SESSION['user_type'];
$username = $_SESSION['username'];
$userPhoto = $_SESSION['user_photo'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('dashboard'); ?> - CCM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
            color: #667eea !important;
        }
        .nav-link {
            color: #495057 !important;
            font-weight: 500;
        }
        .nav-link:hover {
            color: #667eea !important;
        }
        .dropdown-menu {
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-icon {
            font-size: 3rem;
            color: #667eea;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-card .card-icon {
            color: white;
            opacity: 0.8;
        }
        .footer {
            background: #343a40;
            color: white;
            padding: 20px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-building"></i> CCM
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house"></i> <?php echo t('dashboard'); ?></a>
                    </li>
                    
                    <?php if ($userType == 'Admin'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-shield-lock"></i> ADMIN
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="users.php"><i class="bi bi-people"></i> <?php echo t('users'); ?></a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (in_array($userType, ['Admin', 'ProjectManager'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-briefcase"></i> Manager
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="sites.php"><i class="bi bi-geo-alt"></i> <?php echo t('sites'); ?></a></li>
                            <li><a class="dropdown-item" href="contracts.php"><i class="bi bi-file-earmark-text"></i> <?php echo t('contracts'); ?></a></li>
                            <li><a class="dropdown-item" href="contractors.php"><i class="bi bi-person-workspace"></i> <?php echo t('contractors'); ?></a></li>
                            <li><a class="dropdown-item" href="projects.php"><i class="bi bi-diagram-3"></i> <?php echo t('projects'); ?></a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (in_array($userType, ['Admin', 'Supervisor', 'SiteEngineer'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-file-earmark-check"></i> Submissions
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="fames.php"><i class="bi bi-box-seam"></i> <?php echo t('fames'); ?></a></li>
                            <li><a class="dropdown-item" href="interinpayments.php"><i class="bi bi-currency-dollar"></i> <?php echo t('interim_payments'); ?></a></li>
                            <li><a class="dropdown-item" href="rfis.php"><i class="bi bi-clipboard-check"></i> <?php echo t('rfis'); ?></a></li>
                            <li><a class="dropdown-item" href="additionalworks.php"><i class="bi bi-plus-circle"></i> <?php echo t('additional_works'); ?></a></li>
                            <li><a class="dropdown-item" href="timeextensions.php"><i class="bi bi-clock-history"></i> <?php echo t('time_extensions'); ?></a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (in_array($userType, ['Admin', 'SiteEngineer'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-send"></i> Emissions
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="approvals.php"><i class="bi bi-check-circle"></i> <?php echo t('approvals'); ?></a></li>
                            <li><a class="dropdown-item" href="nonconformities.php"><i class="bi bi-exclamation-triangle"></i> <?php echo t('non_conformities'); ?></a></li>
                            <li><a class="dropdown-item" href="orders.php"><i class="bi bi-list-check"></i> <?php echo t('orders'); ?></a></li>
                            <li><a class="dropdown-item" href="requestinformations.php"><i class="bi bi-info-circle"></i> <?php echo t('request_informations'); ?></a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <div class="nav-link">
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-globe"></i> <?php echo $availableLanguages[$currentLang]; ?>
                                </button>
                                <ul class="dropdown-menu">
                                    <?php foreach ($availableLanguages as $code => $name): ?>
                                        <li>
                                            <a class="dropdown-item <?php echo $currentLang == $code ? 'active' : ''; ?>" 
                                               href="?lang=<?php echo $code; ?>">
                                                <?php echo $name; ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($username); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></hr>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> <?php echo t('logout'); ?></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-6"><?php echo t('welcome'); ?> to CCM <?php echo t('dashboard'); ?></h1>
                <p class="text-muted"><?php echo t('login_subtitle'); ?></p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <?php
            try {
                // Get counts
                $stats = [];
                $tables = ['sites', 'projects', 'contracts', 'contractors', 'users', 'fames', 'approvals', 'orders'];
                foreach ($tables as $table) {
                    $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
                    $result = $stmt->fetch();
                    $stats[$table] = $result['count'];
                }
            } catch(PDOException $e) {
                // If tables don't exist yet, set to 0
                foreach ($tables as $table) {
                    $stats[$table] = 0;
                }
            }
            ?>
            
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <i class="bi bi-geo-alt card-icon"></i>
                        <h3 class="card-title mt-2"><?php echo $stats['sites']; ?></h3>
                        <p class="card-text"><?php echo t('sites'); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <i class="bi bi-diagram-3 card-icon"></i>
                        <h3 class="card-title mt-2"><?php echo $stats['projects']; ?></h3>
                        <p class="card-text"><?php echo t('projects'); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <i class="bi bi-file-earmark-text card-icon"></i>
                        <h3 class="card-title mt-2"><?php echo $stats['contracts']; ?></h3>
                        <p class="card-text"><?php echo t('contracts'); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <i class="bi bi-people card-icon"></i>
                        <h3 class="card-title mt-2"><?php echo $stats['users']; ?></h3>
                        <p class="card-text"><?php echo t('users'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access -->
        <div class="row g-4">
            <div class="col-12">
                <h3>Quick Access</h3>
            </div>
            
            <?php if (in_array($userType, ['Admin', 'ProjectManager'])): ?>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-geo-alt card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('sites'); ?></h5>
                        <p class="card-text">Manage construction sites</p>
                        <a href="sites.php" class="btn btn-primary btn-sm">Go to <?php echo t('sites'); ?></a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-diagram-3 card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('projects'); ?></h5>
                        <p class="card-text">Manage projects</p>
                        <a href="projects.php" class="btn btn-primary btn-sm">Go to <?php echo t('projects'); ?></a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-file-earmark-text card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('contracts'); ?></h5>
                        <p class="card-text">Manage contracts</p>
                        <a href="contracts.php" class="btn btn-primary btn-sm">Go to <?php echo t('contracts'); ?></a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-person-workspace card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('contractors'); ?></h5>
                        <p class="card-text">Manage contractors</p>
                        <a href="contractors.php" class="btn btn-primary btn-sm">Go to <?php echo t('contractors'); ?></a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (in_array($userType, ['Admin', 'Supervisor', 'SiteEngineer'])): ?>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-box-seam card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('fames'); ?></h5>
                        <p class="card-text">Material approvals</p>
                        <a href="fames.php" class="btn btn-primary btn-sm">Go to <?php echo t('fames'); ?></a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-currency-dollar card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('interim_payments'); ?></h5>
                        <p class="card-text">Payment management</p>
                        <a href="interinpayments.php" class="btn btn-primary btn-sm">Go to Payments</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-clipboard-check card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('rfis'); ?></h5>
                        <p class="card-text">Request for Inspection</p>
                        <a href="rfis.php" class="btn btn-primary btn-sm">Go to <?php echo t('rfis'); ?></a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-plus-circle card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('additional_works'); ?></h5>
                        <p class="card-text">Manage additional works</p>
                        <a href="additionalworks.php" class="btn btn-primary btn-sm">Go to Additional</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (in_array($userType, ['Admin', 'SiteEngineer'])): ?>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('approvals'); ?></h5>
                        <p class="card-text">Manage approvals</p>
                        <a href="approvals.php" class="btn btn-primary btn-sm">Go to <?php echo t('approvals'); ?></a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-exclamation-triangle card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('non_conformities'); ?></h5>
                        <p class="card-text">Track issues</p>
                        <a href="nonconformities.php" class="btn btn-primary btn-sm">Go to Issues</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-list-check card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('orders'); ?></h5>
                        <p class="card-text">Manage orders</p>
                        <a href="orders.php" class="btn btn-primary btn-sm">Go to <?php echo t('orders'); ?></a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-info-circle card-icon"></i>
                        <h5 class="card-title mt-2"><?php echo t('request_informations'); ?></h5>
                        <p class="card-text">Information requests</p>
                        <a href="requestinformations.php" class="btn btn-primary btn-sm">Go to Requests</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> CCM - Construction Contracts Management</p>
            <p class="mb-0"><small>Copyright: Anacleto Melo</small></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
