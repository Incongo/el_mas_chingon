<h1>Mi Perfil</h1>

<p><strong>Nombre:</strong> <?= h($user->name) ?></p>
<p><strong>Email:</strong> <?= h($user->email) ?></p>

<?= $this->Html->link('Editar perfil', ['action' => 'edit', $user->id], ['class' => 'button']) ?>