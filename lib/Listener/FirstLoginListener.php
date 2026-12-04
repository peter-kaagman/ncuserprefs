<?php

declare(strict_types=1);

namespace OCA\NcUserPrefs\Listener;

use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\User\Events\UserFirstTimeLoggedInEvent;
use Psr\Log\LoggerInterface;

class FirstLoginListener implements IEventListener {

    public function __construct(
        private LoggerInterface $logger
    ) {
    }

    public function handle(Event $event): void {
        if (!$event instanceof UserFirstTimeLoggedInEvent) {
            return;
        }

        $this->logger->warning(
            'NcUserPrefs: UserFirstTimeLoggedInEvent received'
        );
    }
}
