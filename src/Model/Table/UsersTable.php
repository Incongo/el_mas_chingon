<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class UsersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        // Relación correcta para tu aplicación:
        // Un usuario puede tener muchas reservas
        $this->hasMany('Reservations', [
            'foreignKey' => 'user_id',
            'dependent' => true,
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        // Nombre
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'El nombre es obligatorio');

        // Email
        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email', 'El email es obligatorio');

        // Password
        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password', 'La contraseña es obligatoria');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        // Email único
        $rules->add($rules->isUnique(['email']), [
            'errorField' => 'email',
            'message' => 'Este email ya está registrado'
        ]);

        return $rules;
    }
}
