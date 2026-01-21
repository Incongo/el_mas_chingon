<h1><?= $this->fetch('title') ?></h1>

<?= $this->Form->create($timeSlot) ?>
<?= $this->Form->control('label', ['label' => 'Nombre del tramo']) ?>
<?= $this->Form->control('start_time', ['label' => 'Hora de inicio', 'type' => 'time']) ?>
<?= $this->Form->control('end_time', ['label' => 'Hora de fin', 'type' => 'time']) ?>
<?= $this->Form->button('Guardar') ?>
<?= $this->Form->end() ?>