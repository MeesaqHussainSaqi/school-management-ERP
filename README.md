# School Management ERP — Engineering Portfolio

A source-derived portfolio project based on an independently developed multi-school / multi-campus ERP application. The public repository contains a broad copy of the Laravel backend modules, with payment-gateway integrations and sensitive operational material intentionally excluded.

## Project overview

The application is designed to support multiple schools and campuses through a Laravel API and a React/TypeScript client.

### Technology

- **Backend:** PHP 8.2+, Laravel 11, Laravel Sanctum, Spatie Laravel Permission, relational database.
- **Frontend:** React, TypeScript, Vite, Redux Toolkit, Axios, React Router.
- **Architecture:** REST APIs, controller/service/repository separation, Eloquent models, request validation, API resources, role- and permission-based access, campus-scoped context.

## Backend modules included

The `backend/` directory contains source for the core backend modules, including:

- School, campus, class, section, and academic-year management.
- User authentication, profiles, roles, permissions, and campus mappings.
- Student profiles, guardians, enrollment, academic records, documents, promotion, and transfer.
- Attendance, holidays, leave applications, biometric device/log models, and events.
- Fee types, fee structures, discounts, invoices, concessions, payment records, advance balances, and invoice generation.
- Shared services, repositories and interfaces, models, controllers, requests, resources, middleware, traits, configuration, routes, and database migrations.

The frontend directory currently contains selected API-service examples rather than the complete React application.

## Architecture at a glance

```text
React + TypeScript client
  ├── Feature modules and views
  ├── Typed API services
  ├── Shared Axios API client
  └── Authentication and session state
             │ REST / JSON
             ▼
Laravel API
  ├── Routes, controllers, and request validation
  ├── Service layer (business workflows)
  ├── Repository interfaces / implementations
  ├── API resources and Eloquent models
  ├── Relational schema and migrations
  ├── Sanctum authentication
  └── Role-, permission-, and campus-scoped access
```

## Payment integration exclusion

As requested, **the Stripe integration and its configuration are not included**. The portfolio copy excludes Stripe-specific controllers, services, webhook handling, card/autopay components, gateway-specific repositories/models/migrations, Stripe SDK dependency, and Stripe environment/configuration entries. The ordinary fee-management and fee-recording functionality remains where it is independent of the gateway integration.

## Local setup and limitations

This repository is a portfolio source copy, not a verified turnkey deployment. It does not include:
- Real `.env` files, environment-specific values, or real credentials. The root `.env.example` contains only a local placeholder API URL.
- Composer lockfile or installed dependencies.
- Production database dumps or real records.
- Seeders and production fixtures.
- Uploaded documents, images, or customer/student assets.
- The complete React frontend.

To run it locally, configure a fresh environment, install dependencies, create a development database, review the migrations, and use synthetic data only. The Composer dependency manifest was copied without the Stripe SDK; regenerate a lockfile with Composer after reviewing the dependencies.

## Security and privacy

The copy excludes environment files, credentials, private keys, production data, deployment-specific identifiers, uploaded assets, and seeders. A credential-pattern scan was used during preparation, but this is **not a comprehensive security audit**. Review every file before using this public repository in a professional or academic application. If any real credentials were previously committed to either source repository, revoke or rotate them.

## Ownership

The author has confirmed that they are the sole author and are authorized to publish the included backend code. The original private source repositories were not modified.

## Status

- [x] Core Laravel application source copied into `backend/`.
- [x] Core database migrations and configuration copied.
- [x] Stripe integration and Stripe configuration excluded.
- [x] Environment placeholders reviewed and Stripe placeholder removed.
- [ ] Full manual security and privacy audit.
- [ ] Local dependency installation and application test run.
- [ ] Complete frontend source review and publication, if desired.

This project demonstrates practical experience with enterprise application architecture, multi-campus data modelling, access control, student lifecycle workflows, attendance, and fee management.
