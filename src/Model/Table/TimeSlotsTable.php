<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class TimeSlotsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('time_slots');
        $this->setDisplayField('label');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        // Un tramo horario tiene muchas reservas
        $this->hasMany('Reservations', [
            'foreignKey' => 'time_slot_id',
            'dependent' => true,
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        // Nombre del tramo
        $validator
            ->scalar('label')
            ->maxLength('label', 100)
            ->requirePresence('label', 'create')
            ->notEmptyString('label', 'El nombre del tramo es obligatorio');

        // Hora de inicio
        $validator
            ->time('start_time')
            ->requirePresence('start_time', 'create')
            ->notEmptyTime('start_time', 'La hora de inicio es obligatoria');

        // Hora de fin
        $validator
            ->time('end_time')
            ->requirePresence('end_time', 'create')
            ->notEmptyTime('end_time', 'La hora de fin es obligatoria');

        return $validator;
    }
}
