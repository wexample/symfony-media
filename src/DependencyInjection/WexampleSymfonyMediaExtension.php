<?php

namespace Wexample\SymfonyMedia\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Wexample\SymfonyHelpers\DependencyInjection\AbstractWexampleSymfonyExtension;
use Wexample\SymfonyHelpers\Entity\Interfaces\MediaEntityInterface;
use Wexample\SymfonyMedia\Entity\Media;

class WexampleSymfonyMediaExtension extends AbstractWexampleSymfonyExtension
{
    /**
     * A package pointing at a media without depending on the library
     * (MediaEntityInterface) points at this one: the library says so itself,
     * the application has nothing to declare.
     */
    public function prepend(ContainerBuilder $container): void
    {
        parent::prepend($container);

        $container->prependExtensionConfig('doctrine', [
            'orm' => [
                'resolve_target_entities' => [
                    MediaEntityInterface::class => Media::class,
                ],
            ],
        ]);
    }

    public function load(
        array $configs,
        ContainerBuilder $container
    ): void {
        $this->loadConfig(
            __DIR__,
            $container
        );

        $config = $this->processConfiguration(new Configuration(), $configs);

        $container->setParameter('wexample_symfony_media.storage_dir', $config['storage_dir']);
        $container->setParameter('wexample_symfony_media.thumbnail_sizes', $config['thumbnail_sizes']);
        $container->setParameter('wexample_symfony_media.upload_max_size', $config['upload_max_size']);
        $container->setParameter('wexample_symfony_media.view_role', $config['view_role']);
        $container->setParameter('wexample_symfony_media.manage_role', $config['manage_role']);
        $container->setParameter('wexample_symfony_media.read_role', $config['read_role'] ?? $config['view_role']);
    }
}
