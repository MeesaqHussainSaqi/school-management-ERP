# Project Notes

This file contains repository scope, setup guidance, exclusions, and review notes. The project overview for academic and professional review is in [README.md](README.md).

## Repository scope

- The `backend/` directory contains the Laravel backend source copied from the original application, including the eligible application modules, routes, configuration, and migrations.
- The `frontend/` directory currently contains selected API-service examples, not the complete React application.
- This is a portfolio source repository; it is not a verified, ready-to-deploy release.

## Deliberate exclusions

The following items are not part of this public portfolio copy:

- The **entire Stripe integration**, including Stripe-specific controllers, services, webhook handling, card/autopay functionality, gateway-specific repositories and models, related migrations, SDK dependency, and Stripe configuration.
- Environment files such as `.env`, environment-specific values, and credentials.
- Composer lockfile and installed dependencies.
- Production database exports, real student/guardian/staff records, and other real operational data.
- Seeders, production fixtures, uploaded documents, images, and other operational assets.
- Environment-specific deployment settings and infrastructure identifiers.

Ordinary fee-management functionality and manual fee records are retained where they are independent of the excluded gateway integration.

## Local development guidance

The repository does not include a complete deployment environment. To explore or run the backend locally:

1. Install a compatible PHP version and the required PHP extensions for the Laravel version used by the project.
2. Install Composer.
3. Review `backend/composer.json` and install the declared dependencies from the `backend/` directory.
4. Create a local environment configuration from the example template where applicable. Use local-only credentials.
5. Configure a fresh development database.
6. Review the migrations before running them.
7. Use synthetic demonstration data only.

The dependency manifest has been prepared without the Stripe SDK. Generate a fresh Composer lockfile after reviewing the dependency manifest. No claim is made that the public copy has been fully installed, configured, or tested as a running application.

## Security and privacy review

This public copy was prepared to exclude environment files, credentials, private keys, production records, deployment-specific identifiers, uploaded assets, and seeders. Automated pattern checks were used during preparation, but they do **not** constitute a comprehensive security audit.

Before using the repository in a public application or deployment:

- Review the complete commit history as well as the current files.
- Check for accidentally committed credentials, internal URLs, personal data, and organization-specific identifiers.
- Rotate or revoke any real credentials if they were ever committed to either source repository.
- Keep all local secrets outside version control.

## Ownership and source

The author has confirmed being the sole author of the source code and authorized to publish the included material. The original private source repositories were not modified as part of preparing this portfolio copy.

## Current review status

- Backend source has been copied into `backend/`, with the Stripe integration and sensitive operational material excluded.
- Selected frontend API-service examples are included.
- A full manual security/privacy audit has not been completed.
- A clean local dependency installation and end-to-end application test have not been completed.
- The complete frontend application has not been copied into this repository.

