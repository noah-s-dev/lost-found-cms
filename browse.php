<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/item.php';

$item = new Item();

// Get filter parameters
$status_filter = isset($_GET['status']) ? sanitize_input($_GET['status']) : '';
$category_filter = isset($_GET['category']) ? sanitize_input($_GET['category']) : '';
$location_filter = isset($_GET['location']) ? sanitize_input($_GET['location']) : '';
$search_filter = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';

// Get all items with filters
$items = $item->getAll(null, 0, $status_filter ?: null, $category_filter ?: null, $location_filter ?: null, $search_filter ?: null);

// Get categories for filter dropdown
$categories = $item->getCategories();

// Get statistics
$stats = $item->getStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Items - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                        <a class="nav-link active" href="browse.php">
                            <i class="fas fa-search me-1"></i>Browse Items
                        </a>
                    </li>
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="add_item.php">
                                <i class="fas fa-plus me-1"></i>Report Item
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my_items.php">
                                <i class="fas fa-list me-1"></i>My Items
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i>
                                <?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Search Section -->
    <section class="search-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h2 class="text-center mb-4">Find Lost or Found Items</h2>
                    
                    <form method="GET" class="row g-3">
                        <div class="col-md-6 col-lg-3">
                            <input type="text" class="form-control" name="search" 
                                   value="<?php echo htmlspecialchars($search_filter); ?>" 
                                   placeholder="Search items...">
                        </div>
                        <div class="col-md-6 col-lg-2">
                            <select class="form-select" name="status">
                                <option value="">All Status</option>
                                <option value="lost" <?php echo $status_filter == 'lost' ? 'selected' : ''; ?>>Lost</option>
                                <option value="found" <?php echo $status_filter == 'found' ? 'selected' : ''; ?>>Found</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo htmlspecialchars($category['name']); ?>" 
                                            <?php echo $category_filter == $category['name'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-2">
                            <input type="text" class="form-control" name="location" 
                                   value="<?php echo htmlspecialchars($location_filter); ?>" 
                                   placeholder="Location">
                        </div>
                        <div class="col-lg-2">
                            <div class="d-grid gap-2 d-lg-flex">
                                <button type="submit" class="btn btn-light">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="browse.php" class="btn btn-outline-light">Clear</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <div class="container mt-4">
        <div class="row text-center mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <h3><?php echo $stats['total_items']; ?></h3>
                        <p>Total Items</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card" style="background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);">
                    <div class="card-body">
                        <h3><?php echo $stats['lost_items']; ?></h3>
                        <p>Lost Items</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <div class="card-body">
                        <h3><?php echo $stats['found_items']; ?></h3>
                        <p>Found Items</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body">
                        <h3><?php echo $stats['resolved_items']; ?></h3>
                        <p>Resolved</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Grid -->
        <div class="row">
            <div class="col-12">
                <?php if (empty($items)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No items found</h4>
                        <p class="text-muted">Try adjusting your search criteria or browse all items.</p>
                        <?php if (!is_logged_in()): ?>
                            <p class="text-muted">
                                <a href="register.php">Register</a> to report lost or found items.
                            </p>
                        <?php else: ?>
                            <a href="add_item.php" class="btn btn-primary">Report an Item</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4>Items Found: <?php echo count($items); ?></h4>
                        <?php if (is_logged_in()): ?>
                            <a href="add_item.php" class="btn btn-primary">Report Item</a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="row">
                        <?php foreach ($items as $item_data): ?>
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
                                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($item_data['category']); ?><br>
                                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($item_data['location']); ?><br>
                                            <i class="fas fa-calendar"></i> <?php echo format_date($item_data['date_lost_found']); ?>
                                        </p>
                                        
                                        <p class="card-text flex-grow-1">
                                            <?php 
                                            $description = htmlspecialchars($item_data['description']);
                                            echo strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description;
                                            ?>
                                        </p>
                                        
                                        <div class="mt-auto">
                                            <small class="text-muted">
                                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($item_data['first_name'] . ' ' . $item_data['last_name']); ?><br>
                                                <i class="fas fa-clock"></i> Posted <?php echo time_ago($item_data['created_at']); ?>
                                            </small>
                                            
                                            <div class="d-grid mt-2">
                                                <a href="view_item.php?id=<?php echo $item_data['id']; ?>" 
                                                   class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye"></i> View Details
                                                </a>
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
</body>
</html>

