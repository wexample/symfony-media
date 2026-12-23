<?php

namespace Wexample\SymfonyMedia\Tests\Integration;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Wexample\SymfonyHelpers\Entity\Interfaces\MediaEntityInterface;
use Wexample\SymfonyMedia\Entity\Media;

/**
 * A package pointing at MediaEntityInterface reaches the library's Media,
 * the application declaring nothing.
 */
class MediaEntityInterfaceTest extends KernelTestCase
{
    public function testTheInterfaceIsResolvedToTheLibrarysMedia(): void
    {
        self::bootKernel();

        $metadata = self::getContainer()->get('doctrine')->getManager()->getClassMetadata(MediaEntityInterface::class);

        $this->assertSame(Media::class, $metadata->getName());
        $this->assertInstanceOf(MediaEntityInterface::class, new Media('cover.png'));
    }
}
