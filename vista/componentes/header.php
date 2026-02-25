<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
<header class="main-header">
    <div class="logo">Planificador</div>
    <nav class="main-nav">
        <a href="inicio_pa.php">Inicio</a>
        <a href="crear_planificacion.php">Crear</a>
        <a href="approval_module.php">Aprobación</a>
    </nav>
    <div class="user-info">
        <?php if (isset($_SESSION['username'])): ?>
            <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <?php endif; ?>
        <a href="../procesamiento/logout.php" class="logout-btn">Salir</a>
    </div>
</header>
