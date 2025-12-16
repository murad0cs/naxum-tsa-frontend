# NaXum Technical Assessment - Collagen Product Landing Page

A modern Vue.js landing page for a collagen skincare product featuring responsive design, contact forms, and product showcases. The application uses Docker for containerization and includes both frontend and backend services.

## Tech Stack

**Frontend:**
- Vue.js 3.4+ with Composition API
- Vite 5.2 for build tooling and development server
- Tailwind CSS 3.4 for utility-first styling
- PostCSS with Autoprefixer for CSS processing

**Backend:**
- PHP 8.2 with PDO for secure database operations
- Apache web server with mod_rewrite enabled

**Database:**
- MySQL 8.0 for data persistence

**Development Environment:**
- Docker and Docker Compose for containerization and orchestration

## Features

- Fully responsive design that works across mobile, tablet, and desktop devices
- Contact form modal with comprehensive client-side and server-side validation
- Form submissions are persisted to MySQL database
- Smooth Vue transitions for modal and UI animations
- Sticky header navigation with active section highlighting
- Product showcase sections with image galleries
- Influencer profile cards with responsive grid layout
- Registration popup for newsletter signups
- Cross-browser compatibility tested on Chrome, Firefox, and Edge

## Prerequisites

**For Docker setup:**
- Docker Desktop installed and running
- Git (optional, for version control)

**For non-Docker setup:**
- Node.js 18+ and npm
- PHP 8.2+ with Apache web server
- MySQL 8.0+
- Composer (optional, for PHP dependencies)

## Setup Instructions

### Option 1: Using Docker (Recommended)

This is the easiest way to get started as it handles all dependencies automatically.

1. Extract or clone the project to your local machine

2. Navigate to the project root directory:
   ```bash
   cd naxum-tsa-frontend
   ```

3. Start all services using Docker Compose:
   ```bash
   docker-compose up --build
   ```
   
   This will build and start all containers (frontend, backend, database, and phpMyAdmin). The first time may take a few minutes to download images and install dependencies.

4. Wait for all services to be ready. You'll see messages indicating when each service is running.

5. Access the application:
   - Frontend application: http://localhost:5173
   - Backend API endpoint: http://localhost:8080
   - phpMyAdmin interface: http://localhost:8081

6. To stop all services:
   ```bash
   docker-compose down
   ```

   To stop and remove volumes (clears database data):
   ```bash
   docker-compose down -v
   ```

### Option 2: Without Docker (Manual Setup)

If you prefer to run the services manually without Docker:

#### Frontend Setup

1. Navigate to the frontend directory:
   ```bash
   cd frontend
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Start the development server:
   ```bash
   npm run dev
   ```

4. The frontend will be available at http://localhost:5173

#### Backend Setup

1. Ensure PHP 8.2+ and Apache are installed and running

2. Configure your Apache virtual host to point to the `backend` directory

3. Enable mod_rewrite in Apache

4. Set up environment variables or update `backend/contact.php` with your database credentials:
   - DB_HOST: localhost (or your MySQL host)
   - DB_NAME: naxum_db
   - DB_USER: your_mysql_username
   - DB_PASSWORD: your_mysql_password

5. The backend API will be available at your configured Apache URL (e.g., http://localhost/backend)

#### Database Setup

1. Create a MySQL database:
   ```sql
   CREATE DATABASE naxum_db;
   ```

2. Run the initialization script:
   ```bash
   mysql -u your_username -p naxum_db < database/init.sql
   ```

   Or manually execute the SQL commands from `database/init.sql` in your MySQL client.

3. Update the database credentials in `backend/contact.php` to match your MySQL setup.

#### Update Frontend API URL

If your backend is running on a different URL, update the API endpoint in the frontend components. Search for `http://localhost:8080` and replace with your backend URL.

## Project Structure

```
naxum-tsa-frontend/
├── docker-compose.yml          # Docker orchestration configuration
├── README.md                    # This file
├── frontend/                    # Vue.js frontend application
│   ├── Dockerfile              # Frontend container configuration
│   ├── package.json            # Node.js dependencies
│   ├── vite.config.js          # Vite build configuration
│   ├── tailwind.config.js      # Tailwind CSS configuration
│   ├── postcss.config.js       # PostCSS configuration
│   ├── index.html              # Application entry HTML
│   └── src/
│       ├── main.js             # Vue application entry point
│       ├── App.vue             # Root component
│       ├── style.css           # Global styles
│       ├── assets/
│       │   └── images/         # Image assets
│       └── components/
│           ├── HeaderNav.vue           # Navigation header
│           ├── HeroSection.vue         # Hero banner section
│           ├── CongratulationsSection.vue
│           ├── ProductsSection.vue     # Product showcase
│           ├── InfluencerSection.vue   # Influencer profiles
│           ├── LearnMoreSection.vue    # Call-to-action section
│           ├── VideoSection.vue        # Video/registration section
│           ├── FooterSection.vue       # Site footer
│           └── ContactModal.vue        # Contact form modal
├── backend/                     # PHP backend API
│   ├── Dockerfile              # Backend container configuration
│   ├── index.php               # Backend entry point
│   ├── contact.php             # Contact form API endpoint
│   └── api/
│       └── index.php           # Additional API routes
└── database/
    └── init.sql                # Database initialization script
```

## Database Schema

Contact form submissions are stored in the `contact_submissions` table with the following structure:

```sql
CREATE TABLE contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## API Endpoint

**POST /contact.php**

Handles contact form submissions and saves data to the database.

**Request Body (JSON):**
```json
{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john@example.com",
  "phone": "+1234567890",
  "message": "Hello, I am interested in your products."
}
```

**Success Response (201):**
```json
{
  "success": true,
  "message": "Contact form submitted successfully",
  "data": {
    "id": 1,
    "first_name": "John",
    "last_name": "Doe",
    "email": "john@example.com"
  }
}
```

**Validation Error Response (422):**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": "Please enter a valid email address"
  }
}
```

## Form Validation

**Frontend Validation (Vue.js):**
- First Name: Required field, maximum 100 characters
- Last Name: Required field, maximum 100 characters
- Email: Required field, must be valid email format
- Phone: Optional field, accepts 7-20 digits with optional formatting characters
- Message: Optional text field

**Backend Validation (PHP):**
- Server-side validation mirrors all frontend rules
- Prepared statements with PDO prevent SQL injection attacks
- htmlspecialchars used to prevent XSS attacks
- Email format validation using filter_var

## Testing the Application

1. Open http://localhost:5173 in your web browser

2. Test the contact form:
   - Click any "Connect with Ben" button to open the contact modal
   - Fill out the form with test data
   - Submit and verify the success message appears
   - Check that form validation works for invalid inputs

3. Test responsive design:
   - Resize browser window to test mobile, tablet, and desktop layouts
   - Verify navigation menu works on mobile devices
   - Check that all images and text scale appropriately

## Viewing Saved Data

After submitting contact forms, you can view the saved data using several methods:

### Method 1: Using phpMyAdmin (Docker Setup)

1. Open phpMyAdmin in your browser: http://localhost:8081

2. Login with these credentials:
   - Server: `db`
   - Username: `naxum_user`
   - Password: `naxum_password`

3. Click on the `naxum_db` database in the left sidebar

4. Click on the `contact_submissions` table

5. Click the "Browse" tab to see all submitted entries

6. You can also use the SQL tab to run custom queries:
   ```sql
   -- View all submissions
   SELECT * FROM contact_submissions ORDER BY created_at DESC;
   
   -- View only "Register to Learn More" submissions
   SELECT * FROM contact_submissions 
   WHERE message = 'Registration from video section' 
   ORDER BY created_at DESC;
   
   -- View only "Connect with Ben" contact form submissions
   SELECT * FROM contact_submissions 
   WHERE message IS NULL OR message != 'Registration from video section'
   ORDER BY created_at DESC;
   ```

### Method 2: Using MySQL Command Line

1. Connect to the MySQL database:
   ```bash
   # For Docker setup
   docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db
   
   # For non-Docker setup
   mysql -u your_username -p naxum_db
   ```

2. Run SQL queries to view data:
   ```sql
   -- View all submissions
   SELECT * FROM contact_submissions ORDER BY created_at DESC;
   
   -- View only "Register to Learn More" submissions
   SELECT * FROM contact_submissions 
   WHERE message = 'Registration from video section' 
   ORDER BY created_at DESC;
   
   -- View only "Connect with Ben" contact form submissions
   SELECT * FROM contact_submissions 
   WHERE message IS NULL OR message != 'Registration from video section'
   ORDER BY created_at DESC;
   
   -- View recent submissions (last 10)
   SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 10;
   
   -- Count total submissions
   SELECT COUNT(*) as total_submissions FROM contact_submissions;
   
   -- Count registrations only
   SELECT COUNT(*) as total_registrations FROM contact_submissions 
   WHERE message = 'Registration from video section';
   
   -- View submissions by email
   SELECT * FROM contact_submissions WHERE email = 'example@email.com';
   ```

3. Exit MySQL:
   ```sql
   exit;
   ```

### Method 3: Using MySQL Workbench or Other GUI Tools

1. Connect to your MySQL server:
   - **Docker setup**: Host: `localhost`, Port: `3306`
   - **Non-Docker setup**: Use your MySQL server details

2. Login credentials:
   - Username: `naxum_user` (Docker) or your MySQL username
   - Password: `naxum_password` (Docker) or your MySQL password
   - Database: `naxum_db`

3. Navigate to the `contact_submissions` table and browse the data

### Method 4: Direct Database Access via Docker

If using Docker, you can also access the database directly with one-line commands:

```bash
# View all submissions
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT * FROM contact_submissions ORDER BY created_at DESC;"

# View only "Register to Learn More" submissions
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT * FROM contact_submissions WHERE message = 'Registration from video section' ORDER BY created_at DESC;"

# View only "Connect with Ben" contact form submissions
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT * FROM contact_submissions WHERE message IS NULL OR message != 'Registration from video section' ORDER BY created_at DESC;"

# View recent submissions (last 5)
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 5;"

# Count total submissions
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT COUNT(*) as total FROM contact_submissions;"

# Count registrations only
docker-compose exec db mysql -u naxum_user -pnaxum_password naxum_db -e "SELECT COUNT(*) as registrations FROM contact_submissions WHERE message = 'Registration from video section';"
```

### Data Structure

Each submission in the `contact_submissions` table contains:
- `id`: Unique identifier (auto-increment)
- `first_name`: Submitter's first name
- `last_name`: Submitter's last name
- `email`: Submitter's email address
- `phone`: Phone number (optional)
- `message`: Additional message or "Registration from video section" for registrations
- `created_at`: Timestamp when the form was submitted
- `updated_at`: Timestamp when the record was last updated

### Understanding Form Types

- **"Register to Learn More" submissions**: Have `message = 'Registration from video section'`
- **"Connect with Ben" submissions**: Have `message IS NULL` or a custom message (not "Registration from video section")

### Duplicate Prevention

The system automatically prevents duplicate submissions:
- **"Register to Learn More"**: Prevents duplicate email registrations permanently
- **"Connect with Ben"**: Prevents duplicate submissions within 1 hour (allows legitimate follow-ups)

## Browser Compatibility

This application has been tested and verified to work on:
- Google Chrome (latest version)
- Mozilla Firefox (latest version)
- Microsoft Edge (latest version)

## Code Quality

This project uses ESLint and Prettier to maintain code quality and consistency.

**Available scripts:**
```bash
# Check for linting errors and auto-fix
npm run lint

# Format all code files
npm run format

# Check formatting without making changes
npm run format:check
```

**Configuration files:**
- `.eslintrc.cjs` - ESLint rules and configuration
- `.prettierrc` - Prettier formatting rules
- `.editorconfig` - Editor settings for consistent formatting

## Development Guidelines

### Code Style

This project uses ESLint and Prettier to maintain consistent code quality. Always run these tools before committing:

```bash
# Check for linting errors and auto-fix
npm run lint

# Format all code files
npm run format

# Check formatting without making changes
npm run format:check
```

### Naming Conventions

- **Vue Components**: Use PascalCase (e.g., `HeaderNav.vue`, `HeroSection.vue`)
- **Image Files**: Use kebab-case (e.g., `facebook-icon.png`, `bella-collagen.png`)
- **Variables/Functions**: Use camelCase in JavaScript
- **CSS Classes**: Use kebab-case or Tailwind utility classes

### Image Naming Notes

Currently, some image files use inconsistent naming patterns. For future consistency, use kebab-case:

- Current: `linkendIn-icon.png` (has typo), `BELLA COLLAGEN.png`, `person_image.png`
- Recommended: `linkedin-icon.png`, `bella-collagen.png`, `person-image.png`

The code references these files correctly, so everything works, but standardizing names would improve maintainability.

### Development Workflow

1. Make your code changes
2. Run `npm run lint` to check for issues
3. Run `npm run format` to format code
4. Test changes in the browser
5. Commit with descriptive messages

### Commit Messages

Write clear, descriptive commit messages:

```
Good: "Add responsive styles for mobile navigation menu"
Bad: "fix stuff"
```

### Code Comments

- Write comments that explain why, not what
- Keep comments concise and relevant
- Update comments when code changes
- Remove commented-out code before committing

### Development Notes

- The video section includes a registration popup that can be triggered by clicking "WOULD YOU LIKE TO LEARN MORE?"
- Product images are stored in the frontend/src/assets/images directory
- Social media icons are configured in the HeaderNav component
- All form submissions are logged to the database for tracking purposes
- CORS is handled via Apache .htaccess configuration in the backend

### Known Issues

- Image file `linkendIn-icon.png` has a typo in the filename. The code references it correctly, so it works, but the file should be renamed for consistency.

### Future Improvements

- Consider adding unit tests with Vitest
- Add GitHub Actions for CI/CD
- Implement component documentation with Storybook
- Add performance monitoring

## Troubleshooting

**Port already in use:**
If you get a port conflict error, you can modify the port mappings in docker-compose.yml or stop the service using that port.

**Database connection issues:**
Make sure all Docker containers are running. Check container status with:
```bash
docker-compose ps
```

**Frontend not updating:**
If changes aren't reflecting, try restarting the frontend container:
```bash
docker-compose restart frontend
```

## Author

Developed as part of the NaXum Technical Skills Assessment (TSA 1 - Front-end).
