## Installation

Register `Wexample\SymfonyScheduleDs\WexampleSymfonyScheduleDsBundle` in `config/bundles.php`, after `symfony-schedule`'s bundle. The page extends the application's `@front/layouts/private/layout.html.twig`; a menu entry is `{{ menu_item('schedule_index') }}`.

## Access

`wexample_symfony_schedule_ds.access_role`, `ROLE_ADMIN` by default: src/Security/ScheduleAccessVoter.php grants the page to whoever holds it.
