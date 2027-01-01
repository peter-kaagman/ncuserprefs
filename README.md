# NcUserPrefs

Centrally manage user preferences in Nextcloud.

NcUserPrefs allows administrators to initialize, provide defaults for, or enforce user preferences through the Nextcloud system configuration.

## Features

- Centrally managed user preferences.
- Three configuration modes: `initialize`, `default` and `enforce`.
- Configuration validation and error logging.
- Support for multiple preferences across different Nextcloud apps.
- No additional database tables, background jobs or frontend required.

## Configuration

Create a file named `ncuserprefs.config.php` in your Nextcloud `config` directory.

```php
<?php

$CONFIG = [
    'ncuserprefs' => [
        [
            'app' => 'photos',
            'key' => 'photosSourceFolders',
            'value' => '["/Publicatie"]',
            'mode' => 'initialize',
        ],
    ],
];
```

Each preference requires four fields:

| Field | Description |
|---|---|
| `app` | Nextcloud application ID |
| `key` | User preference key |
| `value` | Preference value as a string |
| `mode` | Configuration mode |

## Configuration modes

| Mode | Behaviour |
|---|---|
| `initialize` | Sets the preference on the user's first login. |
| `default` | Sets the preference during login if it does not already exist. |
| `enforce` | Sets the configured preference during login, replacing any existing value. |

The `enforce` mode does not prevent users from changing a preference during their session.

## Examples

### Suggest a dashboard layout

Add this entry to the `ncuserprefs` array to show recommended files, Talk mentions and announcements in that order. Enable the corresponding apps first.

```php
[
    'app' => 'dashboard',
    'key' => 'layout',
    'value' => 'recommendations,spreed,announcementcenter',
    'mode' => 'default',
],
```

At the next login, users without a saved layout receive this preference. Existing layouts and subsequent edits are preserved. Changing this example later only affects users whose layout is still unset.

### Multiple Photos source folders

```php
[
    'app' => 'photos',
    'key' => 'photosSourceFolders',
    'value' => '["/Photos","/Publicatie"]',
    'mode' => 'enforce',
],
```

### Photos source folder within a subdirectory

```php
[
    'app' => 'photos',
    'key' => 'photosSourceFolders',
    'value' => '["/Publicatie/public"]',
    'mode' => 'default',
],
```

## Installation

Place the `ncuserprefs` application directory in your Nextcloud custom apps directory and enable the application:

```bash
php occ app:enable ncuserprefs
```

To disable the application:

```bash
php occ app:disable ncuserprefs
```

Disabling the application does not revert previously applied preferences.

## Troubleshooting

Configuration and preference errors are reported in the Nextcloud log. Search for `NcUserPrefs` to find relevant messages.

Individual preference errors are handled independently.

## Limitations

- Configuration applies to all users.
- Only string preferences are currently supported.
- Preferences are applied through login events, not continuously.
- The administrator is responsible for selecting valid application IDs, preference keys and values.

## Compatibility

Requires Nextcloud 32–35. The app uses `OCP\Config\IUserConfig`, introduced in Nextcloud 32.

Functionally tested with Nextcloud 35.0.2.2, including authentication through Authentik using OpenID Connect.

## Issues

Report issues at:

https://github.com/peter-kaagman/NcUserPrefs/issues

