# FindIt — School Lost & Found Management System

**"Lost Something? Let's Find It."**

FindIt is a full-stack Laravel web application built for schools to streamline reporting lost belongings, cataloging found items, searching campus listings, and verifying ownership claims securely through school administrators (Student Affairs).

---

## Features

### Public & Authentication
- Modern SaaS landing page with live platform statistics, 3-step workflow guide, recently approved found & lost items, and popular categories.
- Public item discovery catalog (displays only administrator-approved active listings without exposing private reporter contact details).
- Session-based authentication with password hashing (`bcrypt`) and role-based access control (`admin` and `student`).
- Student self-registration with Student ID (NIS), class/grade, unique email/NIS validation, and active-account enforcement.

### Student Portal
- **Student Dashboard**: Summary cards (total lost reports, total found reports, active reports, pending claims), quick actions, recent reports, and recent notifications.
- **Report Lost Item**: Form with item name, category, brand (optional), color, last seen location, date lost, description, additional identifying details, and optional photo upload.
- **Report Found Item**: Form with pre-fill support when matching an existing lost report, plus secure photo upload.
- **Browse Items & Item Details**: Keyword search, category filter, LOST/FOUND type filter, location filter, date filter, newest/oldest sorting, and pagination.
- **Ownership Claim System**: Confidential claim submission on active found items with explanation, verification details, and optional supporting photo.
- **Notifications**: Topbar dropdown and dedicated notification history page with unread counts, mark-as-read, and mark-all-as-read.
- **My Reports & Profile**: Manage personal reports (edit/delete with strict ownership checks) and update profile/password.

### Administrator Workspace
- **Admin Dashboard**: 7 real-time statistic cards + 4 interactive **Chart.js** visualizations (Monthly Lost vs Found trend, Lost vs Found comparison, Top Categories, Claim Approval outcomes), plus recent reports, claims, student registrations, and activity logs.
- **Report Management**: Filterable moderation queue to approve, reject, edit, mark items as returned, or archive reports with automatic student notifications.
- **Claim Verification Queue**: Inspect confidential evidence and competing claims; atomic single-approval protection prevents duplicate approved claims on an item and automatically notifies rejected claimants.
- **User Management**: Search/filter accounts, edit student/user profiles, and activate/deactivate accounts.
- **Category Management**: Create, edit, and delete unused item categories (categories referenced by reports are protected).
- **Activity Logs**: Searchable audit log tracking administrative actions and timestamps.

---

## Technology Stack

- **Backend**: PHP 8.2+, Laravel 12, Laravel Blade, Eloquent ORM, Session Authentication, Role & Account-Status Middleware
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5.3, Bootstrap Icons, Chart.js 4, Inter Typography
- **Database**: MySQL / MariaDB (`findit_db`)
- **Local Environment**: Windows, Laragon 6.0.0, phpMyAdmin

---

## Database Structure (`findit_db`)

- `users`: Stores administrators and students (`id`, `name`, `student_id`, `email`, `password`, `role`, `class_name`, `is_active`, timestamps).
- `categories`: Item categories (`id`, `name`, `description`, `icon`, timestamps).
- `reports`: Lost and found reports (`id`, `user_id`, `category_id`, `type`, `item_name`, `description`, `brand`, `color`, `location`, `report_date`, `image`, `additional_details`, `status`, `admin_note`, `approved_by`, `approved_at`, timestamps).
- `claims`: Ownership claims (`id`, `report_id`, `user_id`, `explanation`, `verification_details`, `supporting_image`, `status`, `reviewed_by`, `reviewed_at`, `admin_note`, timestamps).
- `notifications`: In-app alerts (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `related_report_id`, `related_claim_id`, timestamps).
- `activity_logs`: Admin audit trail (`id`, `user_id`, `action`, `description`, timestamps).

---

## Installation Instructions (Laragon 6.0.0)

1. **Place the project in Laragon's web root**:
   ```
   C:\laragon\www\findit
   ```
2. **Install PHP dependencies**:
   ```bash
   cd C:\laragon\www\findit
   composer install
   ```
3. **Configure `.env`**:
   Ensure `.env` exists (copy from `.env.example` if needed) and configure MySQL:
   ```env
   APP_NAME=FindIt
   APP_URL=http://findit.test

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=findit_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   If `APP_KEY` is empty, generate one:
   ```bash
   php artisan key:generate
   ```
4. **Create the MySQL database**:
   - Start **Laragon** (`Start All` for Apache/Nginx and MySQL).
   - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
   - Create a new database named **`findit_db`** (collation: `utf8mb4_unicode_ci`).
5. **Run database migrations**:
   ```bash
   php artisan migrate
   ```
6. **Seed initial admin, categories, students, reports, claims, and notifications**:
   ```bash
   php artisan db:seed
   ```
7. **Create the public storage symbolic link** (for uploaded item and claim photos):
   ```bash
   php artisan storage:link
   ```
8. **Run the application**:
   - **Via Laragon Virtual Host**: Reload Apache/Nginx in Laragon and open:
     ```
     http://findit.test
     ```
   - **Or via Artisan Development Server**:
     ```bash
     php artisan serve
     ```
     Then open `http://127.0.0.1:8000` in your browser.

---

## Deploying to Vercel + Neon (PostgreSQL)

FindIt includes [vercel.json](vercel.json), [api/index.php](api/index.php), and [.vercelignore](.vercelignore) for serverless deployment on Vercel with a Neon PostgreSQL database:

1. **Create a Neon PostgreSQL database** at [neon.tech](https://neon.tech) and copy the connection string (`postgresql://...?sslmode=require`).
2. **Run migrations and seeders against Neon** from a PHP environment with `pdo_pgsql` enabled:
   ```bash
   # Temporarily set DB_CONNECTION=pgsql, DB_URL=<neon-url>, DB_SSLMODE=require in .env
   php artisan migrate --force
   php artisan db:seed --force
   ```
3. **Push the project to GitHub** (ensure `.env` is not committed).
4. **Import the repo in Vercel** (if nested inside a parent repository, set **Root Directory** to `FindIt`), and add these **Environment Variables**:
   - `APP_NAME=FindIt`
   - `APP_KEY=<your base64 APP_KEY>`
   - `APP_URL=https://<your-app>.vercel.app`
   - `DB_CONNECTION=pgsql`
   - `DB_URL=<your-neon-connection-string>`
   - `DB_SSLMODE=require`
5. **Optional Cloud Image Storage**: Vercel's filesystem is read-only outside `/tmp`. Reports without images work out of the box; to enable persistent image uploads on Vercel, install `league/flysystem-aws-s3-v3`, configure an S3-compatible bucket (AWS S3 / Cloudflare R2), and set `FILESYSTEM_PUBLIC_DISK=s3` plus your `AWS_*` environment variables.

---

## Seeded Login Credentials

### Administrator Account
- **Email**: `admin@findit.sch.id`
- **Password**: `AdminFindIt2026!`

### Sample Student Account
- **Email**: `alya.pratama@student.sch.id`
- **Password**: `StudentFindIt2026!`

> Change default seeded passwords in production or after initial setup.

---

## Running Automated Tests

```bash
php artisan test
```
