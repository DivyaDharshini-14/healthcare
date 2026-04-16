# Comprehensive Backend Requirements for DS Health care

This document provides detailed backend module specifications, field names, database schemas, and API requirements for making the website fully dynamic.

---

## 🔐 Authentication & Authorization

### Access Control
- **All CRUD operations (Create, Read, Update, Delete) require Admin authentication**
- **Only authenticated admins can:**
  - Create, update, delete any content
  - Access admin dashboard
  - Manage settings
  - View contact messages
- **Public users can only:**
  - View published content (read-only)
  - Submit contact forms
  - Book appointments
  - Register/login for their own account

### Authentication Module

#### Endpoints
- **POST** `/api/login` - User/Admin login
- **POST** `/api/register` - User registration (public)
- **POST** `/api/logout` - User logout
- **GET** `/api/me` - Get current user details
- **POST** `/api/forgot-password` - Password reset request
- **POST** `/api/reset-password` - Password reset

#### Database Table: `users`
```sql
- id (bigint, primary key, auto_increment)
- name (string, 255, required)
- email (string, 255, unique, required)
- email_verified_at (timestamp, nullable)
- password (string, 255, required, hashed)
- role (enum: 'admin', 'user', default: 'user')
- phone (string, 20, nullable)
- api_token (string, 255, nullable, unique)
- remember_token (string, 100, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### API Request/Response Examples

**Login Request:**
```json
POST /api/login
{
  "email": "admin@dshealthcare.in",
  "password": "password123"
}
```

**Login Response:**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@dshealthcare.in",
      "role": "admin"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
  },
  "message": "Login successful"
}
```

---

## 🏠 Home/Landing Page Module

### Endpoints
- **GET** `/api/home` - Get all landing page content
- **PUT** `/api/home` - Update landing page content (Admin only)

### Database Table: `home_sections`
```sql
- id (bigint, primary key, auto_increment)
- section_name (string, 100, unique, required) // hero, about, cta_counters, etc.
- title (string, 255, nullable)
- subtitle (string, 255, nullable)
- description (text, nullable)
- button_text (string, 100, nullable)
- button_link (string, 255, nullable)
- image_1 (string, 255, nullable)
- image_2 (string, 255, nullable)
- image_3 (string, 255, nullable)
- status (enum: 'active', 'inactive', default: 'active')
- order (integer, default: 0)
- created_at (timestamp)
- updated_at (timestamp)
```

### Fields by Section

#### 1. Hero Section
- `section_name`: "hero"
- `title`: "Your most trusted health partner"
- `subtitle`: "Total Health care solution"
- `description`: "We provide best leading medical service..."
- `button_text`: "Make appointment"
- `button_link`: "/#appointment-faq"
- `image_1`: Hero background image (nullable)

#### 2. Features Section (Below Hero)
- `section_name`: "features"
- Three feature items stored as JSON or separate table:
  - Feature 1: 24 Hours Service, Online Appointment
  - Feature 2: Timing schedule, Working Hours
  - Feature 3: Emergency Cases, Phone number

**Database Table: `home_features`**
```sql
- id (bigint, primary key, auto_increment)
- icon (string, 100, required) // icofont-surgeon-alt
- label (string, 100, nullable) // "24 Hours Service"
- title (string, 255, required) // "Online Appointment"
- description (text, nullable)
- button_text (string, 100, nullable)
- button_link (string, 255, nullable)
- extra_data (json, nullable) // For working hours, phone numbers
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

#### 3. About Section
- `section_name`: "about"
- `title`: "Personal care & healthy living"
- `description`: "We provide best leading medical service..."
- `button_text`: "Services"
- `button_link`: "/services"
- `image_1`: "novena/images/about/img-1.jpg"
- `image_2`: "novena/images/about/img-2.jpg"
- `image_3`: "novena/images/about/img-3.jpg"

#### 4. CTA Counters Section
- `section_name`: "cta_counters"
- Counter items stored in separate table

**Database Table: `counters`**
```sql
- id (bigint, primary key, auto_increment)
- icon (string, 100, nullable)
- number (integer, required)
- label (string, 255, required) // "Years of Experience", "Happy Patients"
- suffix (string, 10, nullable) // "+", "%", etc.
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

#### 5. Services Section (Why Choose Us)
- Uses `services` table with `is_featured = true`

#### 6. Services Section (Main)
- Uses `services` table with `is_featured = false`

#### 7. Appointment & FAQ Section
- Uses `faqs` table (limit 3-5)
- Appointment form uses `appointments` table

#### 8. Testimonials Section
- Uses `testimonials` table

#### 9. Clients/Partners Section
- Uses `clients` table

**Database Table: `clients`**
```sql
- id (bigint, primary key, auto_increment)
- name (string, 255, required)
- logo (string, 255, nullable)
- website_url (string, 255, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

---

## 📄 About Page Module

### Endpoints
- **GET** `/api/pages/about` - Get about page content
- **PUT** `/api/pages/about` - Update about page (Admin only)

### Database Table: `about_page`
```sql
- id (bigint, primary key, auto_increment)
- page_title (string, 255, required) // "About Us"
- main_title (string, 255, required) // "Personal care for your healthy living"
- main_description (text, required)
- signature_image (string, 255, nullable)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

### About Features Section

**Database Table: `about_features`**
```sql
- id (bigint, primary key, auto_increment)
- title (string, 255, required) // "Healthcare for Kids"
- description (text, nullable)
- image (string, 255, required)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

**Fields:**
- title (string, 255)
- description (text)
- image (string, 255)

### Awards Section

**Database Table: `awards`**
```sql
- id (bigint, primary key, auto_increment)
- title (string, 255, nullable)
- image (string, 255, required)
- description (text, nullable)
- year (integer, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

**Fields:**
- title (string, 255, nullable)
- image (string, 255, required)
- description (text, nullable)
- year (integer, nullable)

### Team Section (on About Page)
- Uses `doctors` table (limit 4)

### Testimonials Section (on About Page)
- Uses `testimonials` table

---

## 🏥 Services Module

### Endpoints
- **GET** `/api/services` - List all services (with pagination, filters)
- **GET** `/api/services/{id}` - Get single service details
- **GET** `/api/services/featured` - Get featured services
- **POST** `/api/services` - Create service (Admin only)
- **PUT** `/api/services/{id}` - Update service (Admin only)
- **DELETE** `/api/services/{id}` - Delete service (Admin only)

### Database Table: `services`
```sql
- id (bigint, primary key, auto_increment)
- title (string, 255, required)
- slug (string, 255, unique, required)
- description (text, nullable) // Short description
- full_description (text, nullable) // Full description for show page
- image (string, 255, nullable) // Thumbnail image
- main_image (string, 255, nullable) // Main image for show page
- icon (string, 100, nullable) // Icon class name (icofont-*, bi-*)
- is_featured (boolean, default: false) // For "Why Choose Us" section
- category_id (bigint, foreign key -> categories.id, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- meta_title (string, 255, nullable)
- meta_description (text, nullable)
- meta_keywords (string, 255, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Service Benefits

**Database Table: `service_benefits`**
```sql
- id (bigint, primary key, auto_increment)
- service_id (bigint, foreign key -> services.id, required)
- benefit (string, 255, required)
- order (integer, default: 0)
- created_at (timestamp)
- updated_at (timestamp)
```

### Service Features

**Database Table: `service_features`**
```sql
- id (bigint, primary key, auto_increment)
- service_id (bigint, foreign key -> services.id, required)
- title (string, 255, required)
- description (text, nullable)
- icon (string, 100, nullable)
- order (integer, default: 0)
- created_at (timestamp)
- updated_at (timestamp)
```

### Service Schedule (if applicable)

**Database Table: `service_schedules`**
```sql
- id (bigint, primary key, auto_increment)
- service_id (bigint, foreign key -> services.id, required)
- day (string, 50, required) // "Monday", "Tuesday", etc.
- start_time (time, required)
- end_time (time, required)
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Services

**Service Fields:**
- title (string, 255, required)
- slug (string, 255, unique, required)
- description (text, nullable)
- full_description (text, nullable)
- image (string, 255, nullable)
- main_image (string, 255, nullable)
- icon (string, 100, nullable)
- is_featured (boolean, default: false)
- category_id (bigint, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- meta_title (string, 255, nullable)
- meta_description (text, nullable)
- meta_keywords (string, 255, nullable)

**Related Data:**
- benefits[] (array of strings) - Stored in `service_benefits` table
- features[] (array of objects) - Stored in `service_features` table
- schedule[] (array of objects) - Stored in `service_schedules` table

### Services Index Page
- Uses `services` table with pagination
- Filter by category
- Search functionality

### Service Show Page
- Single service details from `services` table
- Benefits from `service_benefits` table
- Features from `service_features` table
- Related services (same category, exclude current)
- Sidebar with other services

---

## 👨‍⚕️ Doctors Module

### Endpoints
- **GET** `/api/doctors` - List all doctors (with pagination, filters)
- **GET** `/api/doctors/{id}` - Get single doctor details
- **GET** `/api/doctors/featured` - Get featured doctors
- **POST** `/api/doctors` - Create doctor (Admin only)
- **PUT** `/api/doctors/{id}` - Update doctor (Admin only)
- **DELETE** `/api/doctors/{id}` - Delete doctor (Admin only)

### Database Table: `doctors`
```sql
- id (bigint, primary key, auto_increment)
- name (string, 255, required)
- slug (string, 255, unique, required)
- speciality (string, 255, required) // "Cardiologist", "Orthopedic Surgeon"
- experience (string, 50, nullable) // "12+ Years"
- qualification (string, 255, nullable) // "MD, Cardiology"
- description (text, nullable) // Short description
- full_description (text, nullable) // Full bio for show page
- image (string, 255, nullable)
- email (string, 255, nullable, unique)
- phone (string, 20, nullable)
- is_featured (boolean, default: false)
- department_id (bigint, foreign key -> departments.id, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

### Doctor Qualifications

**Database Table: `doctor_qualifications`**
```sql
- id (bigint, primary key, auto_increment)
- doctor_id (bigint, foreign key -> doctors.id, required)
- qualification (string, 255, required)
- institution (string, 255, nullable)
- year (integer, nullable)
- order (integer, default: 0)
- created_at (timestamp)
- updated_at (timestamp)
```

### Doctor Schedules

**Database Table: `doctor_schedules`**
```sql
- id (bigint, primary key, auto_increment)
- doctor_id (bigint, foreign key -> doctors.id, required)
- day (string, 50, required) // "Monday", "Tuesday", etc.
- start_time (time, required)
- end_time (time, required)
- is_available (boolean, default: true)
- created_at (timestamp)
- updated_at (timestamp)
```

### Doctor Social Links

**Database Table: `doctor_social_links`**
```sql
- id (bigint, primary key, auto_increment)
- doctor_id (bigint, foreign key -> doctors.id, required)
- platform (string, 50, required) // "facebook", "twitter", "linkedin", "instagram"
- url (string, 255, required)
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Doctors

**Doctor Fields:**
- name (string, 255, required)
- slug (string, 255, unique, required)
- speciality (string, 255, required)
- experience (string, 50, nullable)
- qualification (string, 255, nullable)
- description (text, nullable)
- full_description (text, nullable)
- image (string, 255, nullable)
- email (string, 255, nullable, unique)
- phone (string, 20, nullable)
- is_featured (boolean, default: false)
- department_id (bigint, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')

**Related Data:**
- qualifications[] (array of objects) - Stored in `doctor_qualifications` table
- schedule[] (array of objects) - Stored in `doctor_schedules` table
- social_links[] (array of objects) - Stored in `doctor_social_links` table

### Doctors Index Page
- Uses `doctors` table with pagination
- Filter by department/speciality
- Search by name
- Filter buttons for different specialities

### Doctor Show Page
- Single doctor details from `doctors` table
- Qualifications from `doctor_qualifications` table
- Schedule from `doctor_schedules` table
- Social links from `doctor_social_links` table
- Related doctors (same department)

---

## 📝 Blog/Articles Module

### Endpoints
- **GET** `/api/posts` - List all blog posts (with pagination, filters)
- **GET** `/api/posts/{id}` - Get single post
- **GET** `/api/posts/{slug}` - Get single post by slug
- **GET** `/api/posts/popular` - Get popular posts
- **GET** `/api/posts/latest` - Get latest posts
- **POST** `/api/posts` - Create post (Admin only)
- **PUT** `/api/posts/{id}` - Update post (Admin only)
- **DELETE** `/api/posts/{id}` - Delete post (Admin only)

### Database Table: `posts`
```sql
- id (bigint, primary key, auto_increment)
- title (string, 255, required)
- slug (string, 255, unique, required)
- content (text, required) // Full blog content
- short_description (text, nullable) // Excerpt for listing
- featured_image (string, 255, nullable)
- author_id (bigint, foreign key -> users.id, nullable)
- author_name (string, 255, nullable) // Fallback if author_id is null
- published_at (timestamp, nullable)
- status (enum: 'draft', 'published', 'archived', default: 'draft')
- category_id (bigint, foreign key -> categories.id, nullable)
- views (integer, default: 0)
- meta_title (string, 255, nullable)
- meta_description (text, nullable)
- meta_keywords (string, 255, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Post Categories

**Database Table: `categories`**
```sql
- id (bigint, primary key, auto_increment)
- name (string, 255, required)
- slug (string, 255, unique, required)
- description (text, nullable)
- type (enum: 'post', 'service', 'department', default: 'post')
- parent_id (bigint, foreign key -> categories.id, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

### Post Tags

**Database Table: `tags`**
```sql
- id (bigint, primary key, auto_increment)
- name (string, 255, required, unique)
- slug (string, 255, unique, required)
- created_at (timestamp)
- updated_at (timestamp)
```

**Database Table: `post_tags`** (Pivot)
```sql
- id (bigint, primary key, auto_increment)
- post_id (bigint, foreign key -> posts.id, required)
- tag_id (bigint, foreign key -> tags.id, required)
- created_at (timestamp)
- updated_at (timestamp)
```

### Post Comments

**Database Table: `post_comments`**
```sql
- id (bigint, primary key, auto_increment)
- post_id (bigint, foreign key -> posts.id, required)
- user_id (bigint, foreign key -> users.id, nullable)
- name (string, 255, required)
- email (string, 255, required)
- comment (text, required)
- parent_id (bigint, foreign key -> post_comments.id, nullable) // For replies
- status (enum: 'pending', 'approved', 'rejected', default: 'pending')
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Posts

**Post Fields:**
- title (string, 255, required)
- slug (string, 255, unique, required)
- content (text, required)
- short_description (text, nullable)
- featured_image (string, 255, nullable)
- author_id (bigint, nullable)
- author_name (string, 255, nullable)
- published_at (timestamp, nullable)
- status (enum: 'draft', 'published', 'archived', default: 'draft')
- category_id (bigint, nullable)
- views (integer, default: 0)
- meta_title (string, 255, nullable)
- meta_description (text, nullable)
- meta_keywords (string, 255, nullable)

**Related Data:**
- category (object) - From `categories` table
- tags[] (array) - From `tags` via `post_tags` pivot
- comments[] (array) - From `post_comments` table

### Blog Index Page (with Sidebar)
- Uses `posts` table with pagination (status = 'published')
- Filter by category
- Search functionality
- Sidebar:
  - Recent posts (latest 5)
  - Categories list
  - Popular posts
  - Tags cloud

### Blog Show Page
- Single post details from `posts` table
- Comments from `post_comments` table (status = 'approved')
- Related posts (same category, exclude current)
- Sidebar (same as index)

---

## 💬 Testimonials Module

### Endpoints
- **GET** `/api/testimonials` - List all testimonials
- **GET** `/api/testimonials/{id}` - Get single testimonial
- **POST** `/api/testimonials` - Create testimonial (Admin only)
- **PUT** `/api/testimonials/{id}` - Update testimonial (Admin only)
- **DELETE** `/api/testimonials/{id}` - Delete testimonial (Admin only)

### Database Table: `testimonials`
```sql
- id (bigint, primary key, auto_increment)
- name (string, 255, required)
- title (string, 255, nullable) // "Amazing service!", "Expert doctors!"
- text (text, required)
- rating (integer, default: 5) // 1-5 stars
- image (string, 255, nullable)
- designation (string, 255, nullable) // Job title or role
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Testimonials
- name (string, 255, required)
- title (string, 255, nullable)
- text (text, required)
- rating (integer, default: 5, min: 1, max: 5)
- image (string, 255, nullable)
- designation (string, 255, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')

---

## 📞 Contact Form Module

### Endpoints
- **POST** `/api/contact` - Submit contact form (Public)
- **GET** `/api/contact/messages` - List contact messages (Admin only)
- **GET** `/api/contact/messages/{id}` - Get single message (Admin only)
- **PUT** `/api/contact/messages/{id}` - Update message status (Admin only)
- **DELETE** `/api/contact/messages/{id}` - Delete message (Admin only)

### Database Table: `contact_messages`
```sql
- id (bigint, primary key, auto_increment)
- name (string, 255, required)
- email (string, 255, required)
- phone (string, 20, nullable)
- subject (string, 255, required)
- message (text, required)
- status (enum: 'new', 'read', 'replied', 'archived', default: 'new')
- replied_at (timestamp, nullable)
- replied_by (bigint, foreign key -> users.id, nullable)
- reply_message (text, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Contact Messages
- name (string, 255, required)
- email (string, 255, required)
- phone (string, 20, nullable)
- subject (string, 255, required)
- message (text, required)
- status (enum: 'new', 'read', 'replied', 'archived', default: 'new')

### Contact Page
- Contact information from `settings` table
- Contact form submits to `/api/contact`
- Google Maps location from `settings` table (latitude, longitude)

---

## 📦 Health Packages Module

### Endpoints
- **GET** `/api/packages` - List all health packages
- **GET** `/api/packages/{id}` - Get single package
- **POST** `/api/packages` - Create package (Admin only)
- **PUT** `/api/packages/{id}` - Update package (Admin only)
- **DELETE** `/api/packages/{id}` - Delete package (Admin only)

### Database Table: `packages`
```sql
- id (bigint, primary key, auto_increment)
- name (string, 255, required) // "Starter", "Professional", "Institution"
- slug (string, 255, unique, required)
- price (decimal, 10, 2, required)
- currency (string, 10, default: 'USD')
- duration (string, 50, nullable) // "Per month", "Per year"
- description (text, nullable)
- image (string, 255, nullable)
- discount (decimal, 5, 2, nullable) // Percentage discount
- is_popular (boolean, default: false) // For "Popular" badge
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

### Package Features

**Database Table: `package_features`**
```sql
- id (bigint, primary key, auto_increment)
- package_id (bigint, foreign key -> packages.id, required)
- feature (string, 255, required) // "Cancer Services", "Cardiovascular Services"
- order (integer, default: 0)
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Packages
- name (string, 255, required)
- slug (string, 255, unique, required)
- price (decimal, 10, 2, required)
- currency (string, 10, default: 'USD')
- duration (string, 50, nullable)
- description (text, nullable)
- image (string, 255, nullable)
- discount (decimal, 5, 2, nullable)
- is_popular (boolean, default: false)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- features[] (array of strings) - Stored in `package_features` table

---

## 📅 Appointments Module

### Endpoints
- **GET** `/api/appointments` - List user's appointments (authenticated)
- **GET** `/api/appointments/all` - List all appointments (Admin only)
- **GET** `/api/appointments/{id}` - Get single appointment
- **POST** `/api/appointments` - Create appointment (Public/Authenticated)
- **PUT** `/api/appointments/{id}` - Update appointment (Owner/Admin only)
- **DELETE** `/api/appointments/{id}` - Cancel appointment (Owner/Admin only)
- **GET** `/api/appointments/available-slots` - Get available time slots for a date

### Database Table: `appointments`
```sql
- id (bigint, primary key, auto_increment)
- user_id (bigint, foreign key -> users.id, nullable) // If logged in
- name (string, 255, required)
- email (string, 255, required)
- phone (string, 20, required)
- service_id (bigint, foreign key -> services.id, nullable)
- doctor_id (bigint, foreign key -> doctors.id, nullable)
- date (date, required)
- time (time, required)
- message (text, nullable)
- status (enum: 'pending', 'confirmed', 'completed', 'cancelled', default: 'pending')
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Appointments
- user_id (bigint, nullable) // If user is logged in
- name (string, 255, required)
- email (string, 255, required)
- phone (string, 20, required)
- service_id (bigint, nullable)
- doctor_id (bigint, nullable)
- date (date, required)
- time (time, required)
- message (text, nullable)
- status (enum: 'pending', 'confirmed', 'completed', 'cancelled', default: 'pending')

---

## 🖼️ Gallery Module

### Endpoints
- **GET** `/api/gallery` - List all gallery images
- **GET** `/api/gallery/categories` - List gallery categories
- **GET** `/api/gallery/{id}` - Get single image
- **POST** `/api/gallery` - Upload image (Admin only)
- **PUT** `/api/gallery/{id}` - Update image (Admin only)
- **DELETE** `/api/gallery/{id}` - Delete image (Admin only)

### Database Table: `gallery`
```sql
- id (bigint, primary key, auto_increment)
- title (string, 255, nullable)
- image (string, 255, required)
- description (text, nullable)
- category (string, 100, nullable) // "Facilities", "Events", "Team", etc.
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Gallery
- title (string, 255, nullable)
- image (string, 255, required)
- description (text, nullable)
- category (string, 100, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')

---

## ❓ FAQ Module

### Endpoints
- **GET** `/api/faqs` - List all FAQs
- **GET** `/api/faqs/{id}` - Get single FAQ
- **GET** `/api/faqs/categories` - List FAQ categories
- **POST** `/api/faqs` - Create FAQ (Admin only)
- **PUT** `/api/faqs/{id}` - Update FAQ (Admin only)
- **DELETE** `/api/faqs/{id}` - Delete FAQ (Admin only)

### Database Table: `faqs`
```sql
- id (bigint, primary key, auto_increment)
- question (text, required)
- answer (text, required)
- category (string, 100, nullable) // "General", "Appointments", "Services", etc.
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for FAQs
- question (text, required)
- answer (text, required)
- category (string, 100, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')

---

## ⚙️ Settings Module

### Endpoints
- **GET** `/api/settings` - Get all settings
- **GET** `/api/settings/{key}` - Get specific setting
- **PUT** `/api/settings` - Update settings (Admin only)

### Database Table: `settings`
```sql
- id (bigint, primary key, auto_increment)
- key (string, 100, unique, required)
- value (text, nullable)
- type (string, 50, default: 'text') // 'text', 'json', 'boolean', 'number'
- group (string, 50, nullable) // 'general', 'contact', 'social', 'seo', etc.
- created_at (timestamp)
- updated_at (timestamp)
```

### Settings Keys (Examples)

**General Settings:**
- `site_name` - "DS Health care"
- `site_logo` - Logo image path
- `site_favicon` - Favicon image path
- `site_description` - Site meta description

**Contact Settings:**
- `contact_phone` - "+91 90000 00000"
- `contact_email` - "care@dshealthcare.in"
- `contact_address` - "Ongole, Andhra Pradesh"
- `contact_address_full` - Full address
- `map_latitude` - "15.5036"
- `map_longitude` - "80.0444"
- `emergency_phone` - "+91 91111 11111"

**Working Hours:**
- `working_hours_monday_saturday` - "8:00 - 21:00"
- `working_hours_sunday` - "9:00 - 13:00"

**Social Media:**
- `social_facebook` - Facebook URL
- `social_twitter` - Twitter URL
- `social_linkedin` - LinkedIn URL
- `social_instagram` - Instagram URL
- `social_youtube` - YouTube URL

**SEO Settings:**
- `meta_title` - Default meta title
- `meta_description` - Default meta description
- `meta_keywords` - Default meta keywords
- `google_analytics_id` - GA tracking ID

**Footer Settings:**
- `footer_copyright` - Copyright text
- `footer_about_text` - About text for footer
- `footer_links` - JSON array of footer links

---

## 📊 Dashboard Module (Admin Only)

### Endpoints
- **GET** `/api/dashboard/stats` - Get dashboard statistics
- **GET** `/api/dashboard/recent-appointments` - Get recent appointments
- **GET** `/api/dashboard/upcoming-appointments` - Get upcoming appointments
- **GET** `/api/dashboard/recent-messages` - Get recent contact messages

### Dashboard Statistics Response
```json
{
  "success": true,
  "data": {
    "total_appointments": 150,
    "pending_appointments": 25,
    "total_doctors": 12,
    "total_services": 8,
    "total_posts": 45,
    "total_testimonials": 20,
    "recent_appointments": [...],
    "recent_messages": [...]
  }
}
```

---

## 📋 Departments Module

### Endpoints
- **GET** `/api/departments` - List all departments
- **GET** `/api/departments/{id}` - Get single department
- **POST** `/api/departments` - Create department (Admin only)
- **PUT** `/api/departments/{id}` - Update department (Admin only)
- **DELETE** `/api/departments/{id}` - Delete department (Admin only)

### Database Table: `departments`
```sql
- id (bigint, primary key, auto_increment)
- name (string, 255, required)
- slug (string, 255, unique, required)
- description (text, nullable)
- full_description (text, nullable)
- image (string, 255, nullable)
- icon (string, 100, nullable)
- head_doctor_id (bigint, foreign key -> doctors.id, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Departments
- name (string, 255, required)
- slug (string, 255, unique, required)
- description (text, nullable)
- full_description (text, nullable)
- image (string, 255, nullable)
- icon (string, 100, nullable)
- head_doctor_id (bigint, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')

### Department Page
- Uses `departments` table with grid layout
- Each department card shows: name, description, image

### Department Single Page
- Single department details from `departments` table
- Doctors in this department from `doctors` table (where department_id matches)
- Services related to this department

---

## 🔍 Facilities Module

### Endpoints
- **GET** `/api/facilities` - List all facilities
- **GET** `/api/facilities/{id}` - Get single facility
- **POST** `/api/facilities` - Create facility (Admin only)
- **PUT** `/api/facilities/{id}` - Update facility (Admin only)
- **DELETE** `/api/facilities/{id}` - Delete facility (Admin only)

### Database Table: `facilities`
```sql
- id (bigint, primary key, auto_increment)
- title (string, 255, required) // "Spacious Waiting Area"
- description (text, nullable)
- icon (string, 100, nullable) // "icofont-building-alt"
- image (string, 255, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Facilities
- title (string, 255, required)
- description (text, nullable)
- icon (string, 100, nullable)
- image (string, 255, nullable)
- order (integer, default: 0)
- status (enum: 'active', 'inactive', default: 'active')

---

## 📄 Page Management Module

### Endpoints
- **GET** `/api/pages` - List all custom pages
- **GET** `/api/pages/{slug}` - Get page by slug
- **POST** `/api/pages` - Create page (Admin only)
- **PUT** `/api/pages/{id}` - Update page (Admin only)
- **DELETE** `/api/pages/{id}` - Delete page (Admin only)

### Database Table: `pages`
```sql
- id (bigint, primary key, auto_increment)
- title (string, 255, required)
- slug (string, 255, unique, required)
- content (text, nullable) // Full page content
- excerpt (text, nullable)
- featured_image (string, 255, nullable)
- meta_title (string, 255, nullable)
- meta_description (text, nullable)
- meta_keywords (string, 255, nullable)
- status (enum: 'draft', 'published', default: 'published')
- created_at (timestamp)
- updated_at (timestamp)
```

### Complete Field List for Pages
- title (string, 255, required)
- slug (string, 255, unique, required)
- content (text, nullable)
- excerpt (text, nullable)
- featured_image (string, 255, nullable)
- meta_title (string, 255, nullable)
- meta_description (text, nullable)
- meta_keywords (string, 255, nullable)
- status (enum: 'draft', 'published', default: 'published')

---

## 📊 API Response Format

### Success Response
```json
{
  "success": true,
  "data": {
    // Response data here
  },
  "message": "Operation successful"
}
```

### Paginated Response
```json
{
  "success": true,
  "data": {
    "data": [...],
    "current_page": 1,
    "per_page": 15,
    "total": 100,
    "last_page": 7,
    "from": 1,
    "to": 15
  },
  "message": "Data retrieved successfully"
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error message",
  "errors": {
    "field_name": ["Error message for this field"]
  }
}
```

### Validation Error Response
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

---

## 🔐 Authentication & Authorization

### Token-Based Authentication
- Use Bearer token authentication for protected routes
- Token should be returned in login/register response
- Include token in Authorization header: `Authorization: Bearer {token}`
- Token expiration: 24 hours (configurable)

### Admin Role Check
- All POST, PUT, DELETE operations require admin role
- Check user role: `user.role === 'admin'`
- Return 403 Forbidden if non-admin tries to access admin endpoints

### Public Endpoints (No Authentication)
- GET `/api/services`
- GET `/api/doctors`
- GET `/api/posts`
- GET `/api/testimonials`
- GET `/api/faqs`
- GET `/api/packages`
- GET `/api/gallery`
- POST `/api/contact`
- POST `/api/appointments`

### Protected Endpoints (Require Authentication)
- GET `/api/appointments` (user's own appointments)
- PUT `/api/appointments/{id}` (own appointment or admin)
- DELETE `/api/appointments/{id}` (own appointment or admin)

### Admin-Only Endpoints (Require Admin Role)
- All POST, PUT, DELETE operations on:
  - Services
  - Doctors
  - Posts
  - Testimonials
  - Packages
  - Gallery
  - FAQs
  - Settings
  - Departments
  - Facilities
  - Pages
  - Contact messages (view/manage)
- GET `/api/dashboard/*`
- GET `/api/appointments/all`

---

## 📄 Pagination

All list endpoints should support pagination:

### Query Parameters
- `page` - Page number (default: 1)
- `per_page` - Items per page (default: 15, max: 100)

### Response Format
```json
{
  "data": [...],
  "current_page": 1,
  "per_page": 15,
  "total": 100,
  "last_page": 7,
  "from": 1,
  "to": 15
}
```

---

## 🔍 Filtering & Searching

### Common Filters
- `status` - Filter by status (active/inactive)
- `category_id` - Filter by category
- `search` - Search term (searches in title, description)
- `date_from` / `date_to` - Date range filter
- `is_featured` - Filter featured items

### Example
```
GET /api/posts?status=published&category_id=1&search=health&page=1&per_page=10
```

---

## 📝 Image Upload

### Requirements
- Support image uploads for:
  - Services (image, main_image)
  - Doctors (image)
  - Posts (featured_image)
  - Testimonials (image)
  - Packages (image)
  - Gallery (image)
  - Departments (image)
  - Facilities (image)
  - Settings (site_logo, site_favicon)

### Image Specifications
- Max file size: 5MB
- Allowed formats: jpg, jpeg, png, webp
- Recommended dimensions:
  - Thumbnails: 300x300px
  - Featured images: 1200x800px
  - Gallery images: 1920x1080px

### Response Format
```json
{
  "success": true,
  "data": {
    "url": "/storage/images/service-1.jpg",
    "path": "images/service-1.jpg"
  }
}
```

---

## 🗄️ Database Relationships

### Key Relationships
- `users` -> `posts` (author_id)
- `users` -> `appointments` (user_id)
- `categories` -> `posts` (category_id)
- `categories` -> `services` (category_id)
- `services` -> `service_benefits` (service_id)
- `services` -> `service_features` (service_id)
- `doctors` -> `doctor_qualifications` (doctor_id)
- `doctors` -> `doctor_schedules` (doctor_id)
- `doctors` -> `doctor_social_links` (doctor_id)
- `doctors` -> `appointments` (doctor_id)
- `services` -> `appointments` (service_id)
- `packages` -> `package_features` (package_id)
- `posts` -> `post_tags` (post_id)
- `posts` -> `post_comments` (post_id)
- `departments` -> `doctors` (department_id)

---

## 📋 Complete Database Schema Summary

### Core Tables
1. `users` - User accounts and admins
2. `categories` - Categories for posts, services, departments
3. `tags` - Tags for blog posts
4. `settings` - Site settings (key-value pairs)

### Content Tables
5. `posts` - Blog posts/articles
6. `post_tags` - Post-tag pivot table
7. `post_comments` - Blog post comments
8. `services` - Medical services
9. `service_benefits` - Service benefits
10. `service_features` - Service features
11. `service_schedules` - Service schedules
12. `doctors` - Doctor information
13. `doctor_qualifications` - Doctor qualifications
14. `doctor_schedules` - Doctor schedules
15. `doctor_social_links` - Doctor social media links
16. `departments` - Medical departments
17. `testimonials` - Patient testimonials
18. `packages` - Health packages
19. `package_features` - Package features
20. `gallery` - Gallery images
21. `faqs` - Frequently asked questions
22. `facilities` - Hospital facilities
23. `clients` - Partner/client logos
24. `counters` - Counter statistics
25. `home_sections` - Home page sections
26. `home_features` - Home page features
27. `about_page` - About page content
28. `about_features` - About page features
29. `awards` - Awards and achievements
30. `pages` - Custom pages
31. `appointments` - Appointment bookings
32. `contact_messages` - Contact form submissions

---

## 🚀 Implementation Priority

### Phase 1: Core Functionality
1. Authentication & Authorization
2. Settings Module
3. Services Module
4. Doctors Module
5. Appointments Module

### Phase 2: Content Management
6. Blog/Posts Module
7. Testimonials Module
8. Contact Form Module
9. FAQ Module

### Phase 3: Additional Features
10. Packages Module
11. Gallery Module
12. Departments Module
13. Facilities Module
14. Home Page Module
15. About Page Module

### Phase 4: Admin Dashboard
16. Dashboard Statistics
17. Content Management UI
18. User Management

---

## 📌 Notes

1. **All timestamps** should be in UTC and converted to user's timezone on frontend
2. **Slugs** should be auto-generated from titles (lowercase, hyphenated, unique)
3. **Image paths** should be stored relative to storage/public directory
4. **Status fields** should default to 'active' or 'published' for better UX
5. **Soft deletes** recommended for all content tables (add `deleted_at` timestamp)
6. **Audit trails** recommended for admin actions (who created/updated/deleted)
7. **Rate limiting** should be implemented for public endpoints
8. **CORS** should be configured properly for API access
9. **API versioning** recommended (e.g., `/api/v1/...`)
10. **Documentation** should be provided using Swagger/OpenAPI

---

## ✅ Testing Requirements

### Unit Tests
- Model validations
- Business logic
- Helper functions

### Integration Tests
- API endpoints
- Authentication flows
- Database operations

### E2E Tests
- User registration/login
- Appointment booking
- Contact form submission
- Admin CRUD operations

---

**Last Updated:** 2024
**Version:** 1.0.0
