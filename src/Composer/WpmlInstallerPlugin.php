<?php

declare(strict_types=1);

namespace kearisp\WpmlInstaller\Composer;

use Composer\Composer;
use Composer\EventDispatcher\EventSubscriberInterface;
use Composer\IO\IOInterface;
use Composer\Plugin\PluginEvents;
use Composer\Plugin\PluginInterface;
use Composer\Script\Event;


final class WpmlInstallerPlugin implements PluginInterface, EventSubscriberInterface {
    /**
     * {@inheritDoc}
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'pre-install-cmd' => ['onPreCmd', 0],
            'pre-update-cmd'  => ['onPreCmd', 0],
        ];
    }

    public function onPreCmd(Event $event): void
    {
        RepositoryLoader::load($event);
    }

    /**
     * Apply plugin modifications to composer
     *
     * @param Composer    $composer
     * @param IOInterface $io
     */
    public function activate(Composer $composer, IOInterface $io) {}

    /**
     * {@inheritDoc}
     */
    public function deactivate(Composer $composer, IOInterface $io) {}

    /**
     * {@inheritDoc}
     */
    public function uninstall(Composer $composer, IOInterface $io) {}
}
