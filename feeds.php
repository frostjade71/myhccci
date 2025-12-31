<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$leftButtons = '';
$rightButtons = '';
include 'includes/header.php';

$sql = "SELECT posts.*, users.firstname, users.middleinitial, users.lastname, users.profile_picture 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Feeds | myHCCCI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="create-post card">
                <form action="post.php" method="POST" enctype="multipart/form-data">
                    <textarea class="form-control" name="content" placeholder="What's on your mind?" required></textarea>
                    <div class="image-preview" id="imagePreview" style="display: none;">
                        <img src="#" alt="Preview" id="preview">
                        <button type="button" class="remove-preview" onclick="removePreview()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="post-actions">
                        <div class="image-upload">
                            <input type="file" name="image" id="file-input" class="file-input" accept="image/*" onchange="previewImage(this)">
                            <label for="file-input" class="file-label">
                                <i class="fas fa-image"></i>
                                <span class="tooltip">Add Image</span>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">Post</button>
                    </div>
                </form>
            </div>

            <div class="posts-container">
                <?php while ($post = $result->fetch_assoc()): ?>
                    <div class="post-card">
                        <div class="post-header">
                            <?php if ($post['profile_picture'] && file_exists("uploads/" . $post['profile_picture'])): ?>
                                <img src="uploads/<?= $post['profile_picture']; ?>" class="post-avatar">
                            <?php else: ?>
                                <img src="assets/images/nopic.jpeg" class="post-avatar">
                            <?php endif; ?>
                            <div class="post-meta">
                                <h4><?= $post['firstname'] . ' ' . ($post['middleinitial'] ? $post['middleinitial'] . '. ' : '') . $post['lastname']; ?></h4>
                                <small><?= date('M d, Y', strtotime($post['created_at'])); ?></small>
                            </div>
                        </div>

                        <div class="post-content">
                            <p><?= $post['content']; ?></p>
                            <?php if ($post['image']): ?>
                                <img src="uploads/<?= $post['image']; ?>" class="post-image">
                            <?php endif; ?>
                            <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                            <div class="post-edit-actions">
                                <button class="btn btn-edit" onclick="showEditForm(<?= $post['id']; ?>, `<?= htmlspecialchars($post['content']); ?>`)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button type="button" class="btn btn-delete" onclick="showDeleteWarning(<?= $post['id']; ?>)">Delete Post</button>
                            </div>
                            <div id="edit-form-<?= $post['id']; ?>" class="edit-form" style="display: none;">
                                <form action="edit_post.php" method="POST">
                                    <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                                    <textarea name="content" class="form-control" required></textarea>
                                    <div class="post-actions">
                                        <div class="edit-buttons">
                                            <button type="submit" class="btn btn-primary">Save</button>
                                            <button type="button" class="btn" onclick="hideEditForm(<?= $post['id']; ?>)">Cancel</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="post-actions">
                            <?php
                            $post_id = $post['id'];
                            $like_count = $conn->query("SELECT COUNT(*) as count FROM likes WHERE post_id=$post_id")->fetch_assoc()['count'];
                            $user_liked = $conn->query("SELECT * FROM likes WHERE post_id=$post_id AND user_id=" . $_SESSION['user_id'])->num_rows > 0;
                            ?>
                            <div class="post-interaction-buttons">
                                <form action="like.php" method="POST" class="like-form" onsubmit="return handleLike(event, <?= $post['id']; ?>)">
                                    <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                                    <div class="like-btn-container">
                                        <button type="submit" class="btn like-btn <?= $user_liked ? 'liked' : '' ?>">
                                            <span class="heart-icon">❤️</span>
                                            <span class="like-count" data-post-id="<?= $post['id']; ?>"><?= $like_count ?></span>
                                        </button>
                                        <button type="button" class="btn btn-show-likes" onclick="showLikes(<?= $post['id']; ?>)">
                                            See who liked
                                        </button>
                                    </div>
                                </form>
                                <button class="btn btn-comment" onclick="toggleComment(<?= $post['id']; ?>)">
                                    <i class="fas fa-comment"></i>
                                </button>
                            </div>
                        </div>

                        <div id="comment-container-<?= $post['id']; ?>" class="comment-container" style="display: none;">
                            <form action="comment.php" method="POST" class="comment-form">
                                <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                                <textarea name="comment" class="form-control" placeholder="Write a comment..." required></textarea>
                                <button type="submit" class="btn btn-primary">Submit Comment</button>
                            </form>
                        </div>

                        <div class="comments-section">
                            <?php
                            $post_id = $post['id'];
                            $comment_sql = "SELECT comments.*, users.firstname, users.middleinitial, users.lastname, users.profile_picture 
                                            FROM comments 
                                            JOIN users ON comments.user_id = users.id 
                                            WHERE post_id=$post_id 
                                            ORDER BY created_at DESC";
                            $comments = $conn->query($comment_sql);
                            while ($comment = $comments->fetch_assoc()):
                            ?>
                                <div class="comment-item">
                                    <div class="comment-content">
                                        <div class="comment-header">
                                            <?php if ($comment['profile_picture'] && file_exists("uploads/" . $comment['profile_picture'])): ?>
                                                <img src="uploads/<?= $comment['profile_picture']; ?>" class="comment-avatar">
                                            <?php else: ?>
                                                <img src="assets/images/nopic.jpeg" class="comment-avatar">
                                            <?php endif; ?>
                                            <div class="comment-user-info">
                                                <div class="comment-user-name"><b><?= $comment['firstname'] . ' ' . ($comment['middleinitial'] ? $comment['middleinitial'] . '. ' : '') . $comment['lastname']; ?></b></div>
                                                <div class="comment-details">
                                                    <small><?= date('M d, Y g:i A', strtotime($comment['created_at'])); ?></small>
                                                    <div class="comment-text"><?= $comment['comment']; ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if ($comment['user_id'] == $_SESSION['user_id']): ?>
                                        <button type="button" class="btn-delete-comment" onclick="showCommentDeleteWarning(<?= $comment['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <div id="likesModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>People who liked this post</h3>
            <div id="likesList"></div>
        </div>
    </div>

    <div id="deleteWarningModal" class="warning-modal">
        <div class="warning-content">
            <div class="warning-header">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Delete Post</h3>
            </div>
            <p>Are you sure you want to delete this post? This action cannot be undone.</p>
            <div class="warning-actions">
                <form id="deletePostForm" action="delete_post.php" method="POST">
                    <input type="hidden" name="post_id" id="deletePostId">
                    <button type="button" class="btn btn-secondary" onclick="hideDeleteWarning()">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <div id="deleteCommentModal" class="warning-modal">
        <div class="warning-content warning-content-small">
            <div class="warning-header">
                <i class="fas fa-trash"></i>
                <h3>Delete Comment</h3>
            </div>
            <p>Are you sure you want to delete this comment?</p>
            <div class="warning-actions">
                <form id="deleteCommentForm" action="delete_comment.php" method="POST">
                    <input type="hidden" name="comment_id" id="deleteCommentId">
                    <button type="button" class="btn btn-secondary" onclick="hideCommentDeleteWarning()">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Add this function at the beginning of your existing script section
        function confirmDelete(type) {
            const message = type === 'post' 
                ? 'Are you sure you want to delete this post? This action cannot be undone.'
                : 'Are you sure you want to delete this comment? This action cannot be undone.';
                
            return confirm(message);
        }

        document.getElementById('studentSearch').addEventListener('input', function(e) {
            const searchTerm = e.target.value;
            if (searchTerm.length > 2) {
                fetch(`search_students.php?term=${searchTerm}`)
                    .then(response => response.json())
                    .then(data => {
                        const resultsDiv = document.getElementById('searchResults');
                        resultsDiv.innerHTML = '';
                        data.forEach(student => {
                            const imgSrc = student.profile_picture 
                                ? `uploads/${student.profile_picture}` 
                                : 'includes/nopic.jpeg';
                            resultsDiv.innerHTML += `
                                <div class="search-result-item">
                                    <a href="profile.php?id=${student.id}">
                                        <img src="${imgSrc}" alt="${student.name}">
                                        <span>${student.name}</span>
                                    </a>
                                </div>
                            `;
                        });
                    });
            }
        });

        function showEditForm(postId, content) {
            const editForm = document.getElementById(`edit-form-${postId}`);
            editForm.style.display = 'block';
            editForm.querySelector('textarea').value = content;
        }

        function hideEditForm(postId) {
            document.getElementById(`edit-form-${postId}`).style.display = 'none';
        }

        var modal = document.getElementById("likesModal");
        var span = document.getElementsByClassName("close")[0];

        function showLikes(postId) {
            fetch(`get_likes.php?post_id=${postId}`)
                .then(response => response.json())
                .then(data => {
                    const likesList = document.getElementById('likesList');
                    likesList.innerHTML = '';
                    data.forEach(user => {
                        const imgSrc = user.profile_picture 
                            ? `uploads/${user.profile_picture}` 
                            : 'assets/images/nopic.jpeg';  // Changed from 'includes/nopic.jpeg'
                        likesList.innerHTML += `
                            <div class="like-user">
                                <img src="${imgSrc}" alt="${user.name}">
                                <span>${user.name}</span>
                            </div>
                        `;
                    });
                    modal.style.display = "block";
                });
        }

        span.onclick = function() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            const deleteModal = document.getElementById('deleteWarningModal');
            const commentModal = document.getElementById('deleteCommentModal');
            const likesModal = document.getElementById('likesModal');
            if (event.target == deleteModal) {
                hideDeleteWarning();
            }
            if (event.target == commentModal) {
                hideCommentDeleteWarning();
            }
            if (event.target == likesModal) {
                likesModal.style.display = "none";
            }
        }

        function handleLike(event, postId) {
            event.preventDefault();
            const form = event.target;
            const btn = form.querySelector('.like-btn');
            const heartIcon = btn.querySelector('.heart-icon');
            const countSpan = btn.querySelector('.like-count');

            heartIcon.classList.add('heart-pulse');

            fetch('like.php', {
                method: 'POST',
                body: new FormData(form)
            })
            .then(response => response.json())
            .then(data => {
                countSpan.textContent = data.likes;
                btn.classList.toggle('liked');
                setTimeout(() => {
                    heartIcon.classList.remove('heart-pulse');
                }, 300);
            });

            return false;
        }

        function toggleComment(postId) {
            const container = document.getElementById(`comment-container-${postId}`);
            if (container.style.display === 'none') {
                container.style.display = 'block';
                container.querySelector('textarea').focus();
            } else {
                container.style.display = 'none';
            }
        }

        function showDeleteWarning(postId) {
            const modal = document.getElementById('deleteWarningModal');
            document.getElementById('deletePostId').value = postId;
            modal.style.display = 'flex';
            modal.classList.add('show');
        }

        function hideDeleteWarning() {
            const modal = document.getElementById('deleteWarningModal');
            modal.classList.remove('show');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 200);
        }

        function showCommentDeleteWarning(commentId) {
            const modal = document.getElementById('deleteCommentModal');
            document.getElementById('deleteCommentId').value = commentId;
            modal.style.display = 'flex';
            modal.classList.add('show');
        }

        function hideCommentDeleteWarning() {
            const modal = document.getElementById('deleteCommentModal');
            modal.classList.remove('show');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 200);
        }

        function previewImage(input) {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'flex';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removePreview() {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('imagePreview');
            const fileInput = document.getElementById('file-input');
            preview.src = '#';
            previewContainer.style.display = 'none';
            fileInput.value = '';
        }
    </script>
</body>
</html>
