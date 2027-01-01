<?php

declare(strict_types=1);

namespace OCA\NcUserPrefs\Service;

use OCA\NcUserPrefs\Exception\ConfigurationException;
use OCP\Config\IUserConfig;
use OCP\IConfig;
use Psr\Log\LoggerInterface;
use Throwable;

class UserPrefsService {

	/** @api Instantiated by the Nextcloud container. */
	public function __construct(
		private IConfig $config,
		private IUserConfig $userConfig,
		private LoggerInterface $logger,
	) {
	}

	public function apply(string $uid, string $mode): void {
		$preferences = $this->config->getSystemValue(
			'ncuserprefs',
			[]
		);

		if (!is_array($preferences)) {
			throw new ConfigurationException(
				'ncuserprefs configuration must be an array'
			);
		}

		/** @psalm-suppress MixedAssignment Each raw configuration entry is validated below. */
		foreach ($preferences as $preference) {
			try {
				$this->validatePreference($preference);

				if ($preference['mode'] !== $mode) {
					continue;
				}

				$app = $preference['app'];
				$key = $preference['key'];
				$value = $preference['value'];

				if ($mode === 'default') {
					if ($this->userConfig->hasKey($uid, $app, $key)) {
						continue;
					}
				}

				$this->userConfig->setValueString(
					$uid,
					$app,
					$key,
					$value
				);
			} catch (Throwable $e) {
				$this->logger->error(
					'NcUserPrefs: Failed to apply preference',
					[
						'app' => 'ncuserprefs',
						'uid' => $uid,
						'mode' => $mode,
						'targetApp' => is_array($preference)
						? ($preference['app'] ?? null)
						: null,
						'key' => is_array($preference)
						? ($preference['key'] ?? null)
						: null,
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
	/** @psalm-assert array{app: string, key: string, value: string, mode: string} $preference */
	private function validatePreference(mixed $preference): void {
		if (!is_array($preference)) {
			throw new ConfigurationException(
				'Preference must be an array'
			);
		}

		foreach (['app', 'key', 'value', 'mode'] as $field) {
			if (!array_key_exists($field, $preference)) {
				throw new ConfigurationException(
					"Missing required field: $field"
				);
			}

			if (!is_string($preference[$field])) {
				throw new ConfigurationException(
					"Field '$field' must be a string"
				);
			}
		}

		foreach (['app', 'key'] as $field) {
			if (trim($preference[$field]) === '') {
				throw new ConfigurationException(
					"Field '$field' must not be empty"
				);
			}
		}

		if (!in_array(
			$preference['mode'],
			['initialize', 'default', 'enforce'],
			true
		)) {
			throw new ConfigurationException(
				'Invalid preference mode'
			);
		}
	}
}
