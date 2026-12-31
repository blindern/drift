<?php

// Creates the tables for OpenID Connect, registers the apps and removes expired
// tokens. Runs on every deploy.

require_once "/var/simplesamlphp/vendor/simplesamlphp/simplesamlphp/src/_autoload.php";

use SimpleSAML\Database;
use SimpleSAML\Module\oidc\Factories\Entities\ClientEntityFactory;
use SimpleSAML\Module\oidc\Repositories\AccessTokenRepository;
use SimpleSAML\Module\oidc\Repositories\AuthCodeRepository;
use SimpleSAML\Module\oidc\Repositories\ClientRepository;
use SimpleSAML\Module\oidc\Repositories\RefreshTokenRepository;
use SimpleSAML\Module\oidc\Services\Container;
use SimpleSAML\Module\oidc\Services\DatabaseMigration;

(new DatabaseMigration(Database::getInstance()))->migrate();

$container = new Container();
$clients = $container->get(ClientRepository::class);
$app = $container->get(ClientEntityFactory::class)->fromData(
  id: "blindern-app",
  // An app can't keep a secret, so this is never used.
  secret: bin2hex(random_bytes(32)),
  name: "Blindern Studenterhjem",
  description: "https://github.com/blindern/app",
  redirectUri: ["no.foreningenbs.app://login"],
  scopes: ["openid", "offline_access"],
  isEnabled: true,
);
$clients->findById("blindern-app") ? $clients->update($app) : $clients->add($app);

foreach ([AccessTokenRepository::class, AuthCodeRepository::class, RefreshTokenRepository::class] as $repository) {
    $container->get($repository)->removeExpired();
}
