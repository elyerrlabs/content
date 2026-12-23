# Content Module

The **Content** module provides website customization and content management capabilities for Elyerr OAuth2 Passport Server.

It centralizes shared website layouts, authentication page customization, legal policies, and media management while remaining integrated with Laravel and Blade.

The module allows administrators to customize the platform's public-facing content and appearance without modifying the application's core source code.

## Features

### Layout Management

Manage shared visual elements used throughout the platform.

- **Header:** Customize the website header.
- **Footer:** Customize the website footer.
- **Favicon:** Manage the website favicon.
- **Privacy Modal:** Configure the modal used to display privacy settings.
- **Fonts:** Manage custom fonts used across the platform.

### Static Pages

Customize the Blade views used by the authentication system and configure their SEO metadata.

Supported pages:

- Login
- Register
- Forgot Password

SEO capabilities include:

- Custom meta titles.
- Meta descriptions.
- Open Graph metadata.
- Twitter Cards.
- Canonical URLs.

### Policies Management

Manage the legal documents and policies presented to users.

Supported policies:

- Terms and Conditions.
- Privacy Policy.
- Cookie Policy.

Administrators can maintain and update policy content independently of the application's core source code.

### Media Management

A centralized media library for uploading and managing files used throughout the platform.

Features include:

- Image uploads and management.
- Centralized media storage.
- Media reuse across supported module features.
- Image assets for website layouts and SEO metadata.

## Architecture

The Content module follows the platform's modular architecture and is designed to operate independently from the Elyerr application core.

Its responsibilities are limited to website customization and content resources. It does not replace Laravel's rendering engine or introduce a separate template language.

Blade remains the rendering engine for the module's static pages and layouts.

The module maintains its own:

- Routes.
- Resources and views.
- Components.
- Service providers.
- Configuration.
- Database resources.
- Versioning and release cycle.

## Extensibility

The module is designed to allow future functionality without coupling website customization to the application core.

Additional capabilities can be introduced through independent module updates, preserving compatibility with the existing platform whenever the module's compatibility requirements are met.

## License

This module is distributed under the MIT License unless otherwise specified by its license file.