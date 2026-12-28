# Service Desk

A simple Ticket Management System developed using Laravel. This project focuses on learning Laravel fundamentals, MVC architecture, Blade templates, routing, controllers, and reusable components.

## Technologies Used

- PHP
- Laravel
- Blade Template Engine
- HTML
- CSS
- Git and GitHub

## Features

### Ticket Management
- Display all support tickets.
- View individual ticket details.
- Display ticket priority and status.
- Show a message when no tickets are available.

### Ticket Filtering
- Filter tickets by status using query strings.
- Support Open, Pending, and Closed statuses.

### User Interface
- Reusable application layout.
- Reusable Blade components.
- Coloured badges for ticket priority and status.
- Custom 404 error page.

## Project Structure

- **app/Http/Controllers:** Handles application requests and ticket logic.
- **resources/views/layouts:** Contains the common application layout.
- **resources/views/tickets:** Contains ticket-related pages.
- **resources/views/components:** Contains reusable Blade components.
- **resources/views/errors:** Contains custom error pages.
- **public/css:** Contains application styles.
- **routes/web.php:** Defines application web routes.

## Reusable Blade Components

The application uses reusable components to keep views clean and avoid repeating HTML.

| Component | Purpose |
|---|---|
| Application Layout | Common page structure, header and styling |
| Ticket Row | Displays individual ticket information |
| Badge | Displays ticket priority and status |
| Button | Reusable action buttons |
| Alert | Displays success and error messages |
| Form Input | Reusable form fields |
| Page Heading | Consistent page headings |

## Application Architecture

The project follows the MVC (Model-View-Controller) architecture.

- **Model:** Represents and manages application data.
- **View:** Displays the user interface using Blade.
- **Controller:** Handles requests and connects application logic with views.

Currently, ticket data is managed using PHP arrays and Laravel Collections. Database integration will be introduced in a later stage.

## Getting Started

1. Clone the GitHub repository.
2. Navigate to the project directory.
3. Install dependencies using Composer.
4. Configure the environment file.
5. Generate the Laravel application key.
6. Start the Laravel development server.
7. Open the application in your browser.


## Repository

**GitHub:** https://github.com/pragna21-dev/service-desk
