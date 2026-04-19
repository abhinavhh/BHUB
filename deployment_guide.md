# AWS Deployment Guide (Production)

To deploy this PHP project with PostgreSQL to AWS in a production-ready manner, I recommend using **Amazon EC2** for the web server and **Amazon RDS** for the managed database.

## 1. Setup Amazon RDS (The Database)

Using a managed database (RDS) is better than installing PostgreSQL on the server because AWS handles backups, patching, and scaling.

1.  **Launch RDS Instance**:
    - Engine: PostgreSQL
    - Tier: Free Tier (t3.micro or t4g.micro)
    - DB Identifier: `bhub-db`
    - Master Username: `postgres`
    - Master Password: `YourSecurePassword` (Update `config.php` accordingly)
2.  **Security Group**: Ensure the RDS security group allows **Inbound Traffic** on port `5432` from your EC2 instance's Private IP.

## 2. Setup Amazon EC2 (The Web Server)

1.  **Launch Instance**:
    - AMI: Ubuntu 22.04 LTS
    - Instance Type: t2.micro or t3.micro
    - Key Pair: Create and download `.pem` file.
2.  **Security Groups**:
    - Allow SSH (Port 22) - restricted to your IP.
    - Allow HTTP (Port 80) - anywhere.
    - Allow HTTPS (Port 443) - anywhere.

## 3. Server Configuration

Connect to your EC2 via SSH:
```bash
ssh -i your-key.pem ubuntu@your-ec2-ip
```

### Install Stack:
```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php php-pgsql -y
```

### Deploy Code:
1.  **Clear default files**:
    ```bash
    sudo rm /var/www/html/index.html
    ```
2.  **Upload your project**: (Use Git or SCP)
    ```bash
    # From your local machine:
    scp -i your-key.pem -r /path/to/BHUB/* ubuntu@your-ec2-ip:/var/www/html/
    ```
3.  **Set Permissions**:
    ```bash
    sudo chown -R www-data:www-data /var/www/html/
    sudo chmod -R 755 /var/www/html/
    ```

## 4. Configure Application

Update `/var/www/html/config.php` on the server:
- `DB_HOST`: Set this to your **RDS Endpoint** (e.g., `bhub-db.xxxx.us-east-1.rds.amazonaws.com`).
- `DB_USER`: `postgres`
- `DB_PASS`: Your RDS password.
- `DB_NAME`: `bhub_local` (or whatever you named it in RDS).

## 5. Domain & SSL (Required for Production)

For production, you should never use plain HTTP.

1.  **Install Certbot**:
    ```bash
    sudo apt install certbot python3-certbot-apache -y
    ```
2.  **Get Certificate**: (Requires a domain name pointed to your EC2 IP)
    ```bash
    sudo certbot --apache
    ```

## 6. Run Database Migrations on RDS

From your local machine or EC2 instance (wherever `psql` is installed):
```bash
psql -h your-rds-endpoint -U postgres -d your_db_name -f /path/to/migration.sql
```

---

### Important Checklist
- [ ] **Security**: Ensure `.htaccess` is working (AllowOverride All in Apache config).
- [ ] **Backups**: Enable Automated Backups on RDS.
- [ ] **Monitoring**: Set up CloudWatch alarms for EC2 CPU and RDS storage.
- [ ] **Environment**: Set `DEBUG_MODE` to `false` in `config.php`.
