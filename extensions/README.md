# Server extensions

Drop server-side extensions here. They load at every request, before routing, so
they can register hooks, routes and database tables without touching core.

This folder is intentionally empty in git: everything you add is ignored (see
`.gitignore`). An extension is local to one install.

## How it loads

- `extensions/name.php` is loaded directly.
- `extensions/name/extension.php` is loaded (use a folder when you ship extra
  files: SQL, assets, helper classes).

Dotfiles are skipped. A fatal in one extension is logged and does not take the
site down.

## What an extension can do

Register listeners on core hooks via `Hook::listen($event, $callback, $priority)`.

- `Hook::fire($e, ...$args)` runs an action (side effects only).
- `Hook::filter($e, $value, ...$ctx)` threads a value through listeners; each
  returns the new value.
- `Hook::until($e, ...$args)` stops at the first listener returning non-null
  (middleware / override).

### Hooks fired by core

| Event | Type | Where | Use for |
|-------|------|-------|---------|
| `request.before` | fire | start of every public + api request | IP/abuse blockers, CAPTCHA gate, maintenance |
| `route.public` | until | public router, before payload serve | custom public pages (return true if handled) |
| `route.api` | until | api router, before 404 | custom `/api/...` endpoints (return true if handled) |
| `auth.signup` | filter | registration | validate/transform signup (CAPTCHA, email); throw to reject |
| `auth.username_rule` | filter | username validation and the signup form | replace the username rule (`label`, `type`, `hint`, `pattern`, `message`), e.g. email as username |
| `auth.login` | fire | after successful login | per-rank side effects, welcome back |
| `user.created` | fire | after a user is created | assign rank, send credentials |
| `payload.before_create` | fire | before a payload is created (`$user`) | enforce quota (throw to block) |
| `payload.validate` | fire | after the identifier is validated (`$identifier`, `$user`) | per-role domain and length rules (throw to block) |
| `payload.collect` | filter | when a payload's collect options are saved (`$requested`, `$actor`) | forbid or strip an option, e.g. screenshots (throw or return it changed) |
| `payload.config` | filter | payload build, before assembly (`$config`, `$row`) | override the served config, e.g. force an option off |
| `payload.assembled` | filter | payload build, after assembly | edit the served payload (prepend a header, inject code) |
| `report.before_store` | filter | callback ingest, before store | enrich (geo), or return null to drop |
| `report.stored` | fire | after a report is stored | post-store side effects |
| `report.view` | filter | single report fetch | mask fields by rank (data retention) |
| `alert.report` | fire | alert dispatch | observe a report before alerts |
| `alert.mail` | until | mail alert transport | route mail through an external service (return true to skip default) |
| `alerts.save` | fire | before a user's alert destinations are saved (`$userId`, `$body`) | refuse a destination, e.g. email below a rank (throw to block) |
| `error.message` | filter | before an API error is sent (`$message`, `$status`) | reword an error, e.g. point a rank-locked 403 at the upgrade page |
| `panel.scripts` | filter | panel bundle build | add a client script (see below) |
| `migrate` | fire | migrator run (`$db` arg) | create your own tables |

Roles and capabilities are native: make a role (e.g. `pro`) in the panel and tick
the capabilities it needs. Extensions read `$user['role']` for numeric tiers
(quota, retention) that a boolean capability cannot express.

### Panel scripts

A script added through `panel.scripts` runs in the panel bundle and can use:

- `EZ.extend.page({ name, label, icon, segs, mount })` adds a screen and a menu link.
- `EZ.events.on(name, fn)` listens to panel events. Core emits `ready` (once the signed-in user is loaded, with the user) and `payload:create-modal` (when the create-payload dialog opens, with `{ body, input, submit, admin }`).
- `EZ.router.guard(fn)` runs before every navigation with `(screen, params)`; return another screen name to redirect there (for example to force an upgrade page).

The bundle URL only changes when a file under `assets/` changes, so touch one (for example `assets/js/boot.js`) after editing an extension script.

### Example

```php
<?php
// extensions/geo.php - add Cloudflare geo to each report's meta
Hook::listen('report.before_store', function ($data) {
    if (!empty($_SERVER['HTTP_CF_IPCOUNTRY'])) {
        $data->ez_geo = array(
            'country' => $_SERVER['HTTP_CF_IPCOUNTRY'],
            'city'    => $_SERVER['HTTP_CF_IPCITY'] ?? '',
        );
    }
    return $data;
});
```

Read config/secrets from `.env` via `Config::get('MY_KEY')`; never hardcode keys.
Scripts added via `panel.scripts` are served in the public panel bundle, so keep
secrets server-side (in `extension.php`), never in client JS.
