<h1>Disponibilidad de Mesas</h1>

<div class="card" style="max-width: 900px; margin: 20px auto;">

    <?= $this->Form->create(null, ['type' => 'get']) ?>

    <div style="margin-bottom: 20px;">
        <?= $this->Form->control('date', [
            'label' => 'Selecciona una fecha',
            'type' => 'date',
            'value' => $date
        ]) ?>
    </div>

    <?= $this->Form->button('Ver disponibilidad', ['class' => 'btn btn-primary']) ?>
    <?= $this->Form->end() ?>

</div>

<hr>

<div class="table-wrapper">
    <table class="table">
        <tr>
            <th>Mesa</th>
            <?php foreach ($timeSlots as $slot): ?>
                <th><?= $slot->label ?></th>
            <?php endforeach; ?>
        </tr>

        <?php foreach ($tables as $table): ?>
            <tr>
                <td><strong>Mesa <?= $table->number ?></strong></td>

                <?php foreach ($timeSlots as $slot): ?>

                    <?php
                    $isReserved = false;
                    $reservedBy = null;

                    if (!empty($reservations[$table->id])) {
                        foreach ($reservations[$table->id] as $res) {
                            if ($res->time_slot_id == $slot->id) {
                                $isReserved = true;
                                $reservedBy = $res->user->name;
                            }
                        }
                    }
                    ?>

                    <td>
                        <?php if ($isReserved): ?>
                            <span class="reserved-tag">
                                Ocupado<br>
                                <small><?= h($reservedBy) ?></small>
                            </span>
                        <?php else: ?>
                            <?= $this->Html->link(
                                'Reservar',
                                [
                                    'controller' => 'Reservations',
                                    'action' => 'add',
                                    '?' => [
                                        'table_id' => $table->id,
                                        'time_slot_id' => $slot->id,
                                        'date' => $date
                                    ]
                                ],
                                ['class' => 'btn btn-secondary']
                            ) ?>
                        <?php endif; ?>
                    </td>

                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</div>