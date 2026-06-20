# FORK.md — golem15com/wn-system-module

This repository is a golem15 fork of the WinterCMS System module, tracking upstream
`wip/1.3` (the Laravel 12 work-in-progress line). It keeps the upstream composer
package name `winter/wn-system-module` so downstream consumers need no `$require`
changes — the git *source* is overridden via a vcs `repositories` entry in the
superproject; deleting that entry falls back to upstream Packagist.

- **Upstream:** wintercms/wn-system-module @ `wip/1.3`
- **Base SHA:** `aed762e8d64515d2a0abbcb0018a0cd3722a14a0`
- **Base tag:** `golem15-base-wip-1.3` (immutable re-convergence anchor at the fork point)
- **Working branch:** `laravel12` (deliberately distinct from `wip/1.3` so
  `git merge upstream/wip/1.3` stays unambiguous during re-convergence)
- **Branch alias:** `dev-laravel12` → `1.3.x-dev` (set in `composer.json`
  `extra.branch-alias`; lets the superproject pin a plain `^1.3` constraint)
- **upstream remote:** `git@github.com:wintercms/wn-system-module.git`

## Delta commits (cherry-pickable, beyond upstream `wip/1.3`)

- `chore(fork): set dev-laravel12 branch-alias + FORK.md (golem15 base wip/1.3)`
  — adds `extra.branch-alias.dev-laravel12 = 1.3.x-dev` and this FORK.md. No
  behavioral source change.

- `test(fork): vendor ArraySubsetAsserts (PHPUnit 11); drop dms dep + dead pieterocp VCS repo`
  — vendors the `ArraySubsetAsserts` trait + its `ArraySubset` constraint (MIT,
  Copyright 2019 Rafael Dohms) into `tests/concerns/arraysubset/` under the
  **original** `DMS\PHPUnitExtensions\ArraySubset\` namespace, mapped via
  `composer.json` `autoload-dev` PSR-4 (`DMS\PHPUnitExtensions\ArraySubset\` →
  `tests/concerns/arraysubset/`) — so the sole consumer
  `tests/classes/ImageResizerTest.php` needs **no edit** (its `use` line is
  unchanged). The constraint is adapted to PHPUnit 11 `Constraint` signatures
  (`evaluate(mixed …): ?bool`, `toString(bool $exportObjects = false): string`,
  `fail(mixed, string, ?ComparisonFailure …): never`,
  `failureDescription(mixed …): string`); all other logic matches upstream v0.5.0.
  The `dms/phpunit-arraysubset-asserts` require-dev entry and the (now-404)
  `pieterocp` `repositories` VCS entry were **already absent** on this fresh fork
  of `wip/1.3` (grep count 0 for both) — no removal was needed; the build carries
  no personal/transient VCS branch (D-04 / FORK-05). MIT LICENSE retained at
  `tests/concerns/arraysubset/LICENSE`.

## Re-convergence

```bash
git fetch upstream
git merge upstream/wip/1.3            # branch laravel12 ≠ wip/1.3 → unambiguous
# or rebase the minimal golem15 deltas onto a finalized upstream:
git rebase --onto upstream/wip/1.3 golem15-base-wip-1.3 laravel12
```

If upstream ships `winter/wn-system-module@1.3` to Packagist, the cleanest
re-converge is to delete the fork's `repositories` line in the superproject —
`^1.3` then resolves off Packagist with zero plugin churn.
  - code-review fix (Phase 19): ArraySubset toString() -> static PHPUnit\Util\Exporter::export(); assertArraySubset() guard -> plain \InvalidArgumentException (PHPUnit 11 API removals)
