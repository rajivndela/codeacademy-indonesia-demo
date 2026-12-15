# Runtime Validation Report

**Generated:** 2026-12-16T02:58:12+08:00  
**Target:** `C:\xampp\htdocs\codeacademy-indonesia`

## Summary

| Step | Status | Exit code | Details |
|---|---|---:|---|
| Startup | PASS | 0 | Playwright started `php artisan serve --host 127.0.0.1 --port 8137`; its HTTP readiness check succeeded. Exact startup duration was not recorded. |
| Laravel tests | PASS | 0 | 91 passed, 755 assertions, SQLite in-memory. |
| JavaScript unit tests | PASS | 0 | 5 passed. |
| Browser E2E | PASS | 0 | 5 passed, 0 failed; Chromium against the running Laravel app and a temporary seeded SQLite database. |
| Production build | PASS | 0 | `npm run build` succeeded; Vite reported oversized output chunks (see findings). |
| Dependency audit | PASS | 0 | `npm audit`: 0 vulnerabilities; `composer audit`: no advisories. |

**Overall:** PASS for the test and build commands run. This does **not** mean all 14 project stages or all website features have been audited.

## Test Evidence

Browser flows exercised:
- Invalid login rejection, student profile update persistence, and role-specific admin/instructor dashboards.
- Student enrollment, lesson progress persistence, and Premium pricing visibility.
- Interactive HTML preview, malformed HTML diagnostics without browser repair, and clearing editor content without stale preview/output.

The editor E2E helper was corrected to explicitly delete the selected Monaco content before inserting replacement code. The profile test now locates the form by its `#name` field rather than assuming a relative form action URL.

## Environment and Coverage Gaps

- **Docker:** UNAVAILABLE. The CLI exists, but `docker info` failed because `npipe:////./pipe/dockerDesktopLinuxEngine` could not be found. Database validation therefore used SQLite; MySQL/Docker-backed infrastructure was not exercised. No project Compose configuration was found.
- **Node.js:** AVAILABLE (`v22.23.3`).
- **Playwright:** AVAILABLE and executed successfully with headless Chromium; browser-tier fallback was not used.
- No endpoint-contract script or 14-stage acceptance checklist was found in the project root. `php artisan route:list` reports 203 routes; this run did not manually probe every route.
- These tests do not establish production payment-gateway, SMTP, MySQL, deployment, full certificate, upload, accessibility/responsive, or every supported editor-language behavior. Those remain to be tested against their real integrations and acceptance criteria.

## Findings

| Severity | Finding | Status |
|---|---|---|
| Medium | Vite warns about large chunks: the build includes an approximately 1.33 MB app bundle and a 4.19 MB register bundle (before gzip); the TypeScript worker is approximately 7.09 MB. This may affect initial load and editor-page performance. | Not changed in this validation pass. |
| High | Real database and deployment validation remain unverified because Docker's daemon is unavailable and no project deployment configuration/checklist was identified. | Open; requires a functioning Docker/MySQL or deployment environment. |
| Medium | Browser E2E currently covers five representative flows rather than every registered route and role-specific feature. | Open; expand once the 14-stage acceptance criteria are available. |

## Verdict

```yaml
environment:
  docker: UNAVAILABLE — docker info could not connect to npipe:////./pipe/dockerDesktopLinuxEngine
  node: AVAILABLE — v22.23.3
  playwright: AVAILABLE — Chromium browser E2E executed successfully
  infra-tier: FALLBACK(embedded/in-memory) — SQLite used because the Docker daemon was unavailable
  browser-tier: PRIMARY(Playwright) — 5 browser tests passed
startup: PASS — php artisan serve --host 127.0.0.1 --port 8137; Playwright HTTP readiness check passed; duration not recorded
integration: PASS — exit_code: 0, passed: 91, failed: 0, skipped: 0, 755 assertions, SQLite in-memory; real MySQL not exercised
e2e: PASS — exit_code: 0, passed: 5, failed: 0; authentication/profile, role dashboards, learning/progress/Premium, HTML editor/preview
overall: NEEDS_SIGNOFF — executed test tiers and build passed; full 14-stage, real-infrastructure, and deployment audits remain outstanding
```
