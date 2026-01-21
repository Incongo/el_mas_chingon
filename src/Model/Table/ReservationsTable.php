<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\RulesChecker;

class ReservationsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('reservations');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        // Relaciones
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('Tables', [
            'foreignKey' => 'table_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('TimeSlots', [
            'foreignKey' => 'time_slot_id',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->date('date')
            ->requirePresence('date', 'create')
            ->notEmptyDate('date', 'La fecha es obligatoria');

        $validator
            ->integer('table_id')
            ->notEmptyString('table_id', 'La mesa es obligatoria');

        $validator
            ->integer('time_slot_id')
            ->notEmptyString('time_slot_id', 'El tramo horario es obligatorio');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        // Validar existencia de claves foráneas
        $rules->add($rules->existsIn(['user_id'], 'Users'));
        $rules->add($rules->existsIn(['table_id'], 'Tables'));
        $rules->add($rules->existsIn(['time_slot_id'], 'TimeSlots'));

        // Validación de reserva única
        $rules->add($rules->isUnique(
            ['table_id', 'date', 'time_slot_id'],
            'Esta mesa ya está reservada en ese día y horario.'
        ));

        return $rules;
    }
}
