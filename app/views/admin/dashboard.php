<?php 
// 1. Incluir el Header (Subimos dos niveles para llegar a views y entrar a includes)
include __DIR__ . '/../includes/header.php'; 
?>

<div class="admin-layout">
    
    <?php 
    // 2. Incluir el Sidebar (Está en layouts según tu última captura 005411.png)
    include __DIR__ . '/../layouts/sidebar.php'; 
    ?>

    <main class="admin-main-content">
        <header class="admin-header">
            <h1>Gestión de Contactos</h1>
            <p>Bienvenido, Jayson</p>
        </header>

        <section class="admin-dashboard">
            <h2>Panel de Control: Mensajes Recibidos</h2>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre/Empresa</th>
                            <th>Email</th>
                            <th>Mensaje</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($messages)): ?>
                            <tr><td colspan="6">No hay mensajes nuevos.</td></tr>
                        <?php else: ?>
                            <?php foreach ($messages as $msg): ?>
                            <tr>
                                <td><?= $msg['id'] ?></td>
                                <td><strong><?= htmlspecialchars($msg['name']) ?></strong></td>
                                <td><?= htmlspecialchars($msg['email']) ?></td>
                                <td class="msg-text"><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
                                <td><?= $msg['created_at'] ?></td>
                                <td>
                                    <button class="btn-view" title="Marcar como leído"><i class="fas fa-check"></i></button>
                                    <button class="btn-delete" title="Eliminar"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<?php 
// 3. Incluir el Footer
include __DIR__ . '/../includes/footer.php'; 
?>