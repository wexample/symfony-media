<?php

namespace Wexample\SymfonyMedia\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Authentication\Token\NullToken;
use Symfony\Component\Security\Core\Authorization\Voter\VoterInterface;
use Wexample\SymfonyMedia\Entity\Media;
use Wexample\SymfonyMedia\Security\MediaVoter;

/**
 * A public site's pictures read by anyone, its library its people's.
 */
class MediaVoterTest extends TestCase
{
    public function testAPublicReadRoleOpensTheFilesNotTheLibrary(): void
    {
        $voter = $this->voter(granted: ['PUBLIC_ACCESS']);
        $media = new Media('cover.png');

        $this->assertSame(VoterInterface::ACCESS_GRANTED, $voter->vote(new NullToken(), $media, [MediaVoter::READ]));
        $this->assertSame(VoterInterface::ACCESS_DENIED, $voter->vote(new NullToken(), null, [MediaVoter::VIEW]));
        $this->assertSame(VoterInterface::ACCESS_DENIED, $voter->vote(new NullToken(), null, [MediaVoter::MANAGE]));
    }

    public function testARestrictedFileStaysTheManagers(): void
    {
        $media = (new Media('contract.pdf'))->setRestricted(true);

        $this->assertSame(VoterInterface::ACCESS_DENIED, $this->voter(granted: ['PUBLIC_ACCESS'])->vote(new NullToken(), $media, [MediaVoter::READ]));
        $this->assertSame(VoterInterface::ACCESS_GRANTED, $this->voter(granted: ['PUBLIC_ACCESS', 'ROLE_ADMIN'])->vote(new NullToken(), $media, [MediaVoter::READ]));
    }

    /**
     * @param list<string> $granted the roles the visitor holds
     */
    private function voter(array $granted): MediaVoter
    {
        $security = $this->createStub(Security::class);
        $security->method('isGranted')->willReturnCallback(static fn (string $role): bool => in_array($role, $granted, true));

        return new MediaVoter($security, 'ROLE_USER', 'ROLE_ADMIN', 'PUBLIC_ACCESS');
    }
}
