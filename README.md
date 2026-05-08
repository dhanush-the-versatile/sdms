# SDMS (Skill Development Management System)

A PHP-based Student Development Management System for managing student and faculty activity requests, approvals, and tracking across multiple roles.

## Overview

This repository contains a campus activity management system with role-based dashboards for:

- Students
- Faculty
- HODs
- Deans
- Admins

The application supports request submission, approval workflows, notification emails, and approval letter generation.

## Key Features

- Role-based login and dashboards
- Activity and request tracking
- Approval and rejection workflows for HOD and Dean
- Student and faculty letter generation using TCPDF
- Email notifications using PHPMailer
- User management and department configuration

## Repository Structure

- `auth/` - login and logout processing
- `dashboards/` - role-specific dashboard pages
- `includes/` - shared headers, footers, session and role checks
- `templates/` - approval letter generator
- `email/` - PHPMailer email helper and configuration
- `assets/` - CSS, images and JavaScript assets
- `uploads/` - uploaded certificates, proofs, and generated files
- `config.php` - site configuration and constants
- `lendi_sdms.sql` - database schema and initial data import

## Installation

1. Clone the repository to your web server root.
2. Create a MySQL database and import `sdms.sql`.
3. Configure `config.php`:
   - `BASE_URL` should point to your application path (for example `http://localhost/sdms`).
   - `API_BASE_URL` should be set to the API endpoint used by the app.
4. Verify writable permissions for `uploads/` and subdirectories.
5. Configure email settings in `email/send_mail.php` if email notifications are required.

## Setup Notes

- The system uses local PHP files for email sending and PDF generation.
- `templates/generate_approval_letter.php` uses TCPDF and generates a PDF approval letter.
- `email/send_mail.php` uses PHPMailer and requires valid SMTP credentials.
- If you customize the institution name, replace `College_name` placeholders consistently.

## Usage

- Open `index.php` in the browser to access the login page.
- Log in with configured user accounts from the database.
- Navigate to role-specific dashboards based on assigned user role.
- Create and approve activity requests according to the workflow.

## Customization

- Update site title and branding in `config.php`.
- Modify header content in `includes/header.php`.
- Change role-based menu items and UI in `dashboards/*`.
- Replace placeholder `College_name` text with the real institution name.

## Dependencies

- PHP 7.4+ or PHP 8.x
- MySQL / MariaDB
- TCPDF library included under `libs/tcpdf/`
- PHPMailer included under `email/src/`

## Notes

This README is generated for GitHub publishing and describes the main structure and install steps for the current project version. Make sure to update configuration values and SMTP settings before deploying to production.
