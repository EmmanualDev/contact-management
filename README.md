# Contact Management System

A simple web-based Contact Management System developed using PHP and MySQL. The application allows users to manage contact records through a responsive interface, providing functionality to create, view, update, delete, and filter contact information.

This project was developed as a personal learning project to strengthen my backend development skills, particularly in PHP, database integration, and frontend development.

## Preview

### 1. Login Page
![Login Page](images/login.png)

### 2. Registration Page
![Registration Page](images/registration.png)

### 3. Dashboard Overview
![Dashboard](images/dashboard-overview.png)

### 4. Contact Management
![Contacts](images/contact-management.png)

### 5. Add Contact
![Add Contact](images/add-contact-form.png)

### 6. Update Contact
![Update Contact](images/update-contact-form.png)

### 7. Delete Contact
![Update Contact](images/delete-contact-form.png)

### 8. Responsive Mobile Layout
![Mobile Dashboard](images/mobile-responsiveness.png)

## Features

- **User Authentication:** User registration, login, and logout functionality.
- **Create Records:** Add new contact records to the database.
- **Read Records:** View stored contact information.
- **Update Records:** Modify existing contact information.
- **Delete Records:** Remove contact records.
- **Search and Filtering:** Filter contact records using search functionality.
- **Input Validation:** Validate user input before processing data.
- **Database Integration:** Store and retrieve information using MySQL.
- **Responsive Interface:** Adaptable user interface for desktop and mobile devices.

## Technologies Used

| Technology | Version |
|---|---|
| PHP | 8.3.38 |
| MySQL | 8.4.3 |
| HTML5 | - |
| CSS3 | - |
| JavaScript | - |

## Requirements

- [Laragon](https://laragon.org/) local development environment.
- PHP 8.3.38 or compatible version.
- MySQL 8.4.3 or compatible version.
- A web browser.

## Installation and Setup

### 1. Clone the Repository

Open a terminal and navigate to your Laragon web directory:

```bash
cd C:\laragon\www
```

Clone the repository:

```bash
git clone https://github.com/EmmanualDev/contact-management.git
```

### 2. Start Laragon

1. Open Laragon.
2. Start the Laragon environment.
3. Ensure Apache and MySQL are running.

### 3. Create the Database

1. Open your MySQL database management tool.
2. Create a database named `contactmanager`.
3. Create the required tables and columns described in the Database Structure section.

### 4. Configure the Database Connection

Navigate to:

```text
config/database.php
```

Update the database connection settings to match your local MySQL configuration.

### 5. Run the Application

Open your browser and navigate to:

```text
http://localhost/contact-management/
```

The application should now be accessible locally.

## Database Structure

The application uses a MySQL database named `contactmanager`, containing two tables.

### Authentication Table

Stores user authentication and company information.

| Column | Description |
|---|---|
| id | Unique user identifier |
| email | User email address |
| password | User password |
| company | User's company |

### Contacts Table

Stores contact information entered through the application.

| Column | Description |
|---|---|
| id | Unique contact identifier |
| name | Contact's first name |
| surname | Contact's last name |
| email | Contact's email address |
| home_address | Contact's residential address |
| cell | Contact's cellphone number |
| department | Contact's department |
| company | Contact's company |

## Project Structure

```text
contact-management/
│
├── authentication/
│   ├── login.php
│   ├── logout.php
│   └── register.php
│
├── config/
│   ├── database.php
│   └── routes.php
│
├── contact/
│   ├── delete.php
│   ├── insert.php
│   └── update.php
│
├── contact-features/
│   ├── add.php
│   ├── update.php
│   ├── delete.php
│   └── search.php
│
├── modals/
│
├── pages/
│   ├── dashboard.php
│   ├── login.php
│   ├── register.php
│   └── panes/
│       ├── contacts.php
│       └── overview.php
│
├── scripts/
│   └── script.js
│
├── styles/
│   └── main.css
│
└── index.php
```

### Folder Descriptions

- **authentication/** - Handles user registration, login, and logout functionality.
- **config/** - Contains database connection and application routing configuration.
- **contact/** - Contains PHP files responsible for inserting, updating, and deleting contact records.
- **contact-features/** - Handles contact-related functionality, including adding, updating, deleting, and searching records.
- **modals/** - Contains modal components and forms used for contact management.
- **pages/** - Contains the main application pages, including the dashboard, login, and registration pages.
- **pages/panes/** - Contains dashboard sections, including the contacts management pane and overview pane.
- **scripts/** - Contains JavaScript functionality for application interactivity.
- **styles/** - Contains the application's CSS stylesheets.
- **index.php** - Acts as the main entry point and handles page routing.


## What I Learned

Developing this project gave me valuable hands-on experience with PHP, MySQL, and frontend development. Some of the key concepts and skills I learned include:

- **PHP Data Objects (PDO):** Learned how to establish database connections, prepare SQL statements, execute queries, retrieve records, and safely interact with a MySQL database using PDO.

- **PHP and MySQL Integration:** Developed a better understanding of how PHP communicates with MySQL, processes database queries, and dynamically retrieves and displays information within a web application.

- **PHP Directory Handling:** Learned the importance of `__DIR__` and how it provides an absolute filesystem path to the current directory, making file inclusion and project navigation more reliable.

- **PHP and HTML Integration:** Gained experience embedding PHP within HTML to dynamically generate page content, display database records, and populate elements with information retrieved from the database.

- **CRUD Operations:** Developed practical experience implementing Create, Read, Update, and Delete operations to manage database records.

- **JavaScript and DOM Manipulation:** Learned how to interact with HTML elements, handle user events, dynamically update table content, and implement search functionality using JavaScript.

- **Form Handling and Input Validation:** Improved my understanding of processing form submissions, validating user input, and handling data before inserting or updating database records.

- **User Authentication and Sessions:** Learned how to implement registration, login, logout, and session management to control access to application pages.

- **Responsive Web Design:** Gained experience using CSS media queries and responsive layouts to make the application accessible across different screen sizes.

- **Application Structure and Routing:** Learned how to organise PHP files into separate directories and use a routing system to manage navigation between application pages.


## Future Improvements

- Add additional dashboard sections and functionality.
- Expand sidebar navigation with more application features.
- Allow users to update and delete their accounts.
- Implement user-specific contact management so users can only view and manage their own contacts.
- Introduce additional features to improve the overall contact management experience.

## Author

**Emmanual R. Januarie**

- GitHub: [EmmanualDev](https://github.com/EmmanualDev)
- Repository: [Contact Management System](https://github.com/EmmanualDev/contact-management)

---

*This project was developed as a personal learning initiative to demonstrate practical skills in PHP, MySQL, database integration, CRUD operations, and frontend development.*
