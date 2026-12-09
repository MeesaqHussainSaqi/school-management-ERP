# School Management System — Engineering Portfolio Sample

A **sanitized, source-derived portfolio sample** prepared from the private `sms` (Laravel) and
`sms_front` (React/TypeScript) repositories.

> **Portfolio sample.** This is a curated set of representative excerpts and architecture notes,
> not a complete runnable copy of the original application. The original repositories are unchanged.

## Project overview

The source application is a multi-school / multi-campus school-management platform with
separate Laravel API and React/TypeScript frontend repositories.

### Observed technology stack

- **Backend:** PHP 8.2+, Laravel 11, Laravel Sanctum, Spatie Laravel Permission, MySQL-compatible
  relational data model, Stripe PHP SDK.
- **Frontend:** React 18, TypeScript, Vite, Redux Toolkit, Axios, React Router.
- **Integration:** REST API services, token-based authentication, campus selection, role and
  permission-aware routes.

### Representative functional areas observed in the source

- School and campus management
- User, role, and permission management
- Student profiles and enrollments
- Academic years, classes, and sections
- Attendance marking and reporting
- Student promotion and transfer workflows
- Fee structures, invoices, and payment integration

## Architecture at a glance

```text
React + TypeScript client
  ├── Views / feature modules
  ├── Typed feature API services
  ├── Shared Axios API client
  └── Redux-backed authentication and session state
             │ REST / JSON
             ▼
Laravel API
  ├── API routes and controllers
  ├── Service layer (business workflows)
  ├── Repository interfaces / implementations
  ├── Eloquent models and relational schema
  ├── Sanctum authentication
  └── Campus-scoped permissions
```

## Selected engineering examples

1. `backend/StudentEnrollmentRepository.php` — repository implementation for active
   enrollments, campus/class/section filters, and roll-number generation.
2. `backend/StudentEnrollmentService.excerpt.php` — selected enrollment workflow excerpt,
   showing transaction boundaries, previous-current enrollment handling, and resource response.
3. `backend/AttendanceService.excerpt.php` — selected attendance-marking workflow excerpt,
   showing batch processing and update-or-create behavior.
4. `frontend/ApiService.ts` — shared Axios wrapper used by feature services.
5. `frontend/AttendanceService.excerpt.ts` — typed API functions for attendance operations.

The excerpts retain the structure and concepts observed in the private source but are shortened
for a focused portfolio review. They should not be interpreted as the full production codebase.

## Local setup

This sample is intentionally **not a complete deployable application**. It does not include
the full Laravel or React projects, database schema, dependency lockfiles, production settings,
or real service credentials.

To build a runnable demo, create a separate demo dataset, replace environment-specific
configuration with placeholders, and complete a full source and dependency review.

## Security and privacy exclusions

This sample intentionally excludes:

- `.env` and environment-specific files
- Deployment hosts and infrastructure identifiers
- Stripe or other service keys
- Database dumps and production data
- Student, guardian, staff, or customer records
- Seeders and local test fixtures pending a full data audit
- Uploaded documents, images, and other potentially identifying assets
- Authentication tokens, private keys, and credentials

The source frontend repository contains tracked environment files. Those files are not copied here.
Any real secret that may have been committed should be revoked or rotated, even if the repository
was private. A frontend `VITE_*` value is bundled into browser code and must never be treated as
a secret.

## Ownership and attribution

Prepared as a portfolio sample from the author's private school-management system repositories.
The author should confirm that all included code is owned by them and that no employer, client,
school, student, or third-party contractual restrictions apply before relying on or extending
this sample for professional or academic submission.

## Status and limitations

- [x] Source repositories located and inspected
- [x] Initial architecture and feature inventory prepared
- [x] Curated portfolio sample assembled
- [x] Sample uploaded to GitHub
- [ ] Full repository-wide secret / personal-data audit
- [ ] Ownership and permission review
- [ ] Review of excerpts and technical accuracy

This is a curated code sample, not a security-audited or production-ready release.
