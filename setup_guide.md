# Project Setup and Execution Guide

This project has been updated to use **PHP (PDO)** and **PostgreSQL**. Follow these steps to run the project locally on your Linux system.

## 1. Install Dependencies

Open your terminal and install PHP, the PostgreSQL extension, and the PostgreSQL server:

```bash
sudo apt update
sudo apt install php php-pgsql postgresql
```

## 2. Setup Database

1.  **Start PostgreSQL service**:
    ```bash
    sudo service postgresql start
    ```

2.  **Create the database**:
    ```bash
    sudo -u postgres psql -c "CREATE DATABASE bhub_local;"
    ```

3.  **Set the user password**: (Match the one in `config.php`)
    ```bash
    sudo -u postgres psql -c "ALTER USER postgres WITH PASSWORD 'Abhinav@123';"
    ```

4.  **Run Migration**:
    Import the project schema and admin account:
    ```bash
    sudo -u postgres psql -d bhub_local -f /home/abhinav/Documents/COLLEGE/PROJECTS/MINI/BHUB/migration.sql
    ```

## 3. Run the Project

You can use the built-in PHP development server to run the project without needing XAMPP or Apache.

1.  Navigate to the project directory:
    ```bash
    cd /home/abhinav/Documents/COLLEGE/PROJECTS/MINI/BHUB
    ```

2.  Start the server:
    ```bash
    php -S localhost:8000
    ```

3.  **Access the project**:
    Open your browser and go to: [http://localhost:8000](http://localhost:8000)

## 4. Verification

- **Homepage**: The main landing page should load.
- **Login**: Use `admin@gmail.com` with password `admin` to log in to the admin panel.
- **Registration**: Try registering a new user; it should now correctly hash the password and store it in PostgreSQL.

---

### Important Notes
- **Reserved Keywords**: PostgreSQL is stricter than MySQL. I have updated the code to use double-quotes (e.g., `"user"`) for table names that are reserved keywords.
- **Admin Portal**: The core user flow is fully migrated. Some advanced admin reports may still need individual script adjustments for PostgreSQL-specific syntax.
