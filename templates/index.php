<?php

declare(strict_types=1);

use OCP\Util;

Util::addScript(OCA\NcUserPrefs\AppInfo\Application::APP_ID, OCA\NcUserPrefs\AppInfo\Application::APP_ID . '-main');
Util::addStyle(OCA\NcUserPrefs\AppInfo\Application::APP_ID, OCA\NcUserPrefs\AppInfo\Application::APP_ID . '-main');

?>

<div id="ncuserprefs"></div>
