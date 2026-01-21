<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>

<div class="card" style="max-width: 480px; margin: 40px auto;">

    <h3 style="margin-bottom: 15px;">Crear cuenta</h3>

    <?= $this->Flash->render() ?>

    <?= $this->Form->create($user) ?>

    <fieldset>
        <legend style="margin-bottom: 10px;">
            <?= __('Introduce tus datos') ?>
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
            'label' => 'Contraseña',
            'required' => true
        ]) ?>
    </fieldset>

    <div style="margin-top: 20px;">
        <?= $this->Form->button(__('Crear cuenta'), ['class' => 'btn btn-primary']) ?>
    </div>

    <?= $this->Form->end() ?>

    <div style="margin-top: 20px; text-align: center;">
        <?= $this->Html->link('¿Ya tienes cuenta? Inicia sesión', ['action' => 'login'], ['class' => 'btn btn-secondary']) ?>
    </div>

</div>