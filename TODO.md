# TODO

Steps in progress only - completed work lives in the git history and in
the action log. Anything not yet actionable belongs to PLAN.md or to an
issue, not here.

- [ ] Phan plugins of ultimateimmo loaded (.phan/plugins/
      ParamMatchRegexPlugin.php and SqlInjectionPlugin.php, copies of
      the Dolibarr core plugins, plus the matching plugin config keys
      and the module name in the name regex): watch the analyse
      workflow on this commit and fix in the code every new finding
      the two plugins raise (the baseline never grows for them);
      purge this entry once the workflow is green.
