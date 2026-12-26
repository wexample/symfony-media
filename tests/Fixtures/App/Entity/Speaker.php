<?php

namespace Wexample\SymfonyMedia\Tests\Fixtures\App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyMedia\Entity\Traits\AvatarEntityTrait;
use Wexample\SymfonyMedia\Interface\AvatarEntityInterface;

/**
 * Someone with a face, as an application writes one.
 */
#[ORM\Entity]
class Speaker extends AbstractEntity implements AvatarEntityInterface
{
    use AvatarEntityTrait;
}
