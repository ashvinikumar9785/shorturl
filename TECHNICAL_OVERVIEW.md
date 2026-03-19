# Technical Overview: ShortURL Project

This document provides a high-level overview of the architecture and implementation details for this URL Shortener application.

## 1. System Architecture
The application is built using **Laravel 11** and follows a robust **Multi-Tenant** architecture based on User Roles:
- **SuperAdmin:** Global overview of all Clients (Companies), Users, and URL performance.
- **Admin:** Management of a specific Organization/Team, including invitations and team-wide analytics.
- **Member:** Personal dashboard for generating and managing short URLs.

## 2. Core Functional Components

### URL Generation & Redirection
- **Shortening Logic:** Uses a secure, collision-resistant random string generator to create unique URL slugs.
- **Redirection:** The `ShortUrlController` handles high-speed redirection to the original destination while simultaneously triggering the analytics engine.

### Analytics Engine
- **Click Tracking:** Every redirection event is recorded in the `short_url_clicks` table.
- **Aggregated Data:** Uses high-performance Eloquent `HasManyThrough` relationships to provide real-time hit counts for individual URLs, Team Members, and entire Clients.

### Security & Access Control
- **Invitation-Only Onboarding:** New users are brought into the system via a secure invitation token system, ensuring only authorized personnel can join specific organizations.
- **Role-Based Access Control (RBAC):** All administrative and generation actions are protected by granular Laravel Gates and Middleware.

## 3. Database Schema Highlights
- `companies`: Defines the organizational boundaries.
- `users`: Includes role-based attributes and organizational linkage.
- `short_urls`: Stores mapping between short codes and original destinations.
- `short_url_clicks`: Stores detailed event logs for every URL hit.
- `invitations`: Manages the secure onboarding flow.

## 4. Key Implementation Patterns
- **Service-Oriented Design:** Clear separation between controllers and data models.
- **Blade Components:** Reusable UI components for a consistent and premium user experience.
- **Analytics Aggregation:** Optimized database queries for real-time reporting on the dashboard.

---
*Developed as a high-performance, scalable solution for enterprise-grade URL management.*
