<?php
require_once '../config.php';
requireAdmin();

if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM users WHERE id='$id' AND user_type='user'")) {
        $_SESSION['message'] = "User deleted successfully";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Error deleting user: " . mysqli_error($conn);
        $_SESSION['message_type'] = "error";
    }
    header("Location: /furniture/admin/manage_users.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_id'])) {
    $id = mysqli_real_escape_string($conn, $_POST['edit_id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $user_type = mysqli_real_escape_string($conn, $_POST['user_type']);
    
    $sql = "UPDATE users SET username='$username', email='$email', user_type='$user_type' WHERE id='$id'";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "User updated successfully";
        $_SESSION['message_type'] = "success";
        header("Location: /furniture/admin/manage_users.php");
        exit();
    } else {
        $_SESSION['message'] = "Error updating user: " . mysqli_error($conn);
        $_SESSION['message_type'] = "error";
        header("Location: /furniture/admin/manage_users.php");
        exit();
    }
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");

if (!$users) {
    die("Database error: " . mysqli_error($conn));
}
?>

<?php include '../header.php'; ?>

<h2>Manage Users</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>User Type</th>
        <th>Created At</th>
        <th>Actions</th>
    </tr>
    
    <?php while ($user = mysqli_fetch_assoc($users)): ?>
    <tr>
        <td><?php echo $user['id']; ?></td>
        <td><?php echo $user['username']; ?></td>
        <td><?php echo $user['email']; ?></td>
        <td><?php echo $user['user_type']; ?></td>
        <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
        <td>
            <button onclick="showEditForm(<?php echo $user['id']; ?>, '<?php echo $user['username']; ?>', '<?php echo $user['email']; ?>', '<?php echo $user['user_type']; ?>')" 
                    class="btn">Edit</button>
            
            <?php if ($user['user_type'] == 'user'): ?>
                <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger" 
                   onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<div id="editForm" style="display: none; margin-top: 30px; padding: 20px; background: #f9f9f9; border-radius: 5px;">
    <h3>Edit User</h3>
    <form method="POST" action="">
        <input type="hidden" id="edit_id" name="edit_id">
        
        <div class="form-group">
            <label>Username:</label>
            <input type="text" id="edit_username" name="username" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" id="edit_email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>User Type:</label>
            <select id="edit_user_type" name="user_type">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        
        <button type="submit" class="btn">Update User</button>
        <button type="button" class="btn btn-danger" onclick="hideEditForm()">Cancel</button>
    </form>
</div>

<script>
function showEditForm(id, username, email, userType) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_user_type').value = userType;
    document.getElementById('editForm').style.display = 'block';
    
    document.getElementById('editForm').scrollIntoView({ behavior: 'smooth' });
}

function hideEditForm() {
    document.getElementById('editForm').style.display = 'none';
}
</script>

<?php include '../footer.php'; ?>