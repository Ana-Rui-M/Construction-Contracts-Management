<?php
$userType = $_SESSION['user_type'] ?? '';
$username = $_SESSION['username'] ?? '';
?>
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
                    <a class="nav-link" href="index.php"><i class="bi bi-house"></i> Dashboard</a>
                </li>
                
                <?php if ($userType == 'Admin'): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-shield-lock"></i> ADMIN
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="users.php"><i class="bi bi-people"></i> Users</a></li>
                    </ul>
                </li>
                <?php endif; ?>
                
                <?php if (in_array($userType, ['Admin', 'ProjectManager'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-briefcase"></i> Manager
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="sites.php"><i class="bi bi-geo-alt"></i> Sites</a></li>
                        <li><a class="dropdown-item" href="contracts.php"><i class="bi bi-file-earmark-text"></i> Contracts</a></li>
                        <li><a class="dropdown-item" href="contractors.php"><i class="bi bi-person-workspace"></i> Contractors</a></li>
                        <li><a class="dropdown-item" href="projects.php"><i class="bi bi-diagram-3"></i> Projects</a></li>
                    </ul>
                </li>
                <?php endif; ?>
                
                <?php if (in_array($userType, ['Admin', 'Supervisor', 'SiteEngineer'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-file-earmark-check"></i> Submissions
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="fames.php"><i class="bi bi-box-seam"></i> FAMES</a></li>
                        <li><a class="dropdown-item" href="interinpayments.php"><i class="bi bi-currency-dollar"></i> Interin Payments</a></li>
                        <li><a class="dropdown-item" href="rfis.php"><i class="bi bi-clipboard-check"></i> RFI</a></li>
                        <li><a class="dropdown-item" href="additionalworks.php"><i class="bi bi-plus-circle"></i> Additional Works</a></li>
                        <li><a class="dropdown-item" href="timeextensions.php"><i class="bi bi-clock-history"></i> Time Extensions</a></li>
                    </ul>
                </li>
                <?php endif; ?>
                
                <?php if (in_array($userType, ['Admin', 'SiteEngineer'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-send"></i> Emissions
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="approvals.php"><i class="bi bi-check-circle"></i> Approvals</a></li>
                        <li><a class="dropdown-item" href="nonconformities.php"><i class="bi bi-exclamation-triangle"></i> Non-Conformities</a></li>
                        <li><a class="dropdown-item" href="orders.php"><i class="bi bi-list-check"></i> Orders</a></li>
                        <li><a class="dropdown-item" href="requestinformations.php"><i class="bi bi-info-circle"></i> Request Informations</a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
            
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($username); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
