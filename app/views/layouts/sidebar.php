<aside class="sidebar">
    <div class="brand">
        <h2>Portfolio ERP</h2>
    </div>
    
    <nav class="menu">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <p class="menu-label">Administración</p>
            <a href="dashboard.php" class="active"><i class="fas fa-envelope"></i> Mensajes Recibidos</a>
            <a href="manage_users.php"><i class="fas fa-users"></i> Usuarios</a>
            
        <?php else: ?>
            <p class="menu-label">Mi Cuenta</p>
            <a href="order_dashboard.php"><i class="fas fa-chart-line"></i> Order Dashboard</a>
            <a href="place_order.php"><i class="fas fa-plus-circle"></i> Place Order</a>
            <a href="my_order_history.php"><i class="fas fa-list"></i> My Order History</a>
        <?php endif; ?>
        
        <div class="menu-footer">
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Salir</a>
        </div>
    </nav>
</aside>