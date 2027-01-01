<?php

declare(strict_types=1);

namespace OCA\NcUserPrefs\AppInfo;

use OCA\NcUserPrefs\Listener\FirstLoginListener;
use OCA\NcUserPrefs\Listener\PostLoginListener;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\User\Events\PostLoginEvent;
use OCP\User\Events\UserFirstTimeLoggedInEvent;

/** @api Nextcloud app entry point. */
class Application extends App implements IBootstrap {
	public const APP_ID = 'ncuserprefs';

	/** @api */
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
