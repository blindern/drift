# simplesamlphp

## Testing locally

Since all keys are available in this repo this will start a working
instance where you can log in with "foreningsbruker".

```bash
docker compose up --build

# fix volume on first run
docker compose exec -u root simplesamlphp chown www-data:www-data /storage

# only needed for OpenID Connect
docker compose exec -u www-data simplesamlphp php config/oidc-setup.php
```

http://localhost:8888/simplesaml/

## Testing full flow

See https://github.com/blindern/intern

Run `intern/backend` with the `DEV_SSO` env set.

```bash
DEV_SSO=true php artisan serve --port 8081
```

Trigger login flow at http://localhost:8081/intern/api/saml2/login

## OpenID Connect

[The mobile app](https://github.com/blindern/app) signs in with
[simplesamlphp-module-oidc](https://github.com/simplesamlphp/simplesamlphp-module-oidc)
and sends the access token to `intern`, which checks it with the
[public keys](https://foreningenbs.no/simplesaml/module.php/oidc/jwks).
Settings are in `module_oidc.php` and apps are registered in `oidc-setup.php`,
which runs on every deploy.

Access tokens last an hour. Refresh tokens last a month from the last use, also
after a password change.

If a phone is lost, two things are signed in: the app, and for up to 14 days the
browser. Sessions in the browser are not stored by user, so ending one means
signing everybody out. In the `simplesamlphp` database:

```sql
-- Signs the user out of the app within the hour.
DELETE FROM oidc_access_token WHERE user_id = '<username>';
-- Signs everybody out of the browser. Without it, someone who can unlock the
-- phone can sign in to the app again.
DELETE FROM simplesamlphp_kvstore WHERE _type = 'session';
```
