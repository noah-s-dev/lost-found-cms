<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/item.php';

// Check if user is logged in
require_login();

$item = new Item();
$message = '';

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = sanitize_input($_GET['action']);
    $item_id = sanitize_input($_GET['id']);
    
    if ($action == 'delete') {
        $result = $item->delete($item_id, $_SESSION['user_id']);
        $message = $result['message'];
    } elseif ($action == 'resolve') {
        $result = $item->markResolved($item_id, $_SESSION['user_id']);
        $message = $result['message'];
    }
}

// Get all items for the current user
$my_items = $item->getAll(null, 0, null, null, null, null, $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Items - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-handshake me-2"></i>
                <span class="brand-text"><?php echo APP_NAME; ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="browse.php">
                            <i class="fas fa-search me-1"></i>Browse Items
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_item.php">
                            <i class="fas fa-plus me-1"></i>Report Item
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="my_items.php">
                            <i class="fas fa-list me-1"></i>My Items
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i>
                            <?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>My Items</h2>
                    <a href="add_item.php" class="btn btn-primary">Report New Item</a>
                </div>
                
                <?php if (!empty($message)): ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($my_items)): ?>
                    <div class="text-center py-5">
                        <h4 class="text-muted">No items reported yet</h4>
                        <p class="text-muted">Start by reporting your first lost or found item.</p>
                        <a href="add_item.php" class="btn btn-primary">Report Item</a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($my_items as $item_data): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card item-card h-100">
                                    <?php if (!empty($item_data['image_path'])): ?>
                                        <img src="<?php echo UPLOAD_DIR . htmlspecialchars($item_data['image_path']); ?>" 
                                             class="card-img-top item-image" alt="Item image">
                                    <?php else: ?>
                                        <div class="item-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5 class="card-title"><?php echo htmlspecialchars($item_data['title']); ?></h5>
                                            <span class="badge badge-<?php echo $item_data['status']; ?>">
                                                <?php echo ucfirst($item_data['status']); ?>
                                            </span>
                                        </div>
                                        
                                        <p class="card-text text-muted small">
                                            <strong>Category:</strong> <?php echo htmlspecialchars($item_data['category']); ?><br>
                                            <strong>Location:</strong> <?php echo htmlspecialchars($item_data['location']); ?><br>
                                            <strong>Date:</strong> <?php echo format_date($item_data['date_lost_found']); ?>
                                        </p>
                                        
                                        <p class="card-text flex-grow-1">
                                            <?php 
                                            $description = htmlspecialchars($item_data['description']);
                                            echo strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description;
                                            ?>
                                        </p>
                                        
                                        <div class="mt-auto">
                                            <small class="text-muted">
                                                Posted <?php echo time_ago($item_data['created_at']); ?>
                                                <?php if ($item_data['is_resolved']): ?>
                                                    <span class="badge bg-success ms-2">Resolved</span>
                                                <?php endif; ?>
                                            </small>
                                            
                                            <div class="btn-group w-100 mt-2" role="group">
                                                <a href="view_item.php?id=<?php echo $item_data['id']; ?>" 
                                                   class="btn btn-outline-primary btn-sm">View</a>
                                                <a href="edit_item.php?id=<?php echo $item_data['id']; ?>" 
                                                   class="btn btn-outline-secondary btn-sm">Edit</a>
                                                <?php if (!$item_data['is_resolved']): ?>
                                                    <a href="?action=resolve&id=<?php echo $item_data['id']; ?>" 
                                                       class="btn btn-outline-success btn-sm"
                                                       onclick="return confirm('Mark this item as resolved?')">Resolve</a>
                                                <?php endif; ?>
                                                <a href="?action=delete&id=<?php echo $item_data['id']; ?>" 
                                                   class="btn btn-outline-danger btn-sm"
                                                   onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">
                        <i class="fas fa-handshake me-2"></i><?php echo APP_NAME; ?>
                    </h5>
                    <p class="text-muted">Helping communities reunite lost items with their owners through technology.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="text-center my-2">
                        <div>
                            <span>© 2025 . </span>
                            <span class="text-muted">Developed by </span>
                            <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
</body>
</html>

