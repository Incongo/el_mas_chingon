<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>

<div class="card" style="max-width: 480px; margin: 40px auto;">

    <h3 style="margin-bottom: 15px;">Editar usuario</h3>

    <?= $this->Flash->render() ?>

    <?= $this->Form->create($user) ?>

    <fieldset>
        <legend style="margin-bottom: 10px;">
            <?= __('Actualiza los datos del usuario') ?>
        </legend>

        <?= $this->Form->control('name', [
            'label' => 'Nombre completo',
            'required' => true
        ]) ?>

        <?= $this->Form->control('email', [
            'label' => 'Email',
            'required' => true
        ]) ?>

        <?= $this->Form->control('password', [
            'label' => 'Nueva contraseña (opcional)',
            'required' => false
        ]) ?>
    </fieldset>

    <div style="margin-top: 20px;">
        <?= $this->Form->button(__('Guardar cambios'), ['class' => 'btn btn-primary']) ?>
    </div>

    <?= $this->Form->end() ?>

    <div style="margin-top: 20px; text-align: center;">
        <?= $this->Html->link('Volver a mi perfil', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    </div>

</div>