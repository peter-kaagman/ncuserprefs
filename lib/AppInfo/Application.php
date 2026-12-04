<?php

declare(strict_types=1);

namespace OCA\NcUserPrefs\AppInfo;

use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;

use OCP\User\Events\UserFirstTimeLoggedInEvent;
use OCP\User\Events\PostLoginEvent;
use OCA\NcUserPrefs\Listener\FirstLoginListener;
use OCA\NcUserPrefs\Listener\PostLoginListener;

class Application extends App implements IBootstrap {
	public const APP_ID = 'ncuserprefs';

	/** @psalm-suppress PossiblyUnusedMethod */
	public function __construct() {
		parent::__construct(self::APP_ID);
	}

	public function register(IRegistrationContext $context): void {
		$context->registerEventListener(
			UserFirstTimeLoggedInEvent::class,
			FirstLoginListener::class
		);

		$context->registerEventListener(
			PostLoginEvent::class,
			PostLoginListener::class
		);
	}

	public function boot(IBootContext $context): void {
	}
}
