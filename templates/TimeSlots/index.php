<h1>Horarios de reserva</h1>

<table class="table">
    <tr>
        <th>Inicio</th>
        <th>Fin</th>

    </tr>

    <?php foreach ($timeSlots as $slot): ?>
        <tr>
            <td><?= $slot->start_time ?></td>
            <td><?= $slot->end_time ?></td>
            <td>

            </td>
        </tr>
    <?php endforeach; ?>
</table>