<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/item.php';

$item = new Item();

// Get recent items (last 6)
$recent_items = $item->getAll(6);

// Get statistics
$stats = $item->getStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Help Reunite Lost Items</title>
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
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="browse.php">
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="text-shadow">Lost Something? Found Something?</h1>
                    <p class="lead">Help reunite lost items with their owners. Our community-driven platform makes it easy to report and find lost or found items.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="browse.php" class="btn btn-light btn-lg">
                            <i class="fas fa-search"></i> Browse Items
                        </a>
                        <?php if (is_logged_in()): ?>
                            <a href="add_item.php" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-plus"></i> Report Item
                            </a>
                        <?php else: ?>
                            <a href="register.php" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-user-plus"></i> Join Now
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-handshake fa-10x text-white opacity-75"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <div class="container mt-5">
        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <h3><?php echo $stats['total_items']; ?></h3>
                        <p>Total Items Reported</p>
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
                        <p>Successfully Reunited</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2>How It Works</h2>
                <p class="lead text-muted">Simple steps to help reunite lost items with their owners</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="card h-100 hover-lift">
                    <div class="card-body">
                        <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                        <h4>1. Register</h4>
                        <p>Create a free account to start reporting lost or found items in your community.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="card h-100 hover-lift">
                    <div class="card-body">
                        <i class="fas fa-camera fa-3x text-primary mb-3"></i>
                        <h4>2. Report</h4>
                        <p>Add details about the lost or found item including photos, location, and description.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="card h-100 hover-lift">
                    <div class="card-body">
                        <i class="fas fa-handshake fa-3x text-primary mb-3"></i>
                        <h4>3. Connect</h4>
                        <p>Browse items and connect with others to reunite lost items with their rightful owners.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Items Section -->
    <?php if (!empty($recent_items)): ?>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Recent Items</h2>
                    <a href="browse.php" class="btn btn-primary">View All Items</a>
                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach ($recent_items as $item_data): ?>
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
                                echo strlen($description) > 80 ? substr($description, 0, 80) . '...' : $description;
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
    </div>
    <?php endif; ?>

    <!-- Call to Action Section -->
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-12">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center py-5">
                        <h2>Ready to Help Your Community?</h2>
                        <p class="lead">Join thousands of people helping reunite lost items with their owners.</p>
                        <?php if (!is_logged_in()): ?>
                            <a href="register.php" class="btn btn-light btn-lg me-3">
                                <i class="fas fa-user-plus"></i> Register Now
                            </a>
                            <a href="browse.php" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-search"></i> Browse Items
                            </a>
                        <?php else: ?>
                            <a href="add_item.php" class="btn btn-light btn-lg me-3">
                                <i class="fas fa-plus"></i> Report an Item
                            </a>
                            <a href="browse.php" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-search"></i> Browse Items
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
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

