Upstream PR: fix(comment-popularity): persist empty vote state on unlog_vote

Executive Summary
- Fixed a bug where HMN_CP_Visitor_Member::unlog_vote did not persist an empty vote state when the last vote was removed, leaving stale data in user meta. The fix ensures the updated vote state (including empty) is persisted, improving data integrity and UI consistency.

What Changed (Upstream)
- inc/class-visitor.php
  - unlog_vote now persists the updated state to hmn_comments_voted_on even when the last vote is removed (empty state is saved).
- tests/test-visitor.php
  - Adjusted tests to reflect not-logged-in path consistency and empty-state handling for unlog behavior.
- changelog.md
  - Not strictly required for upstream PRs; fork changes will be captured in CHANGELOG_UNRELEASED.md on fork.

Why This Matters
- Prevents stale vote data from lingering in user meta when the last vote is cleared.
- Keeps the data model and UI experience in sync for both guest and member voting paths.

Testing
- Run PHPUnit suite for the plugin:
  - composer install (if needed)
  - vendor/bin/phpunit -c comment-popularity/phpunit.xml
- Expected result: all tests pass (the local run previously showed OK for visitor tests after fixes).

Patch/Commit Context (for reviewers)
- The change is isolated to vote unlogging logic and a targeted test update; no behavior changes outside the voting workflow.

How to Validate Locally (commands)
- Ensure remotes and branch exist, then run tests:
  - git fetch upstream
  - git checkout -b fix/upstream-bugfix-base upstream/main
  - git cherry-pick <bugfix-commit-hash> (if you applied earlier commits)
  - composer install
  - vendor/bin/phpunit -c comment-popularity/phpunit.xml

Notes
- Roadmap/Planning artifacts stay on fork and are not part of this upstream PR.
- This PR is designed to be minimal and deterministic to ease review and reduce risk.
