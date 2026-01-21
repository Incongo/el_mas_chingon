<?php

$appName = 'El Más Chingón';
$user = $this->getRequest()->getAttribute('identity');
?>
<!DOCTYPE html>
<html>

<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= $appName ?> - <?= $this->fetch('title') ?></title>

    <?= $this->Html->meta('icon') ?>

    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Estilos Cantina -->
    <?= $this->Html->css(['cantina']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>

<body>

    <!-- NAV SUPERIOR -->
    <nav class="top-nav <?= $user ? 'nav-with-sidebar' : '' ?>">

        <div class="top-nav-title">
            <a href="<?= $this->Url->build('/') ?>">
                El Más <span>Chingón</span>
            </a>
        </div>

        <div class="top-nav-links">
            <?php if ($user): ?>
                <span><?= h($user->name) ?></span>
                <a href="<?= $this->Url->build('/users/logout'); ?>">Cerrar sesión</a>
            <?php else: ?>
                <a href="<?= $this->Url->build('/users/login'); ?>">Iniciar sesión</a>
                <a href="<?= $this->Url->build('/users/add'); ?>">Registrarse</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="main">

        <?php if ($user): ?>
            <button class="menu-toggle" onclick="toggleSidebar()">☰</button>

            <aside class="side-nav">
                <h4 class="heading">Menú</h4>
                <ul class="side-nav-links">
                    <li><?= $this->Html->link('Inicio', ['controller' => 'Pages', 'action' => 'display', 'home']) ?></li>
                    <li><?= $this->Html->link('Horarios de reserva', ['controller' => 'TimeSlots', 'action' => 'index']) ?></li>
                    <li><?= $this->Html->link('Disponibilidad', ['controller' => 'Reservations', 'action' => 'availability']) ?></li>
                    <li><?= $this->Html->link('Mis reservas', ['controller' => 'Reservations', 'action' => 'index']) ?></li>
                    <li><?= $this->Html->link('Mi perfil', ['controller' => 'Users', 'action' => 'index']) ?></li>
                </ul>
            </aside>
        <?php endif; ?>

        <section class="main-content">
            <div class="container">
                <?= $this->Flash->render() ?>
                <?= $this->fetch('content') ?>
            </div>
        </section>

    </main>

    <footer></footer>

    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.side-nav');
            sidebar.style.display = sidebar.style.display === 'block' ? 'none' : 'block';
        }
    </script>

</body>

</html>