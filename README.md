# School Management ERP

A multi-school, multi-campus Enterprise Resource Planning (ERP) application designed to support the day-to-day academic and administrative operations of educational institutions.

## Project overview

The system provides a centralized platform for managing school campuses, users, students, academic activities, attendance, and fee administration. Its backend exposes RESTful APIs, while the web client consumes those APIs through feature-oriented services.

The application is structured to support multiple campuses, with access and operations scoped according to the authenticated user's roles, permissions, and campus context.

## Technology stack

- **Backend:** PHP, Laravel, Laravel Sanctum, Spatie Laravel Permission, Eloquent ORM.
- **Frontend:** React, TypeScript, Vite, Redux Toolkit, Axios, React Router.
- **API:** REST, JSON.
- **Data layer:** Relational database with Laravel migrations.

## Main functional modules

- **School and campus administration:** schools, campuses, classes, sections, and academic years.
- **User and access management:** authentication, user profiles, roles, permissions, and campus assignments.
- **Student management:** student profiles, guardians, enrollment, academic records, documents, promotion, and transfer.
- **Academic operations:** academic-year and class/section administration, calendars, and events.
- **Attendance:** attendance records, holidays, leave applications, and related attendance workflows.
- **Fee management:** fee types and structures, discounts, invoices, concessions, receipts, allocations, and advance balances.

## Architecture

The backend follows a layered Laravel API structure:

- **Controllers and form requests** handle HTTP requests and input validation.
- **Services** coordinate business workflows and application rules.
- **Repositories and interfaces** organize data access.
- **Eloquent models** represent the system's core entities.
- **API resources** shape responses returned to clients.
- **Middleware and authorization** enforce authentication, permissions, and campus context.

The frontend is organized around React and TypeScript, with API service modules communicating with the backend through a shared HTTP client.

## Project structure

- `backend/` — Laravel backend source, including application modules, routes, configuration, and database migrations.
- `frontend/` — selected React/TypeScript API-service examples.

