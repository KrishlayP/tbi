# Phase 1: Stabilization and security audit

Date: 2026-11-26

## Baseline

- PHP 8.3.32
- Laravel Framework 10.50.2
- 171 application routes
- `IncubationController.php`: 5,722 lines
- `IncubationDashboardController.php`: 2,940 lines
- `routes/web.php`: 319 lines before Phase 1 changes
- Several Blade templates exceed 1,000 lines; the largest exceeds 4,000 lines.

## High-priority findings addressed

- Role assignment, update, delete, and view routes now require authentication and admin authorization.
- User creation and module-permission mutations now require admin authorization.
- Password changes, profile mutations, document satisfaction, and unlock actions now require authentication.
- Login, password recovery, password change, and unlock endpoints are rate-limited.
- Login regenerates the session ID; logout invalidates the session and rotates the CSRF token.
- Logout is POST-only and all known UI links submit CSRF-protected forms.
- Baseline response security headers are applied globally.
- Regression tests cover sensitive route middleware, POST-only logout, and response headers.

## Remaining risks for Phase 2

- Authorization is inconsistent at the record level. Authenticated incubatees may still be able to request another startup's numeric ID; policies are required.
- File-serving and upload methods need a dedicated path-traversal, MIME, ownership, and storage audit.
- Public registration must be confirmed as a business requirement. If it is not required, disable it.
- Large controllers mix validation, persistence, email, files, and workflow state transitions.
- Database schema contains migrations from multiple product domains and apparent duplicate table histories.
- Existing test coverage is minimal and does not yet characterize the main application/approval workflow.

## Backup and release gate

Run `powershell -ExecutionPolicy Bypass -File scripts/backup.ps1` for a local source/storage snapshot. A production database dump is intentionally not automated until the database engine, credentials, encryption destination, and restore procedure are confirmed.

Before production deployment:

1. Create and encrypt a database dump off-server.
2. Restore it into staging and verify row counts plus critical documents.
3. Run the complete test suite.
4. Confirm public registration and public application routes with the product owner.
5. Deploy to staging, complete workflow UAT, then release with a rollback window.
