<?php

namespace Wexample\SymfonyMedia\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyMedia\Entity\Media;

/**
 * The face of an entity (AvatarEntityInterface): a picture of the library.
 * The picture deleted, the entity has no face again — the design system's
 * avatar then draws its initials.
 */
trait AvatarEntityTrait
{
    #[ORM\ManyToOne(targetEntity: Media::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Media $avatar = null;

    public function getAvatar(): ?Media
    {
        return $this->avatar;
    }

    public function setAvatar(?Media $avatar): static
    {
        $this->avatar = $avatar;

        return $this;
    }
}
