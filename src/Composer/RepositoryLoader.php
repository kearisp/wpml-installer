<?php

declare(strict_types=1);

namespace kearisp\WpmlInstaller\Composer;

use Composer\Repository\RepositoryManager;
use Composer\Script\Event;


final class RepositoryLoader
{
    protected static array $wpmlMap = [
        'wpml/otgs-installer-plugin' => '10420399',
        'wpml/sitepress-multilingual-cms' => '6088',
        'wpml/wpml-string-translation' => '6092',
        'wpml/woocommerce-multilingual' => '637370'
    ];

    public function __construct(
        protected readonly RepositoryManager $repositoryManager
    ) {}

    protected static function loadEnv(): void
    {
        if(!is_file('.env') || !is_readable('.env')) {
            return;
        }

        $env = parse_ini_file('.env', false, INI_SCANNER_RAW) ?: [];

        foreach($env as $name => $value) {
            if(!getenv($name)) {
                putenv($name . '=' . $value);
            }
        }
    }

    public static function load(Event $event): void
    {
        static $initialized = false;

        if($initialized) {
            return;
        }

        $initialized = true;

        self::loadEnv();

        $SITE_KEY = getenv('SITE_KEY');
        $SITE_URL = urlencode(getenv('SITE_URL'));
        $repositories = [];
        $packages = json_decode(file_get_contents('./composer.json'), true)['require'];

        foreach($packages as $package => $version) {
            if(isset(self::$wpmlMap[$package])) {
                $id = self::$wpmlMap[$package];

                $repositories[$package] = [
                    'type' => 'package',
                    'package' => [
                        'name' => $package,
                        'type' => 'wordpress-plugin',
                        'version' => $version,
                        'dist' => [
                            'type' => 'zip',
                            'url' => "https://wpml.org/?download=$id&version=$version&site_key=$SITE_KEY&site_url=$SITE_URL&wpml_version"
                        ]
                    ]
                ];
            }
        }

        $repositoryManager = $event->getComposer()->getRepositoryManager();

        foreach($repositories as $name => $config) {
            $repository = $repositoryManager->createRepository($config['type'], $config, $name);

            $repositoryManager->prependRepository($repository);
        }
    }
}
