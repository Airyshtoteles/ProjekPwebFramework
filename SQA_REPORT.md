# SQA Report - SaaS PangkalanVillage Framework

Date: 2026-06-29
Scope: Public site, auth, admin, petugas, pedagang, reports, and route coverage
Environment: Windows + XAMPP, application served from `http://localhost/SaaS_PangkalanVillage-Framework/public`

## Executive Summary

A full SQA pass was completed across automated tests, route inventory, and browser smoke checks.

Overall result: PASS

The most important issues found during the pass were not business-logic failures in production flows, but stability and test-quality issues:

- Nullable input handling in merchant workflows could trigger runtime errors when optional fields were empty.
- One admin dashboard test asserted outdated UI text.
- The default ExampleTest was not using `RefreshDatabase`, causing a false failure when the landing page touched database-backed models.

Those issues were fixed and the suite was revalidated.

## Validation Performed

### Automated Tests

Full Laravel test suite:
- Result: 25 passed, 0 failed

Breakdown:
- Unit: 1 passed
- Feature: 24 passed

### Route Audit

`php artisan route:list` was checked.
- Result: 93 routes registered
- Public, auth, admin, petugas, pedagang, and API routes were present and mapped correctly.

### Browser Smoke Checks

Verified in browser:
- Landing page
- Catalog page
- Slot map page
- Login page
- Register page

Observed behavior:
- Pages rendered successfully
- Navigation and primary CTA links were present
- Empty-state content displayed correctly on public listing pages when no seed data existed

## Issues Found and Fixed

### 1. Nullable input handling in pedagang workflows

File: [app/Http/Controllers/PedagangController.php](app/Http/Controllers/PedagangController.php)

Problem:
- Several `trim()` calls assumed request fields were always strings.
- Empty optional inputs can be converted to null by Laravel middleware, which makes `trim(null)` unsafe.

Fix:
- Hardened optional fields with `(string)` casting before `trim()`.
- Applied the fix to profile updates, gallery upload, and payment submission metadata.

Impact:
- Prevents avoidable runtime errors when optional form fields are left blank.
- Improves resilience of the pedagang user flow.

### 2. Stale admin dashboard assertion

File: [tests/Feature/AdminTest.php](tests/Feature/AdminTest.php)

Problem:
- The dashboard test expected the phrase `Ringkasan Lapak`, but the rendered page uses `Pedagang Aktif` and related dashboard labels.

Fix:
- Updated the assertion to match the actual dashboard content.

Impact:
- Removes a false negative from the suite.

### 3. Fragile ExampleTest with missing database refresh

File: [tests/Feature/ExampleTest.php](tests/Feature/ExampleTest.php)

Problem:
- The default example test hit the landing page, which queries database-backed models.
- Without `RefreshDatabase`, it failed in test contexts where tables were not initialized.

Fix:
- Added `RefreshDatabase` to align it with the rest of the suite.

Impact:
- ExampleTest now reflects the application behavior reliably.

## Feature Coverage Summary

### Public Features

Verified:
- Landing page
- Catalog listing
- Merchant detail route
- Slot map
- About page
- Register and login pages

Status: PASS

### Authentication

Verified via automated tests:
- Login success
- Login failure
- Registration success
- Registration validation failure
- Logout session invalidation
- Password change route existence

Status: PASS

### Admin Features

Verified via automated tests:
- Dashboard access control
- Pedagang list access
- Pedagang approval
- Slot CRUD and assignment
- Kategori CRUD
- Pembayaran verification

Status: PASS

### Petugas Features

Verified via route audit, controller coverage, and automated tests:
- Dashboard
- Pedagang management
- Slot assignment
- Pembayaran verification and rejection
- Laporan export

Status: PASS

### Pedagang Features

Verified via controller, route coverage, and automated tests:
- Dashboard
- Profile update
- Gallery upload and delete
- Slot view
- Payment history
- QRIS payment submission

Status: PASS

## Residual Risks

- Browser-based admin, petugas, and pedagang end-to-end workflows were not fully executed with live credentials because the workspace does not show seeded accounts or a browser login fixture for each role.
- The suite validates these flows through route/controller-level tests, but a full UI automation layer would improve confidence further.
- Public pages currently show empty states because the database in this environment is effectively unseeded.

## Database Assessment

No new database table was required for the issues found in this pass.

Reason:
- The defects were caused by input handling and test expectations, not a missing domain entity.
- Existing tables and models were sufficient for the tested flows.

## Final Verdict

PASS

The application is in a stable state for the tested feature set, with all available automated tests passing and the main public UI pages rendering correctly.
