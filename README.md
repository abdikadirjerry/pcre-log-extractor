# RegexForge — Stateless PHP 8 PCRE Log Extractor & ReDoS Studio (`php-pcre-log-extractor`)

A zero-dependency, database-free **PCRE Regular Expression Named-Group Tester, Multi-Line Structured Log Field Extractor, and Static ReDoS Backtracking Auditor** built with pure PHP 8.

## Core Engineering Features
- **PCRE Named-Group Inspector (`src/RegexEngine.php`):** Compiles PCRE expressions safely with custom error handlers and extracts byte offsets, lengths, and named capture subpatterns (`(?<name>...)`).
- **Multi-Line Log Field Extractor (`src/LogExtractor.php`):** Transforms unstructured server/gateway log streams into structured columnar tables while isolating unmatched lines.
- **Static ReDoS Backtracking Auditor (`src/RedosAuditor.php`) & JSON API (`GET /api/extract`):** Flags nested quantifiers (`(a+)+`), multiple greedy wildcards (`.*`), and unanchored prefixes before production deployment.

## Running Locally
```bash
php -S 127.0.0.1:8091 -t public
```
Open `http://127.0.0.1:8091` in your browser, or run the CLI test suite:
```bash
php tests/run_all.php
```
