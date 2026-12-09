# Architecture Notes

## Backend structure

The Laravel backend is organized around a layered API architecture:

- **Routes and controllers** expose REST endpoints and coordinate HTTP requests.
- **Form requests** centralize validation and authorization rules.
- **Services** implement business workflows and coordinate transactions.
- **Repositories and interfaces** encapsulate data access and provide clear service dependencies.
- **Eloquent models** represent schools, campuses, users, students, academic records, attendance, fee structures, invoices, and related entities.
- **API resources** shape responses independently from persistence models.
- **Middleware and permissions** enforce authentication and selected-campus context.

## Functional domains

The included source covers school/campus administration, users and role/permission management, student lifecycle operations, academic years, classes and sections, attendance, holidays, leave, events, and fee management. Fee functionality includes structures, discounts, invoices, receipts, allocations, and advance balances.

## Multi-campus context

The API distinguishes authenticated endpoints that do not require a selected campus from endpoints that require campus context. Middleware sets the active campus, while authorization uses role and permission checks scoped to the user's access.

## Frontend responsibilities

The React/TypeScript client uses feature-specific API service modules and a shared Axios API wrapper. The portfolio copy currently includes selected frontend API-service examples, not the complete frontend application.

## Payment integration boundary

Stripe-specific integration code and configuration have been excluded from this public copy. Gateway accounts, card storage/autopay, Stripe webhook handling, gateway-specific services, SDK dependency, and gateway-specific schema/configuration are intentionally omitted. Ordinary fee management and manual fee records are retained where independent of the excluded integration.

## Data and privacy boundary

The original system models sensitive education and financial records. This repository contains source code only; production database exports, real student/guardian/staff records, credentials, deployment settings, uploaded assets, and seeders are excluded. Any local demonstration should use synthetic data only.
