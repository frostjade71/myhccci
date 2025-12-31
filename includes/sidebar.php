<div class="sidebar">
    <div class="sidebar-search">
        <input type="text" id="studentSearch" class="search-input" placeholder="Search students...">
        <div id="searchResults" class="search-results"></div>
    </div>
    <div class="sidebar-menu">
        <a href="dashboard.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="feeds.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'feeds.php' ? 'active' : '' ?>">
            <i class="fas fa-rss"></i>
            <span>Feeds</span>
        </a>
        <a href="profile.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </a>
        <a href="students.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'students.php' ? 'active' : '' ?>">
            <i class="fas fa-users"></i>
            <span>Departments</span>
        </a>
    </div>
    <div class="sidebar-bottom">
        <a href="#" class="menu-item" onclick="showLogoutModal(); return false;">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-content warning-content warning-content-small">
        <div class="warning-header">
            <i class="fas fa-sign-out-alt"></i>
            <h3>Logout Confirmation</h3>
        </div>
        <p>Are you sure you want to logout?</p>
        <div class="warning-actions">
            <button class="btn btn-secondary" onclick="hideLogoutModal()">Cancel</button>
            <form action="logout.php" method="POST" style="display: inline;">
                <button type="submit" class="btn btn-primary">Logout</button>
            </form>
        </div>
    </div>
</div>

<script>
function showLogoutModal() {
    document.getElementById('logoutModal').style.display = 'flex';
}

function hideLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('logoutModal');
    if (event.target == modal) {
        hideLogoutModal();
    }
}
</script>
