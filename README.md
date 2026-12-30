# Employee Performance Management System (EPMS)

A comprehensive web-based Employee Performance Management System built with PHP, JavaScript, and SQL. The system supports employee performance tracking, task management, KPI monitoring, competency evaluations, evidence submission, analytics, and report generation through role-based dashboards.

## Overview

EPMS provides a centralized platform for managing employee performance workflows across employees, supervisors, and system administrators.

## Key Features

- Role-based dashboards for employees, supervisors, and administrators
- Employee task creation, updates, and review workflows
- KPI tracking and monthly progress monitoring
- Competency evaluation and performance assessments
- Evidence submission and review
- Performance analytics and reporting
- Report export and PDF generation
- Employee profiles and profile photo management
- Calendar and notification features
- Email and support messaging
- System administration and maintenance mode

## Technology Stack

| Technology | Purpose |
| --- | --- |
| PHP | Backend application logic |
| JavaScript | Interactive frontend functionality |
| HTML & CSS | User interface |
| SQL | Database management |
| PHPMailer | Email delivery |
| Docker | Containerized deployment |

## User Roles

### Employee
- Manage profile information
- Create and update tasks
- Submit supporting evidence
- View progress and reviewed tasks

### Supervisor
- Monitor employee performance
- Review tasks and submitted evidence
- Evaluate competencies
- Access performance reports

### System Administrator
- Manage users and system settings
- Monitor system activity
- Access reports and analytics
- Control maintenance mode

## Project Structure

```text
.
├── database/           # Database-related resources
├── reso/               # Project resources
├── storage/            # Stored application files
├── admin-*.php         # Administrator interfaces
├── employee-*.php      # Employee interfaces
├── supervisor-*.php    # Supervisor interfaces
├── *_api.php           # API endpoints
├── config.php          # Application configuration
├── connection.php      # Database connection
├── index.php           # Application entry point
├── Dockerfile          # Container configuration
├── Caddyfile           # Web server configuration
├── SECURITY.md         # Security policy
└── README.md           # Project documentation
```

## Getting Started

### Prerequisites

- PHP
- SQL database server
- Web server
- Docker (optional)

### Installation

1. Clone the repository.

   ```bash
   git clone https://github.com/Dexel-Software-Solutions/AG.git
   cd AG
   ```

2. Configure the database connection using the project configuration files.
3. Initialize the database using the provided database resources.
4. Configure the web server and any required email settings.
5. Open the application through your configured local server.

## Configuration

Review the application configuration and database connection settings before running the system. Configure email delivery settings if email notifications are required.

## Security

Refer to [SECURITY.md](SECURITY.md) for the project's security policy.

## Release

**v0.1.0 — Initial Release**

## Contributing

Contributions, issue reports, and feature suggestions are welcome. Please use the repository's issue tracker to discuss proposed changes.

## Project Contributors

<div align="center">
<table>
<tr>
<td align="center" width="20%">
<b>Demiyan Dissanayake</b>
<br />
<a href="https://github.com/dexel-software-solutions">@DemiyanDissanayake</a>
</td>
<td align="center" width="20%">
<b>Sanija Weerasuriya</b>
<br />
<a href="https://github.com/sanijaweerasuriya">@SanijaWeerasuriya</a>
</td>
<td align="center" width="20%">
<b>Savindu Geethma</b>
<br />
<a href="https://github.com/savindugeethma">@SavinduGeethma</a>
</td>
<td align="center" width="20%">
<b>Dinusha Mendis</b>
<br />
<a href="https://github.com/dinu95">@DinushaMendis</a>
</td>
<td align="center" width="20%">
<b>Heshani Rashmika</b>
<br />
<a href="https://github.com/Hesh0521">@HeshaniRashmika</a>
</td>
<td align="center" width="20%">
<b>Thavinsa Dinendri</b>
<br />
<a href="https://github.com/Thavi2007">@ThavinsaDinendri</a>
</td>
<td align="center" width="20%">
<b>Yonal Pathirana</b>
<br />
<a href="https://github.com/Yonal-Pathirana">@YonalPathirana</a>
</td>
<td align="center" width="20%">
<b>Nadika Dineth</b>
<br />
<a href="https://github.com/NadikaDD">@NadikaDineth</a>
</td>
   
</tr>
</table>
</div>




<p align="center">
❤️ Thanks to all contributors for their valuable contributions!
</p>
