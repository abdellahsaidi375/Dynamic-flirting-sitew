# cleanup.md

## Safe Purge (Executed)

File Name:
`config.php`

Original Code Snippet:
```php
// //#explaining_the_function#
// Central app configuration (DB connection, cookie params)
return [
    'db' => [
        // Set these for your MySQL (XAMPP) instance.
        // Example DSN: mysql:host=127.0.0.1;port=3306;dbname=dynamic_vip_db;charset=utf8mb4
        'dsn' => getenv('DYNAMIC_VIP_DB_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=dynamic_vip_db;charset=utf8mb4',
        'user' => getenv('DYNAMIC_VIP_DB_USER') ?: 'root',
        'pass' => getenv('DYNAMIC_VIP_DB_PASS') ?: '',
    ],
    'session' => [
        // Keep defaults unless you need cross-subdomain cookies.
        'cookie_httponly' => true,
        'cookie_secure' => false,
        'cookie_samesite' => 'Lax',
    ],
];
```

New Optimized Code:
```php
return [
    'db' => [
        'dsn' => getenv('DYNAMIC_VIP_DB_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=dynamic_vip_db;charset=utf8mb4',
        'user' => getenv('DYNAMIC_VIP_DB_USER') ?: 'root',
        'pass' => getenv('DYNAMIC_VIP_DB_PASS') ?: '',
    ],
    'session' => [
        'cookie_httponly' => true,
        'cookie_secure' => false,
        'cookie_samesite' => 'Lax',
    ],
];
```

Reasoning:
Removed non-functional comments and filler lines.

Line Numbers:
`config.php` (before: 4-19, after: 4-14)

Before vs. After (Size/Performance Summary):
20 lines -> 15 lines. No runtime impact.

---

File Name:
`index.php`

Original Code Snippet:
```php
<?php
declare(strict_types=1);

// Entry portal UI (frontend). Backend routes are handled via /api/*.php
?>
```

New Optimized Code:
```php
<?php declare(strict_types=1); ?>
```

Reasoning:
Removed a non-functional header comment and collapsed the PHP prolog to one line.

Line Numbers:
`index.php` (before: 1-5, after: 1)

Before vs. After (Size/Performance Summary):
5 lines -> 1 line. No runtime impact.

---

## Proposals (Not Executed)

File Name:
`api/*` + `admin/*`

Original Code Snippet:
Multiple endpoints repeat the same POST-only + JSON error boilerplate.

New Optimized Code:
Introduce a tiny shared helper (example: `api/_http.php`) with:

```php
<?php declare(strict_types=1);

// //#explaining_the_function#
function require_post(): void { /* ... */ }

// //#explaining_the_function#
function respond(array $payload, int $code = 200): void { /* ... */ }
```

Reasoning:
Removes duplication and reduces per-endpoint noise while keeping behavior identical.

Line Numbers:
Pending approval.

Before vs. After (Size/Performance Summary):
Less code duplicated across endpoints; negligible runtime difference.

---

File Name:
`index.php.backup`

Original Code Snippet:
N/A (entire file)

New Optimized Code:
Delete `index.php.backup` once you confirm we no longer need rollback.

Reasoning:
Dead artifact in a "zero-waste" tree.

Line Numbers:
N/A

Before vs. After (Size/Performance Summary):
Reduces disk footprint; no runtime change.
