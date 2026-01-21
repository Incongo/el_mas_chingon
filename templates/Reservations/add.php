<h1>Nueva Reserva</h1>

<?= $this->Form->create($reservation) ?>

<?= $this->Form->control('date', [
    'label' => 'Fecha',
    'type' => 'date'
]) ?>

<?= $this->Form->control('table_id', [
    'label' => 'Mesa',
    'options' => $tables
]) ?>

<?= $this->Form->control('time_slot_id', [
    'label' => 'Horario',
    'options' => $timeSlots
]) ?>

<?= $this->Html->link('Reservar', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>

<?= $this->Form->end() ?>