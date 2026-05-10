<div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
    <h4>Admin Panel</h4>
    <hr>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="index.php?page=dashboard" class="nav-link text-white">Dashboard</a>
        </li>
        <li class="nav-item">
            <a href="index.php?page=news" class="nav-link text-white">Manajemen Berita</a>
        </li>
        <li class="nav-item mt-4">
            <a href="logout.php" class="nav-link text-danger">Logout (<?= $_SESSION['role']; ?>)</a>
        </li>
    </ul>
</div>