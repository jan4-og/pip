# PIP: A Task Management System

## Project Description
**PIP** is an egg-hatching-themed task management dashboard designed to help users "hatch" their productivity. Built with a unique aesthetic, the system visualizes tasks as chicken eggs that users can hatch or "fossilize" based on user progress and deadlines. It features a custom internal scrolling table, sticky headers for better navigation, and a dynamic stats counter.

## Chosen System
**Task Management & Productivity System** (Themed as an Egg Incubation Dashboard)

## Database Structure
The project utilizes a MySQL database with the following structure:

### Table: `users`
| Field | Type | Null | Key | Default | Extra |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | int(11) | NO | PRI | NULL | auto_increment |
| `username` | varchar(50) | NO | UNI | NULL | |
| `email` | varchar(100) | NO | UNI | NULL | |
| `password` | varchar(255) | NO | | NULL | |

### Table: `eggs`
| Field | Type | Null | Key | Default | Extra |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | int(11) | NO | PRI | NULL | auto_increment |
| `user_id` | int(11) | YES | MUL | NULL | |
| `task_name` | varchar(255) | NO | | NULL | |
| `deadline` | date | YES | | NULL | |
| `category` | varchar(50) | YES | | Personal | |
| `status` | enum('egg','cracking','hatched') | YES | | egg | |

---

## Features Implemented
- **User Authentication:** Secure Registration and Login system with session-based access control.
- **Dynamic UI:** Day/Night mode toggles with theme-consistent assets.
- **Smart Sorting:**
    - **Fossilized Priority:** Overdue tasks are automatically pinned to the top of the list.
    - **Stage Grouping:** Tasks are grouped by status (Incubating -> Cracking -> Hatched).
- **Advanced Dashboard:**
    - **Internal Scrolling:** A fixed-height table container with hidden scrollbars for a clean look.
    - **Sticky Headers:** Column titles remain visible while scrolling through many tasks.
    - **Stats Counter:** Real-time summary of active "Incubating" eggs vs. "Ancient Fossils."
- **Full CRUD Support:** Create, Read, Update, and Delete tasks seamlessly.

---

## CRUD Operations
- **Create:** "Lay a New Egg" section allows users to add tasks with specific categories and dates.
- **Read:** The "Brood Area" table dynamically displays all user tasks from the database.
- **Update:** Users can edit task details via the "Manage" dropdown menu or update the "Stage" (status) of an egg.
- **Delete:** Tasks can be permanently removed via the "Manage" dropdown menu.

---

## Screenshots

### 1. Register Page
**DURING DAY TIME**
![Register Page D](assets/registration_day.png)

**DURING NIGHT TIME**
![Register Page N](assets/registration_night.png)

### 2. Login Page
**DURING DAY TIME**
![Login Page D](assets/login_day.png)

**DURING NIGHT TIME**
![Login Page N](assets/login_night.png)

### 3. Dashboard
**DURING DAY TIME**
![Dashboard View D](assets/dashboard_d.png)

**DURING NIGHT TIME**
![Dashboard View N](assets/dashboard_n.png)

**WITH STATS**
![Dashboard View S](assets/dashboard_s.png)

**VIEW TASKS**
![Dashboard View E](assets/dashboard_eggs.png)

### 4. Edit Egg Page
![Edit Egg Page](assets/edit_n.png)