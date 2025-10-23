<!-- sidebar.php -->
<div class="sidebar">
  <h2>Admin Panel</h2>
  <ul>
    <li><a href="index.php">🏠 Dashboard</a></li>
    <li><a href="galeri.php">📸 Galeri</a></li>
    <li><a href="karya.php" class="active">🎨 Karya</a></li>
    <li><a href="logout.php" class="logout">🚪 Logout</a></li>
  </ul>
</div>

<style>
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 220px;
  height: 100vh;
  background: linear-gradient(180deg, #0ea5e9, #3b82f6);
  color: white;
  padding: 20px;
}

.sidebar h2 {
  text-align: center;
  margin-bottom: 30px;
}

.sidebar ul {
  list-style: none;
  padding: 0;
}

.sidebar ul li {
  margin: 15px 0;
}

.sidebar ul li a {
  color: white;
  text-decoration: none;
  font-weight: 600;
  display: block;
  padding: 10px 15px;
  border-radius: 8px;
  transition: 0.3s;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
  background: rgba(255,255,255,0.2);
}

.sidebar .logout {
  background: #f97316;
  margin-top: 20px;
  display: block;
  text-align: center;
}
</style>
