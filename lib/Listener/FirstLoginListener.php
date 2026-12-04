<?php

declare(strict_types=1);

namespace OCA\NcUserPrefs\Listener;

use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\User\Events\UserFirstTimeLoggedInEvent;
use OCA\NcUserPrefs\Service\UserPrefsService;

class FirstLoginListener implements IEventListener {

    public function __construct(
        private UserPrefsService $userPrefsService
    ) {
    }

    public function handle(Event $event): void {
        if (!$event instanceof UserFirstTimeLoggedInEvent) {
            return;
        }

        $this->userPrefsService->apply(
            $event->getUser()->getUID(),
            'initialize'
        );
    }
}
