<?php
require_once 'config.php';
require_once 'classes/Database.php';
require_once 'classes/User.php';
require_once 'classes/Post.php';
require_once 'includes/functions.php';

$db = new Database($db_config);
$user = new User($db);
$post = new Post($db);

if (!$user->isLoggedIn()) {
    redirectToLogin();
}

$user_data = $user->getUserById($_SESSION['user_id']);
$user_posts = $post->getUserPosts($_SESSION['user_id']);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // CSRF protection
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
    $full_name = sanitizeInput($_POST['full_name']);
    $age = (int)$_POST['age'];
    
    $profile_picture = $user_data['profile_picture'];
    
    // Handle new profile picture upload
    if (!empty($_FILES['profile_picture']['name'])) {
        $upload_result = uploadFile($_FILES['profile_picture'], PROFILE_UPLOAD_PATH);
        if ($upload_result['success']) {
            // Delete old profile picture
            if ($profile_picture) {
                deleteFile(PROFILE_UPLOAD_PATH . $profile_picture);
            }
            $profile_picture = $upload_result['filename'];
        }
    }
    
        $result = $user->updateProfile($_SESSION['user_id'], $full_name, $age, $profile_picture);
        $user_data = $user->getUserById($_SESSION['user_id']); // Refresh data
    }
}

// Handle new post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_post'])) {
    // CSRF protection
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
    $description = sanitizeInput($_POST['description']);
    
    $post_image = null;
    if (!empty($_FILES['post_image']['name'])) {
        $upload_result = uploadFile($_FILES['post_image'], POST_UPLOAD_PATH);
        if ($upload_result['success']) {
            $post_image = $upload_result['filename'];
        }
    }
    
    $result = $post->createPost($_SESSION['user_id'], $description, $post_image);
    if ($result['success']) {
            header('Location: profile.php'); // Refresh to show new post
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Social Network</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1>Social Network</h1>
            <div class="nav-links">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
                <form method="POST" action="logout.php" style="display: inline;">
                    <input type="hidden" name="csrf_token" value="<?php echo getCSRFToken(); ?>">
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="profile-section">
            <h2>My Profile</h2>
            <div class="profile-info">
                <div class="profile-picture">
                    <?php if ($user_data['profile_picture']): ?>
                        <img src="<?php echo PROFILE_UPLOAD_PATH . $user_data['profile_picture']; ?>" alt="Profile Picture" id="profile-pic">
                    <?php else: ?>
                        <div class="default-avatar" id="profile-pic">No Image</div>
                    <?php endif; ?>
                </div>
                
                <div class="profile-details">
                    <div class="profile-item">
                        <label>Name:</label>
                        <span class="editable" data-field="full_name">
                            <?php echo htmlspecialchars($user_data['full_name']); ?>
                            <i class="edit-icon">✏️</i>
                        </span>
                    </div>
                    
                    <div class="profile-item">
                        <label>Email:</label>
                        <span><?php echo htmlspecialchars($user_data['email']); ?></span>
                    </div>
                    
                    <div class="profile-item">
                        <label>Age:</label>
                        <span class="editable" data-field="age">
                            <?php echo $user_data['age']; ?>
                            <i class="edit-icon">✏️</i>
                        </span>
                    </div>
                    
                    <div class="profile-item">
                        <label>Member Since:</label>
                        <span><?php echo date('M j, Y', strtotime($user_data['created_at'])); ?></span>
                    </div>
                </div>
            </div>
            
            <button id="edit-profile-btn" class="btn btn-primary">Edit Profile</button>
        </div>

        <!-- Edit Profile Modal -->
        <div id="edit-modal" class="modal">
            <div class="modal-content">
                <h3>Edit Profile</h3>
                <form id="edit-profile-form" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo getCSRFToken(); ?>">
                    <div class="form-group">
                        <label for="edit_full_name">Full Name:</label>
                        <input type="text" id="edit_full_name" name="full_name" value="<?php echo htmlspecialchars($user_data['full_name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_age">Age:</label>
                        <input type="number" id="edit_age" name="age" value="<?php echo $user_data['age']; ?>" min="13" max="120" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_profile_picture">Profile Picture:</label>
                        <input type="file" id="edit_profile_picture" name="profile_picture" accept="image/*">
                    </div>
                    
                    <div class="form-buttons">
                        <button type="submit" name="update_profile" class="btn btn-primary">Update</button>
                        <button type="button" id="cancel-edit" class="btn btn-secondary">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Create Post Section -->
        <div class="post-section">
            <h3>Create New Post</h3>
            <form id="create-post-form" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo getCSRFToken(); ?>">
                <div class="form-group">
                    <label for="description">What's on your mind?</label>
                    <textarea id="description" name="description" rows="3" placeholder="Share your thoughts..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="post_image">Add Photo:</label>
                    <input type="file" id="post_image" name="post_image" accept="image/*">
                </div>
                
                <button type="submit" name="create_post" class="btn btn-primary">Post</button>
            </form>
        </div>

        <!-- Posts Section -->
        <div class="posts-section">
            <h3>My Posts</h3>
            <div id="posts-container">
                <?php if (empty($user_posts)): ?>
                    <p class="no-posts">You haven't posted anything yet.</p>
                <?php else: ?>
                    <?php foreach ($user_posts as $user_post): ?>
                        <div class="post-card" data-post-id="<?php echo $user_post['id']; ?>">
                            <div class="post-header">
                                <span class="post-date"><?php echo date('M j, Y g:i A', strtotime($user_post['created_at'])); ?></span>
                                <button class="delete-post-btn" data-post-id="<?php echo $user_post['id']; ?>">Delete</button>
                            </div>
                            
                            <div class="post-content">
                                <p><?php echo nl2br(htmlspecialchars($user_post['description'])); ?></p>
                                <?php if ($user_post['image_path']): ?>
                                    <img src="<?php echo POST_UPLOAD_PATH . $user_post['image_path']; ?>" alt="Post Image" class="post-image">
                                <?php endif; ?>
                            </div>
                            
                            <div class="post-actions">
                                <button class="reaction-btn like-btn" data-post-id="<?php echo $user_post['id']; ?>" data-reaction="like">
                                    👍 <span class="like-count"><?php echo $user_post['likes']; ?></span>
                                </button>
                                <button class="reaction-btn dislike-btn" data-post-id="<?php echo $user_post['id']; ?>" data-reaction="dislike">
                                    👎 <span class="dislike-count"><?php echo $user_post['dislikes']; ?></span>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="js/profile.js"></script>
</body>
</html>