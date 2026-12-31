<?php

$config["baseurlpath"] = "http://localhost:8888/simplesaml/";
$config["session.cookie.secure"] = false;
$config["session.cookie.samesite"] = "Lax";
$config["language.cookie.samesite"] = "Lax";
// Keeps local app sign-ins out of the real database.
$config["database.dsn"] = "sqlite:/storage/oidc.sqlite";
