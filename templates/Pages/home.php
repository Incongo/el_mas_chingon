<?php
$user = $this->getRequest()->getAttribute('identity');
?>

<div class="card" style="max-width: 700px; margin: 40px auto; text-align: center;">

    <h1 style="font-family: var(--font-titulo); color: var(--oroViejo); margin-bottom: 10px;">
        Bienvenido a El Más Chingón
    </h1>

    <p style="font-size: 18px; margin-bottom: 10px;">
        El sabor auténtico de México, ahora también en tu pantalla.
    </p>

    <p style="font-size: 16px; margin-bottom: 20px;">
        Explora nuestras mesas, consulta la disponibilidad y reserva tu momento especial.
    </p>

    <hr style="border-color: var(--oroViejo); margin: 25px 0;">

    <?php if ($user): ?>

        <h2 style="font-family: var(--font-titulo); color: var(--verdeAgave); margin-bottom: 10px;">
            ¡Hola, <?= h($user->get('name')); ?>!
        </h2>

        <p style="margin-bottom: 20px;">
            Gracias por iniciar sesión. Ya puedes gestionar tus reservas.
        </p>

        <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">

            <?= $this->Html->link(
                'Ver disponibilidad',
                ['controller' => 'Reservations', 'action' => 'availability'],
                ['class' => 'btn btn-primary']
            ) ?>

            <?= $this->Html->link(
                'Mis reservas',
                ['controller' => 'Reservations', 'action' => 'index'],
                ['class' => 'btn btn-secondary']
            ) ?>

            <?= $this->Html->link(
                'Cerrar sesión',
                '/users/logout',
                ['class' => 'btn btn-danger']
            ) ?>

        </div>

    <?php else: ?>

        <h2 style="font-family: var(--font-titulo); color: var(--rojoChile); margin-bottom: 10px;">
            No has iniciado sesión
        </h2>

        <p style="margin-bottom: 20px;">
            Para reservar una mesa, primero debes iniciar sesión o crear una cuenta.
        </p>

        <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">

            <?= $this->Html->link(
                'Iniciar sesión',
                '/users/login',
                ['class' => 'btn btn-primary']
            ) ?>

            <?= $this->Html->link(
                'Crear cuenta',
                '/users/add',
                ['class' => 'btn btn-secondary']
            ) ?>

        </div>

    <?php endif; ?>

</div>