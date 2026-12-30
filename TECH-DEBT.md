# Tech debt

Known leftovers to clean up. Remove an item when it is done.

## Unused databases for UKA 2015–2019

The UKA sites for 2015–2019 were WordPress until December 2026, when they became
static pages in [uka-web](https://github.com/blindern/uka-web). Their databases on
`mysql-1` are no longer used: `uka_15`, `uka_16`, `uka_17`, `uka_18` and `uka_19`.

They are kept for a while in case something is missing from the static pages.

To clean up, from February 2027:

1. Check that the static sites look complete.
2. Check that a recent backup contains the five databases.
3. Drop the databases, and any MySQL users only they use.

Do not drop `uka_11`–`uka_14` (the sites for 2011–2014 still use them) or
`uka_billett` (the ticket system).

## PHP 8.6 for billett and the login service

web-1 and uka-web run PHP 8.6. [billett](https://github.com/blindern/billett/pull/247)
and `simplesamlphp` are still on 8.5, because the protobuf extension does not
compile on 8.6 until version 5.38.0 (protobuf 38). There is no hurry: 8.5 gets
security fixes until the end of 2029.

The official 8.6 image no longer includes `mbstring` or `pecl`, so install or
replace them in the Dockerfile.

1. Finish the billett PR. How to is in its comments.
2. In `simplesamlphp`, move to protobuf 38 and `league/oauth2-client` 2.10.1 or
   newer, and remove the PHP 8.5 pin in `renovate.json`. Test a full login
   locally first, since every service depends on it.
