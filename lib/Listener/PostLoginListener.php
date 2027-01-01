<?php

declare(strict_types=1);

namespace OCA\NcUserPrefs\Listener;

use OCA\NcUserPrefs\Exception\ConfigurationException;
use OCA\NcUserPrefs\Service\UserPrefsService;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\User\Events\PostLoginEvent;
use Psr\Log\LoggerInterface;
use Throwable;

/** @implements IEventListener<PostLoginEvent> */
class PostLoginListener implements IEventListener {

	/** @api Instantiated by the Nextcloud container. */
	public function __construct(
		private UserPrefsService $userPrefsService,
		private LoggerInterface $logger,
	) {
	}

	public function handle(Event $event): void {
		if (!$event instanceof PostLoginEvent) {
			return;
		}

		try {
			$uid = $event->getUser()->getUID();

			$this->userPrefsService->apply($uid, 'default');
			$this->userPrefsService->apply($uid, 'enforce');
		} catch (Throwable $e) {
			$this->logger->error(
				'NcUserPrefs: PostLoginListener failed',
				[
					'app' => 'ncuserprefs',
					'exceptionType' => get_class($e),
					'exceptionCode' => $e->getCode(),
					'file' => basename($e->getFile()),
					'line' => $e->getLine(),
					'reason' => $e instanceof ConfigurationException
					? $e->getMessage()
					: 'Unexpected error',
				]
			);
		}
	}
}
