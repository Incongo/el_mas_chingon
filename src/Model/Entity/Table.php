<?php

declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Table extends Entity
{
    protected array $_accessible = [
        'number' => true,
        'seats' => true,
        'created' => true,
        'modified' => true,
        'reservations' => true,
    ];
}
