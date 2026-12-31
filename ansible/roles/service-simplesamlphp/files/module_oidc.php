<?php

// Lets the resident app sign in with OpenID Connect.
// See https://github.com/simplesamlphp/simplesamlphp-module-oidc/blob/master/docs/3-oidc-configuration.md

use SimpleSAML\Module\oidc\ModuleConfig;

require "/var/simplesamlphp/config/secrets.php";

$config = [
  ModuleConfig::OPTION_PKI_PRIVATE_KEY_FILENAME => "oidc.key",
  ModuleConfig::OPTION_PKI_CERTIFICATE_FILENAME => "oidc.pub",
  ModuleConfig::OPTION_TOKEN_SIGNER => \Lcobucci\JWT\Signer\Rsa\Sha256::class,
  ModuleConfig::OPTION_TOKEN_AUTHORIZATION_CODE_TTL => "PT1M",
  ModuleConfig::OPTION_TOKEN_ACCESS_TOKEN_TTL => "PT1H",
  ModuleConfig::OPTION_TOKEN_REFRESH_TOKEN_TTL => "P1M",
  ModuleConfig::OPTION_AUTH_SOURCE => "fbs-multi",
  ModuleConfig::OPTION_AUTH_USER_IDENTIFIER_ATTRIBUTE => "username",
  // The filters in saml20-idp-hosted.php do not run for OpenID Connect.
  ModuleConfig::OPTION_AUTH_PROCESSING_FILTERS => [
    5 => [
      "class" => "fbs:GoogleAccount",
      "api_url" => "https://foreningenbs.no/users-api",
      "hmac_key" => $secret_fbs_api_hmac_key,
      "attribute_prefix" => "googleoidc.",
    ],
    6 => [
      "class" => "fbs:Vipps",
      "api_url" => "https://foreningenbs.no/users-api",
      "hmac_key" => $secret_fbs_api_hmac_key,
      "attribute_prefix" => "vipps.",
    ],
    // What is left is stored in the database.
    10 => [
      "class" => "core:AttributeLimit",
      "username",
    ],
  ],
];
