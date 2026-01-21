<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class TablesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('tables');
        $this->setDisplayField('number');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        // Una mesa tiene muchas reservas
        $this->hasMany('Reservations', [
            'foreignKey' => 'table_id',
            'dependent' => true,
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        // Número de mesa
        $validator
            ->integer('number')
            ->requirePresence('number', 'create')
            ->notEmptyString('number', 'El número de mesa es obligatorio');

        // Número de asientos
        $validator
            ->integer('seats')
            ->requirePresence('seats', 'create')
            ->notEmptyString('seats', 'El número de asientos es obligatorio');

        return $validator;
    }
}
