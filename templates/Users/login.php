<div class="card" style="max-width: 420px; margin: 40px auto;">

    <?= $this->Flash->render() ?>

    <h3 style="margin-bottom: 15px;">Iniciar sesión</h3>

    <?= $this->Form->create() ?>

    <fieldset>
        <legend style="margin-bottom: 10px;">
            <?= __('Introduce tu email y contraseña') ?>
        </legend>

        <?= $this->Form->control('email', [
            'required' => true,
            'label' => 'Email'
        ]) ?>

        <?= $this->Form->control('password', [
            'required' => true,
            'label' => 'Contraseña'
        ]) ?>
    </fieldset>

    <div style="margin-top: 20px;">
        <?= $this->Form->button(__('Entrar'), ['class' => 'btn btn-primary']) ?>
    </div>

    <?= $this->Form->end() ?>

    <div style="margin-top: 20px; text-align: center;">
        <?= $this->Html->link("Crear cuenta nueva", ['action' => 'add'], ['class' => 'btn btn-secondary']) ?>
    </div>

</div>