---
description: Integrity check and basic PHP syntax test
---

// turbo-all
1. List all files and directories under the project root and save to `file_list.txt`.
2. Compute SHA‑256 checksums for every file and save to `checksums.txt`.
3. Run `php -l` (syntax lint) on each `.php` file and capture any errors.
4. Verify presence of essential items: `.env.example`, `composer.json`, `vendor/` folder, `uploads/` writable, `backups/` writable, `logs/` writable.
5. If a `phpunit.xml` or `tests/` directory exists, run `vendor/bin/phpunit` and capture the output.
6. Summarize results in `integrity_report.txt`.
