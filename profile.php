<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

// Get the profile ID from URL, fallback to logged-in user
$profile_id = isset($_GET['id']) ? $_GET['id'] : $_SESSION['user_id'];
$is_own_profile = $profile_id == $_SESSION['user_id'];

// Use prepared statement for security
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $profile_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header("Location: dashboard.php");
    exit();
}

// Initialize variables with default values if not set
$user['firstname'] = $user['firstname'] ?? '';
$user['middleinitial'] = $user['middleinitial'] ?? '';
$user['lastname'] = $user['lastname'] ?? '';
$user['email'] = $user['email'] ?? '';
$user['course'] = $user['course'] ?? '';
$user['bio'] = $user['bio'] ?? '';
$user['profile_picture'] = $user['profile_picture'] ?? '';

$leftButtons = ''; // Removed Back button
$rightButtons = ''; // Removed Logout button
include 'includes/header.php';
?>

<div class="dashboard-container">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="profile-container">
            <div class="profile-header card">
                <div class="profile-cover" style="background: url('images/indexbg.jpg') center/cover;"></div>
                <div class="profile-content">
                    <div class="profile-avatar">
                        <?php if ($user['profile_picture'] && file_exists("uploads/" . $user['profile_picture'])): ?>
                            <img src="uploads/<?= $user['profile_picture']; ?>" alt="Profile">
                        <?php else: ?>
                            <img src="assets/images/nopic.jpeg" alt="Profile">
                        <?php endif; ?>
                    </div>
                    <div class="profile-info-container">
                        <h2 class="profile-name"><?= $user['firstname'] . ' ' . ($user['middleinitial'] ? $user['middleinitial'] . '. ' : '') . $user['lastname']; ?></h2>
                        <p class="profile-email"><?= $user['email']; ?></p>
                        <div class="profile-info">
                            <p class="profile-course"><?= $user['course'] ?: 'No course specified'; ?></p>
                            <p class="profile-bio"><?= $user['bio'] ?: 'No bio yet'; ?></p>
                        </div>
                        <?php if ($is_own_profile): ?>
                            <button class="btn btn-primary" onclick="toggleEditProfile()">Edit Profile</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if ($is_own_profile): ?>
            <div id="editProfileContainer" class="profile-edit card" style="display: none;">
                <h3>Edit Profile</h3>
                <form action="update_profile.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="firstname" value="<?= $user['firstname']; ?>" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Middle Initial</label>
                        <input type="text" name="middleinitial" value="<?= $user['middleinitial']; ?>" class="form-control" maxlength="1">
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="lastname" value="<?= $user['lastname']; ?>" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Course</label>
                        <select name="course" class="form-control" required>
                            <optgroup label="Science & Technology">
                                <option value="BSCS" <?= $user['course'] == 'BSCS' ? 'selected' : ''; ?>>BS Computer Science</option>
                            </optgroup>
                            <optgroup label="Education">
                                <option value="BPED" <?= $user['course'] == 'BPED' ? 'selected' : ''; ?>>Bachelor of Physical Education</option>
                                <option value="BEED" <?= $user['course'] == 'BEED' ? 'selected' : ''; ?>>Bachelor of Elementary Education</option>
                                <option value="BSED-E" <?= $user['course'] == 'BSED-E' ? 'selected' : ''; ?>>BSED Major in English</option>
                                <option value="BSED-F" <?= $user['course'] == 'BSED-F' ? 'selected' : ''; ?>>BSED Major in Filipino</option>
                                <option value="BSED-M" <?= $user['course'] == 'BSED-M' ? 'selected' : ''; ?>>BSED Major in Mathematics</option>
                            </optgroup>
                            <optgroup label="Business Administration">
                                <option value="BSBA-F" <?= $user['course'] == 'BSBA-F' ? 'selected' : ''; ?>>BSBA Financial Management</option>
                                <option value="BSBA-M" <?= $user['course'] == 'BSBA-M' ? 'selected' : ''; ?>>BSBA Marketing Management</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Bio</label>
                        <textarea name="bio" class="form-control" rows="4"><?= $user['bio']; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Profile Picture</label>
                        <div class="profile-pic-controls">
                            <input type="file" name="profile_picture" class="form-control">
                            <?php if ($user['profile_picture'] && file_exists("uploads/" . $user['profile_picture'])): ?>
                                <button type="button" class="btn btn-danger btn-sm remove-pp-btn" onclick="showRemoveProfilePicWarning()" title="Remove profile picture">
                                    <i class="fas fa-trash"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="edit-profile-actions">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleEditProfile()">Cancel</button>
                    </div>
                </form>
                
                <div class="delete-account-section">
                    <button class="btn btn-danger" onclick="showDeleteAccountWarning()">Delete Account</button>
                </div>
            </div>

            <!-- Add Delete Account Warning Modal -->
            <div id="deleteAccountModal" class="warning-modal">
                <div class="warning-content warning-content-small">
                    <div class="warning-header">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Delete Account</h3>
                    </div>
                    <p>Are you sure you want to delete your account? This action cannot be undone and will delete all your posts, comments, and likes.</p>
                    <div class="warning-actions">
                        <form action="delete_account.php" method="POST">
                            <button type="button" class="btn btn-secondary" onclick="hideDeleteAccountWarning()">Cancel</button>
                            <button type="submit" class="btn btn-danger">Delete Account</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Add Remove Profile Picture Warning Modal -->
            <div id="removeProfilePicModal" class="warning-modal">
                <div class="warning-content warning-content-small">
                    <div class="warning-header">
                        <i class="fas fa-user-circle"></i>
                        <h3>Remove Profile Picture</h3>
                    </div>
                    <p>Are you sure you want to remove your profile picture?</p>
                    <div class="warning-actions">
                        <form action="remove_profile_pic.php" method="POST">
                            <button type="button" class="btn btn-secondary" onclick="hideRemoveProfilePicWarning()">Cancel</button>
                            <button type="submit" class="btn btn-danger">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function toggleEditProfile() {
        const container = document.getElementById('editProfileContainer');
        if (container.style.display === 'none') {
            container.style.display = 'block';
            container.scrollIntoView({ behavior: 'smooth' });
        } else {
            container.style.display = 'none';
        }
    }

    function showDeleteAccountWarning() {
        const modal = document.getElementById('deleteAccountModal');
        modal.style.display = 'flex';
        modal.classList.add('show');
    }

    function hideDeleteAccountWarning() {
        const modal = document.getElementById('deleteAccountModal');
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 200);
    }

    function showRemoveProfilePicWarning() {
        const modal = document.getElementById('removeProfilePicModal');
        modal.style.display = 'flex';
        modal.classList.add('show');
    }

    function hideRemoveProfilePicWarning() {
        const modal = document.getElementById('removeProfilePicModal');
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 200);
    }

    // Add to existing window.onclick event handler
    window.onclick = function(event) {
        const modal = document.getElementById('deleteAccountModal');
        if (event.target == modal) {
            hideDeleteAccountWarning();
        }
    }
</script>
</body>
</html>
