# Architecture Notes

## Backend responsibilities

The Laravel source separates business workflows into services and data access into repositories.
For example, the student-enrollment service coordinates a transaction and delegates enrollment
creation to a repository. The repository encapsulates queries for active enrollments at school,
campus, class, and section levels.

## Frontend responsibilities

The React client uses feature-specific API service modules. Those modules call a shared Axios
wrapper, allowing common request configuration and response handling to remain centralized.
The attendance service exposes typed functions for retrieving students, marking attendance,
querying attendance by date, and retrieving reports.

## Multi-campus context

The API route structure separates authenticated endpoints that do not require a selected campus
from endpoints grouped behind campus-context middleware. The frontend includes a school/campus
selection flow and requests a regenerated token after a campus is selected.

## Data and privacy boundary

The original system models sensitive education records. This portfolio sample therefore
contains no real student data, guardian data, school identifiers, production hosts, or database
exports. Any future runnable demo should use synthetic records only.
