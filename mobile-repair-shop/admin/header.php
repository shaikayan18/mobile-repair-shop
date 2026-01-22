<div class="header">
    <h1>MobifiXX Admin Panel</h1>
    <div class="header-right">
        <div class="user-info">Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></strong></div>
        <button class="btn-logout" onclick="logout()">Logout</button>
    </div>
</div>

<script>
async function logout() {
    try {
        await fetch('../api/auth.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({action: 'logout'})
        });
        window.location.href = 'index.php';
    } catch (error) {
        window.location.href = 'index.php';
    }
}
</script>
