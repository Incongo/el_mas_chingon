<h1><?= $timeSlot->label ?></h1>

<p><strong>Inicio:</strong> <?= $timeSlot->start_time ?></p>
<p><strong>Fin:</strong> <?= $timeSlot->end_time ?></p>

<h3>Reservas en este tramo</h3>

<?php if (!empty($timeSlot->reservations)): ?>
    <ul>
        <?php foreach ($timeSlot->reservations as $res): ?>
            <li>
                Fecha: <?= $res->date ?> —
                Mesa: <?= $res->table_id ?> —
                Usuario: <?= $res->user_id ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No hay reservas en este tramo.</p>
<?php endif; ?>