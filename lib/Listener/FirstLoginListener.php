<?php

declare(strict_types=1);

namespace OCA\NcUserPrefs\Listener;

use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\User\Events\UserFirstTimeLoggedInEvent;
use OCP\IConfig;
use Psr\Log\LoggerInterface;

class FirstLoginListener implements IEventListener {

    public function __construct(
        private LoggerInterface $logger,
        private IConfig $config
    ) {
    }

    public function handle(Event $event): void {
        if (!$event instanceof UserFirstTimeLoggedInEvent) {
            return;
        }

        $uid = $event->getUser()->getUID();

        $this->config->setUserValue(
            $uid,
            'photos',
            'photosSourceFolders',
            '["/Publicatie"]'
        );

        $this->logger->warning(
            'NcUserPrefs: Photos preference initialized for ' . $uid
        );
    }
}
