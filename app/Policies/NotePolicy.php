<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    public function update(User $user, Note $note): bool
    {
        return $user->id === $note->created_by || $user->isSuperAdmin();
    }

    public function delete(User $user, Note $note): bool
    {
        return $user->id === $note->created_by || $user->isSuperAdmin();
    }
}
