# CCM - Construction Contracts Management

A comprehensive Construction Contracts Management system built with PHP, SQLite, and Bootstrap 5.

## Features

- **User Authentication**: Secure login system with role-based access control
- **Role-Based Navigation**: Different access levels for Admin, ProjectManager, Supervisor, Employer, and SiteEngineer
- **Complete CRUD Operations**: Full Create, Read, Update, Delete functionality for all modules
- **File Upload Support**: Upload photos, documents, and attachments
- **Responsive Design**: Mobile-friendly interface using Bootstrap 5

## Modules

### ADMIN (Admin only)
- **Users**: Manage system users with roles and permissions

### Manager (Admin, ProjectManager)
- **Sites**: Manage construction sites
- **Projects**: Manage project details
- **Contracts**: Manage contract information
- **Contractors**: Manage contractor details

### Submissions (Admin, Supervisor, SiteEngineer)
- **FAMES**: Formal Approval of Material submissions
- **Interin Payments**: Payment management
- **RFI**: Request for Inspection
- **Additional Works**: Track additional work orders
- **Time Extensions**: Manage time extension requests

### Emissions (Admin, SiteEngineer)
- **Approvals**: Approval management
- **Non-Conformities**: Track non-conformity issues
- **Orders**: Order management
- **Request Informations**: Information request tracking

## Installation

### Prerequisites
- PHP 7.4 or higher (with SQLite3 extension enabled)
- Web server (Apache, Nginx, or PHP built-in server)
- No database server required (uses SQLite file-based database)

### Setup Instructions

1. **Database Setup**
   - The application uses SQLite (file-based database) - no MySQL server needed
   - Run the setup script to initialize the database:
     ```bash
     php setup.php
     ```
   - This will create the SQLite database file at `database/contractmanagement.db` with all tables and initial data

2. **File Structure**
   ```
   ccm/
   ├── includes/
   │   ├── config.php       # Database configuration (SQLite)
   │   ├── navbar.php       # Navigation bar
   │   └── footer.php       # Footer
   ├── database/            # SQLite database directory
   │   ├── schema.sql       # Database schema
   │   └── contractmanagement.db  # SQLite database file (created by setup)
   ├── uploads/              # File upload directory
   ├── css/                  # Custom CSS (if needed)
   ├── js/                   # Custom JavaScript (if needed)
   ├── setup.php             # Database initialization script
   ├── login.php             # Login page
   ├── logout.php            # Logout handler
   ├── index.php             # Dashboard
   ├── users.php             # Users CRUD
   ├── sites.php             # Sites CRUD
   ├── projects.php          # Projects CRUD
   ├── contractors.php       # Contractors CRUD
   ├── contracts.php         # Contracts CRUD
   ├── fames.php             # FAMES CRUD
   ├── interinpayments.php   # Interin Payments CRUD
   ├── additionalworks.php   # Additional Works CRUD
   ├── rfis.php              # RFI CRUD
   ├── timeextensions.php    # Time Extensions CRUD
   ├── approvals.php         # Approvals CRUD
   ├── orders.php            # Orders CRUD
   ├── nonconformities.php   # Non-Conformities CRUD
   └── requestinformations.php # Request Informations CRUD
   ```

3. **Set Permissions**
   Ensure the following directories have write permissions:
   ```bash
   chmod 755 uploads/
   chmod 755 database/
   ```

4. **Run the Setup Script**
   Initialize the database by running:
   ```bash
   php setup.php
   ```
   This will create all tables and insert initial data including the default admin user.

5. **Access the Application**
   - Open your web browser and navigate to the application URL
   - Default login: `admin` / `admin123`

### Quick Start (PHP Built-in Server)
For testing, you can use PHP's built-in server:
```bash
php -S localhost:8000
```
Then open http://localhost:8000 in your browser.

## User Roles and Permissions

- **Admin**: Full access to all modules
- **ProjectManager**: Access to Manager modules (Sites, Contracts, Contractors, Projects)
- **Supervisor**: Access to Submissions modules
- **Employer**: Read access to all modules
- **SiteEngineer**: Access to Submissions and Emissions modules

## Security Features

- Password hashing using bcrypt
- Prepared SQL statements to prevent SQL injection
- Input sanitization
- Session-based authentication
- Role-based access control

## Copyright

© 2024 CCM - Construction Contracts Management
Copyright: Anacleto Melo

## Support

For issues or questions, please contact the development team.
