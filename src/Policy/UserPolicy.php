<?php

namespace App\Policy;

use App\Model\Entity\User;
use Authorization\IdentityInterface;

class UserPolicy
{
    // Solo puede editar su propio usuario
    public function canEdit(IdentityInterface $identity, User $user)
    {
        return $identity->getIdentifier() === $user->id;
    }
    public function canDelete(IdentityInterface $identity, User $user)
    {
        return $identity->getIdentifier() === $user->id;
    }
}
