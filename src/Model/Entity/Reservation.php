<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Reservation extends Entity
{
    protected array $_accessible = [
        'user_id' => true,
        'table_id' => true,
        'time_slot_id' => true,
        'date' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'table' => true,
        'time_slot' => true,
    ];
}
