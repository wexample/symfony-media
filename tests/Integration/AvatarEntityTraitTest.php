<?php

namespace Wexample\SymfonyMedia\Tests\Integration;

use Wexample\SymfonyMedia\Service\MediaStorage;
use Wexample\SymfonyMedia\Tests\Fixtures\App\Entity\Speaker;

class AvatarEntityTraitTest extends AbstractMediaTestCase
{
    public function testAFaceIsAPictureOfTheLibraryForgottenWithIt(): void
    {
        $picture = $this->service(MediaStorage::class)->import($this->png(100, 100), 'carole.png');
        $speaker = (new Speaker())->setAvatar($picture);
        $this->entityManager->persist($speaker);
        $this->entityManager->flush();
        $this->entityManager->clear();

        $speaker = $this->entityManager->find(Speaker::class, $speaker->getId());
        $this->assertSame('carole.png', $speaker->getAvatar()->getOriginalName());

        // Forgotten by the database with its picture — which SQLite, its foreign
        // keys off, does not apply here.
        $joinColumn = $this->entityManager->getClassMetadata(Speaker::class)->getAssociationMapping('avatar')->joinColumns[0];
        $this->assertSame('SET NULL', $joinColumn->onDelete);
        $this->assertTrue($joinColumn->nullable);
    }
}
