<?php

namespace Wexample\SymfonyMedia\Interface;

use Wexample\SymfonyMedia\Entity\Media;

/**
 * Something with a face (AvatarEntityTrait) — a user, a person, a speaker —:
 * a picture of the library standing for it wherever it is named.
 */
interface AvatarEntityInterface
{
    public function getAvatar(): ?Media;

    public function setAvatar(?Media $avatar): static;
}
