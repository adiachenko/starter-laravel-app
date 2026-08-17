---
name: write-tests
description: "Apply this project's Laravel testing policy whenever creating, editing, fixing, organizing, reviewing, or running tests. Covers suite placement, file naming, test descriptions, assertion style, external-test boundaries, and verification scope. Use applicable general test-design and framework-specific testing skills alongside this project skill."
---

# Write Tests

Project-specific testing rules for Laravel work. Use this skill for this repository's test organization and verification policy. Use applicable installed skills alongside it for general test design and framework-specific syntax or tooling.

## Suite Placement

- `tests/Feature`: default. Test application behavior from its endpoints inward, asserting only externally observable outcomes. Organize in subfolders by interface: `Web`, `Api`, `Mcp`, `Console`, etc.
- `tests/Unit`: tests for individual classes, mirroring `app/` namespaces. Strict isolation is not required.
- `tests/External`: tests against real services that are not part of the repository-managed ordinary test environment, organized by provider—for example, credentialed remote APIs.
- `tests/ArchTest.php`: application-wide architectural constraints. Protect durable design boundaries without encoding incidental implementation structure.

## Test Support

- Place fixture classes and files in `tests/Fixtures`.
- Place reusable infrastructure setup and inspection helpers in `tests/Concerns`.

## File Naming

Always use the `Test.php` suffix.

- Feature tests group scenarios for the same action in one `{Verb}{Noun}Test.php` file (e.g. `StoreUserTest.php`, `CheckHealthTest.php`). The action owns the file name regardless of which internal classes implement it.
- Unit tests mirror the class: `UserTest.php`, `CreateUserJobTest.php`.
- External tests use descriptive names reflecting what's tested, such as `StripeWebhookTest.php`.

## Test Descriptions

Pattern: `<present-tense verb> <observable outcome> [when <condition>] [for <actor>]`

```php
test('returns validation errors when required registration fields are missing', function () {});
```

## Test Structure

Structure tests with meaningful setup, action, and verification work in explicit Arrange, Act, and Assert phases, using the matching `// --- Arrange ---`, `// --- Act ---`, and `// --- Assert ---` banner comments. Keep tests without three meaningful phases direct.

## Assertions

Prefer explicit assertions that keep each subject and expectation easy to identify. Chain only closely related expectations when doing so makes the test easier to read.

## Execution

Run the smallest scope that proves the change, then expand when risk increases.

```bash
php artisan test --filter="hides sensitive attributes"
php artisan test tests/Unit/Models/UserTest.php
php artisan test --testsuite=Unit
```

Reserve the full mutation suite for major project milestones and explicit requests, after the ordinary test suite passes.
