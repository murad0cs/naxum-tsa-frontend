# How to Check Saved Data in Docker

This guide shows you how to view form submissions (Contact Form and Register to Learn More) when running the project with Docker.

## Method 1: Using phpMyAdmin (Easiest - Visual Interface)

1. **Start your Docker containers** (if not already running):
   ```bash
   docker-compose up -d
   ```

2. **Open phpMyAdmin in your browser**:
   - URL: http://localhost:8081

3. **Login to phpMyAdmin**:
   - **Server**: `db` (or leave as default)
   - **Username**: `naxum_user`
   - **Password**: `naxum_password`

4. **Navigate to the database**:
   - Click on `naxum_db` in the left sidebar
   - Click on `contact_submissions` table

5. **View all submissions**:
   - Click the "Browse" tab to see all records
   - Or use the "SQL" tab to run custom queries

### Useful SQL Queries in phpMyAdmin:

**View all submissions (newest first):**
```sql
SELECT * FROM contact_submissions ORDER BY created_at DESC;
```

**View only "Register to Learn More" submissions:**
```sql
SELECT * FROM contact_submissions 
WHERE message = 'Registration from video section' 
ORDER BY created_at DESC;
```

**View only "Connect with Ben" contact submissions:**
```sql
SELECT * FROM contact_submissions 
WHERE message IS NULL OR message != 'Registration from video section'
ORDER BY created_at DESC;
```

**Count total submissions:**
```sql
SELECT COUNT(*) as total FROM contact_submissions;
```

**View submissions from a specific email:**
```sql
SELECT * FROM contact_submissions 
WHERE email = 'example@email.com' 
ORDER BY created_at DESC;
```

**View recent submissions (last 24 hours):**
```sql
SELECT * FROM contact_submissions 
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
ORDER BY created_at DESC;
```

## Method 2: Using Docker Command Line

### View All Submissions

```bash
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT * FROM contact_submissions ORDER BY created_at DESC;"
```

### View Only Registration Submissions

```bash
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT * FROM contact_submissions WHERE message = 'Registration from video section' ORDER BY created_at DESC;"
```

### View Only Contact Form Submissions

```bash
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT * FROM contact_submissions WHERE message IS NULL OR message != 'Registration from video section' ORDER BY created_at DESC;"
```

### View Last 5 Submissions

```bash
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 5;"
```

### Count Total Submissions

```bash
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT COUNT(*) as total FROM contact_submissions;"
```

### View Submissions by Email

```bash
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT * FROM contact_submissions WHERE email = 'example@email.com';"
```

## Method 3: Interactive MySQL Shell

1. **Open MySQL shell inside Docker container**:
   ```bash
   docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db
   ```

2. **Run SQL queries interactively**:
   ```sql
   -- View all submissions
   SELECT * FROM contact_submissions ORDER BY created_at DESC;
   
   -- View registration submissions only
   SELECT * FROM contact_submissions 
   WHERE message = 'Registration from video section' 
   ORDER BY created_at DESC;
   
   -- Exit MySQL shell
   exit;
   ```

## Method 4: Export Data to CSV

### Using phpMyAdmin:
1. Go to the `contact_submissions` table
2. Click "Export" tab
3. Choose format: CSV
4. Click "Go"

### Using Docker Command Line:
```bash
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT * FROM contact_submissions ORDER BY created_at DESC;" > submissions.csv
```

## Understanding the Data

Each submission contains:
- `id` - Unique submission ID (auto-increment)
- `first_name` - First name
- `last_name` - Last name
- `email` - Email address
- `phone` - Phone number (optional)
- `message` - Message content or "Registration from video section" for registrations
- `created_at` - Timestamp when submitted
- `updated_at` - Last update timestamp

## Troubleshooting

**If phpMyAdmin is not accessible:**
- Check if containers are running: `docker-compose ps`
- Check if port 8081 is available: `netstat -an | grep 8081`
- Restart containers: `docker-compose restart`

**If MySQL connection fails:**
- Verify database credentials in `docker-compose.yml`
- Check database container logs: `docker-compose logs db`
- Ensure database is initialized: `docker-compose exec db mysql -u naxum_user -pnaxum_password -e "USE naxum_db; SHOW TABLES;"`

