<?php

declare(strict_types=1);

namespace OCA\NcUserPrefs\Service;

use OCP\IConfig;

class UserPrefsService {

    public function __construct(
        private IConfig $config
    ) {
    }

    public function apply(string $uid, string $mode): void {
        $preferences = $this->config->getSystemValue(
            'ncuserprefs',
            []
        );

        foreach ($preferences as $preference) {
            if ($preference['mode'] !== $mode) {
                continue;
            }

            $this->config->setUserValue(
                $uid,
                $preference['app'],
                $preference['key'],
                $preference['value']
            );
        }
    }
}
