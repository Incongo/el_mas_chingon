<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class TimeSlot extends Entity
{
    protected array $_accessible = [
        'label' => true,
        'start_time' => true,
        'end_time' => true,
        'created' => true,
        'modified' => true,
        'reservations' => true,
    ];
}
