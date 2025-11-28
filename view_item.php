<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/item.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('browse.php');
}

$item = new Item();
$item_id = sanitize_input($_GET['id']);

// Get the item
$item_data = $item->getById($item_id);

if (!$item_data) {
    redirect('browse.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($item_data['title']); ?> - <?php echo APP_NAME; ?></title>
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

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="browse.php">Browse Items</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($item_data['title']); ?></li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h1 class="card-title h3"><?php echo htmlspecialchars($item_data['title']); ?></h1>
                            <span class="badge badge-<?php echo $item_data['status']; ?> fs-6">
                                <?php echo ucfirst($item_data['status']); ?>
                            </span>
                        </div>

                        <?php if (!empty($item_data['image_path'])): ?>
                            <div class="mb-4">
                                <img src="<?php echo UPLOAD_DIR . htmlspecialchars($item_data['image_path']); ?>" 
                                     class="img-fluid rounded" alt="Item image" style="max-height: 400px; width: 100%; object-fit: cover;">
                            </div>
                        <?php endif; ?>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5><i class="fas fa-info-circle text-primary"></i> Item Details</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong><i class="fas fa-tag"></i> Category:</strong></td>
                                        <td><?php echo htmlspecialchars($item_data['category']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><i class="fas fa-map-marker-alt"></i> Location:</strong></td>
                                        <td><?php echo htmlspecialchars($item_data['location']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><i class="fas fa-calendar"></i> Date:</strong></td>
                                        <td><?php echo format_date($item_data['date_lost_found']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><i class="fas fa-clock"></i> Posted:</strong></td>
                                        <td><?php echo time_ago($item_data['created_at']); ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-user text-primary"></i> Posted By</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong><i class="fas fa-user-circle"></i> Name:</strong></td>
                                        <td><?php echo htmlspecialchars($item_data['first_name'] . ' ' . $item_data['last_name']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><i class="fas fa-at"></i> Username:</strong></td>
                                        <td><?php echo htmlspecialchars($item_data['username']); ?></td>
                                    </tr>
                                    <?php if (!empty($item_data['contact_info'])): ?>
                                    <tr>
                                        <td><strong><i class="fas fa-phone"></i> Contact:</strong></td>
                                        <td><?php echo nl2br(htmlspecialchars($item_data['contact_info'])); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5><i class="fas fa-align-left text-primary"></i> Description</h5>
                            <div class="bg-light p-3 rounded">
                                <?php echo nl2br(htmlspecialchars($item_data['description'])); ?>
                            </div>
                        </div>

                        <?php if ($item_data['is_resolved']): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> This item has been marked as resolved.
                            </div>
                        <?php endif; ?>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="browse.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Browse
                            </a>
                            
                            <?php if (is_logged_in() && $_SESSION['user_id'] == $item_data['user_id']): ?>
                                <a href="edit_item.php?id=<?php echo $item_data['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> Edit Item
                                </a>
                                <?php if (!$item_data['is_resolved']): ?>
                                    <a href="my_items.php?action=resolve&id=<?php echo $item_data['id']; ?>" 
                                       class="btn btn-success"
                                       onclick="return confirm('Mark this item as resolved?')">
                                        <i class="fas fa-check"></i> Mark as Resolved
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <?php if (!is_logged_in()): ?>
                                <a href="register.php" class="btn btn-primary">
                                    <i class="fas fa-user-plus"></i> Register to Contact
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Contact Information Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-envelope"></i> Contact Information</h5>
                    </div>
                    <div class="card-body">
                        <?php if (is_logged_in()): ?>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($item_data['email']); ?></p>
                            <?php if (!empty($item_data['phone'])): ?>
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($item_data['phone']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($item_data['contact_info'])): ?>
                                <p><strong>Additional Contact:</strong><br>
                                <?php echo nl2br(htmlspecialchars($item_data['contact_info'])); ?></p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="text-muted">
                                <i class="fas fa-lock"></i> Please <a href="login.php">login</a> or 
                                <a href="register.php">register</a> to view contact information.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tips Card -->
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Safety Tips</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success"></i> Meet in public places</li>
                            <li><i class="fas fa-check text-success"></i> Verify item details before meeting</li>
                            <li><i class="fas fa-check text-success"></i> Bring a friend if possible</li>
                            <li><i class="fas fa-check text-success"></i> Trust your instincts</li>
                            <li><i class="fas fa-check text-success"></i> Report suspicious activity</li>
                        </ul>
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

