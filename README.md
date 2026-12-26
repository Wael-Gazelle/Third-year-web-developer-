# Drone Inventory — PHP CRUD Web Application

A lightweight full-stack CRUD web application for cataloging and managing military and public drones, built from scratch with **PHP**, **Twig**, **MySQL (PDO)**, and **Bootstrap 5** using a custom MVC-style micro-framework.

---

## What I Built

- **Custom PHP Micro-Framework:** Implemented a single entry point (`public/index.php`), class autoloader (`framework/autoload.php`), regex-based `Router` with named URL parameters, and a controller hierarchy (`BaseController` → `TwigBaseController` → `BaseDroneTwigController`).
- **Full CRUD Operations:** Create, view, edit, and delete drone records with image uploads saved to `public/media/`.
- **Dynamic Categories:** Add new drone types (`Military`, `Public`, etc.) that automatically appear in the navigation bar and form dropdowns.
- **Multi-Field Search & Filtering:** Filter drones by category from the navbar or search by **Type**, **Name**, and **Description** while preserving the selected search inputs.
- **Normalized MySQL Database:** Linked `drone_objects` to `drone_types` using an indexed integer foreign key (`type_id`) instead of repeating text strings.
- **Responsive UI:** Built with Bootstrap 5 cards, Font Awesome icons, and Twig template inheritance (`__layout.twig`, `__object.twig`).

---

## Screenshots

### Home Page (Drone Grid)
<img width="1687" height="744" alt="image" src="https://github.com/user-attachments/assets/4eee0a90-41c5-49c8-b70b-12942f9071fc" />

### Search & Filter
<img width="1561" height="652" alt="image" src="https://github.com/user-attachments/assets/71f5136a-3f01-4054-8de8-987963d4b877" />

### Add / Edit Drone
<img width="1528" height="658" alt="image" src="https://github.com/user-attachments/assets/882a529c-15ce-4ebb-9695-943d937b5bf0" />

### Add Drone Type
<img width="1552" height="369" alt="image" src="https://github.com/user-attachments/assets/d2a02fba-2cd4-4b1d-a293-df05012a8ad3" />


### Normalized Database (`drone_objects`)
<img width="1765" height="836" alt="image" src="https://github.com/user-attachments/assets/0e946410-1f28-42d6-a2c4-d607bc848f62" />

<img width="1373" height="664" alt="image" src="https://github.com/user-attachments/assets/fd920d2f-fa1b-4361-8609-705f6ae12dc6" />

---

## Project Structure

```text
backend/
├── controllers/
│   ├── BaseDroneTwigController.php
│   ├── Controller404.php
│   ├── DroneObjectCreateController.php
│   ├── DroneObjectDeleteController.php
│   ├── DroneObjectUpdateController.php
│   ├── DroneTypeCreateController.php
│   ├── MainController.php
│   ├── ObjectController.php
│   └── SearchController.php
├── framework/
│   ├── autoload.php
│   ├── BaseController.php
│   ├── Router.php
│   └── TwigBaseController.php
├── public/
│   ├── images/          # Static starter drone images
│   ├── media/           # User-uploaded images
│   └── index.php        # Front controller & route definitions
├── views/
│   ├── __layout.twig
│   ├── __object.twig
│   ├── 404.twig
│   ├── base_image.twig
│   ├── base_info.twig
│   ├── drone_object_create.twig
│   ├── drone_type_create.twig
│   ├── main.twig
│   └── search.twig
├── composer.json
└── composer.lock
```

---

## Tech Stack

- **Backend:** PHP 8+, Custom MVC Router, PDO (Prepared Statements)
- **Templating:** Twig 3 (`twig/twig`)
- **Database:** MySQL / MariaDB
- **Frontend:** Bootstrap 5, Font Awesome 6
- **Local Server:** Laragon (Nginx + PHP) or PHP Built-in Server

---

## How to Run Locally

### 1. Clone the repository
```bash
git clone [https://github.com/](https://github.com/)<your-username>/<your-repo-name>.git
cd <your-repo-name>/backend
```

### 2. Install dependencies
Make sure [Composer](https://getcomposer.org/) is installed, then run:
```bash
composer install
```

### 3. Set up the MySQL database
Open **phpMyAdmin** (or MySQL CLI) and create the `drones` database with the normalized tables:

```sql
CREATE DATABASE IF NOT EXISTS `drones`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `drones`;

CREATE TABLE `drone_types` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(64) NOT NULL,
    `image` VARCHAR(512) NOT NULL DEFAULT '',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `drone_objects` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `image` VARCHAR(512) NOT NULL,
    `description` TEXT NOT NULL,
    `info` TEXT NOT NULL,
    `type_id` INT NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_type_id` (`type_id`),
    CONSTRAINT `fk_drone_type`
        FOREIGN KEY (`type_id`) REFERENCES `drone_types`(`id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `drone_types` (`name`, `image`) VALUES
('military', '/images/MQ-9_Reaper.jpg'),
('public', '/images/dji_mavic_4_pro.jpg');
```

*(If you exported your full `drones.sql` dump from phpMyAdmin, you can import that file directly instead.)*

### 4. Check database credentials
In `backend/public/index.php`, update the MySQL username/password if your local setup differs from the default (`root` with empty password):
```php
\$pdo = new PDO("mysql:host=localhost;dbname=drones;charset=utf8", "root", "");
```

### 5. Start the server
**Option A — Laragon (Nginx + PHP):**
- Start Laragon (**Start All**) and point the document root to `backend/public/`.

**Option B — PHP Built-in Server:**
```bash
cd public
php -S localhost:9007
```
Then open **http://localhost:9007** in your browser.
