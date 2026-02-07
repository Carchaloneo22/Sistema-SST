<?php
/**
 * Header del sistema
 * Incluir en todas las páginas principales
 */

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<header class="main-header">
    <div class="header-container">
        <div class="header-brand">
            <svg width="40" height="40" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="30" cy="30" r="28" fill="#0066cc" stroke="#004d99" stroke-width="2"/>
                <path d="M20 30L27 37L40 24" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <h1>Sistema de Gestión SST</h1>
        </div>
        
        <nav class="header-nav">
            <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                Dashboard
            </a>
            <?php if (isAdmin()): ?>
            <a href="riesgos.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'riesgos.php' ? 'active' : ''; ?>">
                Matriz de Riesgos
            </a>
            <a href="reportes.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reportes.php' ? 'active' : ''; ?>">
                Reportes
            </a>
            <?php endif; ?>
        </nav>
        
        <div class="user-menu">
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['nombre_completo']); ?></span>
                <span class="user-role"><?php echo ucfirst($_SESSION['rol']); ?></span>
            </div>
            <a href="logout.php" class="logout-btn">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: middle; margin-right: 5px;">
                    <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                    <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                </svg>
                Salir
            </a>
        </div>
    </div>
</header>
