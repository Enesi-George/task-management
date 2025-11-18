<<<<<<< HEAD
# Task Management Application

A Laravel application for managing tasks within projects. Each task belongs to a project, has a name and a priority, and tasks can be rearranged on the browser page using drag and drop.


## Prerequisites

You don’t need PHP, XAMPP, or Node installed locally.
Everything runs inside Docker containers. Just make sure Docker is installed and running on your system.

## Getting Started

1. **Unzip the project**
   ```bash
   unzip the folder
   cd task-management
   ```

3. **Start the containers**
   From the project root, run:
   ```bash
   docker-compose up --build -d
   ```
   Or 

   For watch mode run
   ```bash
   docker-compose up --build
   ```

   Check logs to be sure that the containers are running smoothly

   ```bash
   docker-compose ps
   ```
   ```bash
   docker-compose logs
   ```
   ```bash
   docker-compose logs app
   ```
   ```bash
   docker-compose logs frotend
   ```
   ```bash
   docker-compose logs db
   ```

4. **Access to the application on the browser**
   Open your browser and navigate to:
   - Application: http://127.0.0.1:8080/


## Test Coverage
   Run this from the project root:
  ```bash
  php artisan test tests/Feature/TaskManagementTest.php
  ```

## Stopping and Cleaning Up docker container

- Stop containers (keep data):

  ```bash
  docker-compose down
  ```

- Stop containers and remove database volume:

  ```bash
  docker-compose down -v
  ```
this will remove the mysql data volume and reset the database.
=======
# task-management
developed a self docker containerized fullstack web development
>>>>>>> b51cb60c228ee6d77dda8edda70b486f954c85ee
