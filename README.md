# Travel To-Do List

**A Web-Based Travel Planning and Task Management Application**

Developed by: **Tamara Hasanova**

Live Application: https://tamara.alwaysdata.net/todo_project/

GitHub Repository: https://github.com/tamarahasanova/Travel_ToDo_List

---

## 1. Project Overview

Travel To-Do List is a web application designed to help users organize, manage, and monitor their travel plans in one place.

Unlike a basic checklist, the application combines task management, categorization, priority management, progress tracking, and data analytics to provide a more structured travel planning experience.

## 2. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Application structure |
| CSS3 | Styling and responsive interface |
| JavaScript | Interactive frontend functionality |
| PHP | Server-side processing |
| MySQL | Relational database management |
| PDO | Database connectivity and secure queries |
| Chart.js | Data visualization and analytics |

## 3. Main Features

- **Task Management:** Create, view, edit, update, and delete travel tasks.
- **Multiple Categories:** Associate tasks with multiple categories, such as Booking, Transportation, Sightseeing, Shopping, and Dining.
- **Priority Management:** Assign priorities to tasks.
- **Status Tracking:** Monitor tasks through Pending, In Progress, Completed, and Cancelled statuses.
- **Travel Companions:** Organize tasks according to travel companions.
- **Advanced Filtering:** Filter and sort tasks by category, status, priority, and due date.
- **Dashboard:** View task statistics and overall progress.
- **Analytics:** Explore task distribution, completion rates, and other planning insights through charts.
- **CSV Export:** Export task information and reports for external analysis.

## 4. Database Design

The application uses a relational MySQL database consisting of six main tables:

- `task` – stores task information and dates.
- `category` – stores available task categories.
- `task_category` – manages the many-to-many relationship between tasks and categories.
- `priority` – stores task priority levels.
- `status` – stores task statuses.
- `companion` – stores travel companion types.

Primary keys, foreign keys, and relational constraints help maintain database integrity.

## 5. Architecture

The application follows a client-server architecture.

- The frontend is developed using HTML, CSS, and JavaScript.
- PHP handles server-side operations and processes application requests.
- MySQL stores and retrieves application data.
- PDO provides communication between PHP and the database.

The backend operations are separated into dedicated PHP files to keep the code organized and maintainable.

## 6. Security Measures

- PDO prepared statements are used for database queries to help prevent SQL injection.
- Database connections use exception-based error handling.
- Database credentials are configured separately for local development and remote deployment.
- Sensitive credentials are not included in the public repository.

## 7. Installation and Configuration

1. Install a local PHP environment such as WAMP.
2. Clone or download this repository.
3. Create a MySQL database named `to_do_list`.
4. Import the provided SQL database script using phpMyAdmin.
5. Configure the database connection in `db.php` using your local database credentials.
6. Place the project inside the local web server directory.
7. Open the application through:

   `http://localhost/todo_project/`

For remote deployment, configure the database connection using your hosting provider's credentials.

## 8. Deployment

The application is deployed on **Alwaysdata** and connected to a remote MySQL database.

Live URL: https://tamara.alwaysdata.net/todo_project/

## 9. Project Objective

The main objective was to develop more than a simple travel checklist by combining structured task organization, flexible database relationships, progress monitoring, and data analytics in a single web application.

---

**Developed by Tamara Hasanova | Computer Science Project**
