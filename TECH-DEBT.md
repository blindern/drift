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
