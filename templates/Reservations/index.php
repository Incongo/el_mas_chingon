<h1>Mis Reservas</h1>

<?= $this->Html->link('Nueva Reserva', ['controller' => 'Reservations', 'action' => 'add'], ['class' => 'button float-right']) ?>

<h2>Próximas reservas</h2>

<?php if ($upcoming->count()): ?>
    <table class="table">
        <tr>
            <th>Fecha</th>
            <th>Mesa</th>
            <th>Horario</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($upcoming as $res): ?>
            <tr>
                <td><?= $res->date ?></td>
                <td>Mesa <?= $res->table->number ?></td>
                <td><?= $res->time_slot->label ?></td>
                <td>
                    <?= $this->Form->postLink(
                        'Cancelar',
                        ['controller' => 'Reservations', 'action' => 'delete', $res->id],
                        ['confirm' => '¿Seguro que deseas cancelar esta reserva?']
                    ) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table class="table">
<?php else: ?>
    <p>No tienes próximas reservas.</p>
<?php endif; ?>


<h2>Reservas pasadas</h2>

<?php if ($past->count()): ?>
    <table>
        <tr>
            <th>Fecha</th>
            <th>Mesa</th>
            <th>Horario</th>
        </tr>

        <?php foreach ($past as $res): ?>
            <tr>
                <td><?= $res->date ?></td>
                <td>Mesa <?= $res->table->number ?></td>
                <td><?= $res->time_slot->label ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>No tienes reservas pasadas.</p>
<?php endif; ?>