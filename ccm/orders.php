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
        $contractName = sanitizeInput($_POST['contractName']);
        $orderDate = sanitizeInput($_POST['orderDate']);
        $orderRef = sanitizeInput($_POST['orderRef']);
        $orderDescription = sanitizeInput($_POST['orderDescription']);
        $orderReplyDate = sanitizeInput($_POST['orderReplyDate']);
        $orderStatus = sanitizeInput($_POST['orderStatus']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (ContractName, OrderDate, OrderRef, OrderDescription, OrderReplyDate, OrderStatus) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$contractName, $orderDate, $orderRef, $orderDescription, $orderReplyDate, $orderStatus]);
            $message = 'Order created successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error creating order: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'update') {
        $orderID = $_POST['orderID'];
        $contractName = sanitizeInput($_POST['contractName']);
        $orderDate = sanitizeInput($_POST['orderDate']);
        $orderRef = sanitizeInput($_POST['orderRef']);
        $orderDescription = sanitizeInput($_POST['orderDescription']);
        $orderReplyDate = sanitizeInput($_POST['orderReplyDate']);
        $orderStatus = sanitizeInput($_POST['orderStatus']);
        
        try {
            $stmt = $pdo->prepare("UPDATE orders SET ContractName = ?, OrderDate = ?, OrderRef = ?, OrderDescription = ?, OrderReplyDate = ?, OrderStatus = ? WHERE OrderID = ?");
            $stmt->execute([$contractName, $orderDate, $orderRef, $orderDescription, $orderReplyDate, $orderStatus, $orderID]);
            $message = 'Order updated successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error updating order: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
    
    if ($action == 'delete') {
        $orderID = $_POST['orderID'];
        try {
            $stmt = $pdo->prepare("DELETE FROM orders WHERE OrderID = ?");
            $stmt->execute([$orderID]);
            $message = 'Order deleted successfully!';
            $messageType = 'success';
        } catch(PDOException $e) {
            $message = 'Error deleting order: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
    $orders = $stmt->fetchAll();
} catch(PDOException $e) {
    $orders = [];
}

try {
    $stmt = $pdo->query("SELECT ContractName FROM contracts");
    $contracts = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $contracts = [];
}

try {
    $stmt = $pdo->query("SELECT OrderStatusName FROM orderstatus");
    $orderStatuses = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $orderStatuses = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - CCM Construction Contracts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-list-check"></i> Orders Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Add New Order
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
                                <th>Order Date</th>
                                <th>Reference</th>
                                <th>Description</th>
                                <th>Reply Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['OrderID']); ?></td>
                                <td><?php echo htmlspecialchars($order['ContractName']); ?></td>
                                <td><?php echo htmlspecialchars($order['OrderDate']); ?></td>
                                <td><?php echo htmlspecialchars($order['OrderRef']); ?></td>
                                <td><?php echo htmlspecialchars(substr($order['OrderDescription'], 0, 40)); ?>...</td>
                                <td><?php echo htmlspecialchars($order['OrderReplyDate']); ?></td>
                                <td><span class="badge bg-<?php echo $order['OrderStatus'] == 'Solved' ? 'success' : ($order['OrderStatus'] == 'Pending' ? 'warning' : 'danger'); ?>"><?php echo htmlspecialchars($order['OrderStatus']); ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $order['OrderID']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $order['OrderID']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $order['OrderID']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Order</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="orderID" value="<?php echo $order['OrderID']; ?>">
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Contract Name</label>
                                                        <select class="form-select" name="contractName" required>
                                                            <?php foreach ($contracts as $contract): ?>
                                                                <option value="<?php echo htmlspecialchars($contract); ?>" <?php echo $order['ContractName'] == $contract ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($contract); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Order Status</label>
                                                        <select class="form-select" name="orderStatus" required>
                                                            <?php foreach ($orderStatuses as $status): ?>
                                                                <option value="<?php echo htmlspecialchars($status); ?>" <?php echo $order['OrderStatus'] == $status ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($status); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Order Date</label>
                                                        <input type="date" class="form-control" name="orderDate" value="<?php echo htmlspecialchars($order['OrderDate']); ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Order Reference</label>
                                                        <input type="text" class="form-control" name="orderRef" value="<?php echo htmlspecialchars($order['OrderRef']); ?>" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Reply Date</label>
                                                        <input type="date" class="form-control" name="orderReplyDate" value="<?php echo htmlspecialchars($order['OrderReplyDate']); ?>">
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Order Description</label>
                                                    <textarea class="form-control" name="orderDescription" rows="3"><?php echo htmlspecialchars($order['OrderDescription']); ?></textarea>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary">Update Order</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?php echo $order['OrderID']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Order</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete this order?</p>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="orderID" value="<?php echo $order['OrderID']; ?>">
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
                    <h5 class="modal-title">Add New Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contract Name</label>
                                <select class="form-select" name="contractName" required>
                                    <?php foreach ($contracts as $contract): ?>
                                        <option value="<?php echo htmlspecialchars($contract); ?>"><?php echo htmlspecialchars($contract); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Order Status</label>
                                <select class="form-select" name="orderStatus" required>
                                    <?php foreach ($orderStatuses as $status): ?>
                                        <option value="<?php echo htmlspecialchars($status); ?>"><?php echo htmlspecialchars($status); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Order Date</label>
                                <input type="date" class="form-control" name="orderDate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Order Reference</label>
                                <input type="text" class="form-control" name="orderRef" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Reply Date</label>
                                <input type="date" class="form-control" name="orderReplyDate">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Order Description</label>
                            <textarea class="form-control" name="orderDescription" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create Order</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
