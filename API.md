# Healthcare Backend API Documentation

Complete API endpoints documentation for DS Healthcare Backend System.

**Base URL:** `http://localhost:8000/api` (or your domain)

**API Version:** v1

---

## 📋 Table of Contents

1. [Authentication](#authentication)
2. [Home Page](#home-page)
3. [Services](#services)
4. [Doctors](#doctors)
5. [Blog/Posts](#blogposts)
6. [Testimonials](#testimonials)
7. [Packages](#packages)
8. [Gallery](#gallery)
9. [FAQs](#faqs)
10. [Departments](#departments)
11. [Facilities](#facilities)
12. [Pages](#pages)
13. [Settings](#settings)
14. [Contact](#contact)
15. [Appointments](#appointments)
16. [Dashboard (Admin)](#dashboard-admin)
17. [Response Format](#response-format)

---

## 🔐 Authentication

### Register User
**POST** `/api/register`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "user"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "user"
    },
    "token": "1|xxxxxxxxxxxx"
  },
  "message": "Registration successful"
}
```

---

### Login
**POST** `/api/login`

**Request Body:**
```json
{
  "email": "admin@dshealthcare.in",
  "password": "password123"
}
```

**Response:**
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
    "token": "2|xxxxxxxxxxxx"
  },
  "message": "Login successful"
}
```

---

### Get Current User
**GET** `/api/me`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user"
  }
}
```

---

### Logout
**POST** `/api/logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

### Forgot Password
**POST** `/api/forgot-password`

**Request Body:**
```json
{
  "email": "user@example.com"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Password reset link sent to your email"
}
```

---

### Reset Password
**POST** `/api/reset-password`

**Request Body:**
```json
{
  "email": "user@example.com",
  "token": "reset_token_here",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Password reset successfully"
}
```

---

## 🏠 Home Page

### Get Home Page Data
**GET** `/api/home`

**Response:**
```json
{
  "success": true,
  "data": {
    "sections": [...],
    "features": [...],
    "counters": [...],
    "featured_services": [...],
    "services": [...],
    "faqs": [...],
    "testimonials": [...],
    "clients": [...]
  },
  "message": "Home page data retrieved successfully"
}
```

### Update Home Page (Admin)
**PUT** `/api/home`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Request Body:**
```json
{
  "sections": [...],
  "features": [...]
}
```

---

## 🏥 Services

### List Services
**GET** `/api/services`

**Query Parameters:**
- `page` (optional): Page number (default: 1)
- `per_page` (optional): Items per page (default: 15)
- `status` (optional): Filter by status (active/inactive)
- `category_id` (optional): Filter by category
- `is_featured` (optional): Filter featured services (true/false)
- `search` (optional): Search term

**Response:**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Cardiology",
        "slug": "cardiology",
        "description": "Heart care services",
        "image": "/storage/images/cardiology.jpg",
        "is_featured": true,
        "category": {...},
        "benefits": [...],
        "features": [...]
      }
    ],
    "current_page": 1,
    "per_page": 15,
    "total": 50,
    "last_page": 4
  },
  "message": "Services retrieved successfully"
}
```

---

### Get Featured Services
**GET** `/api/services/featured`

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Cardiology",
      "slug": "cardiology",
      "is_featured": true
    }
  ],
  "message": "Featured services retrieved successfully"
}
```

---

### Get Single Service
**GET** `/api/services/{id}`

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Cardiology",
    "slug": "cardiology",
    "description": "Short description",
    "full_description": "Full detailed description",
    "image": "/storage/images/cardiology.jpg",
    "main_image": "/storage/images/cardiology-main.jpg",
    "icon": "icofont-heart",
    "is_featured": true,
    "category": {...},
    "benefits": [
      {"id": 1, "benefit": "24/7 Emergency Care"}
    ],
    "features": [
      {
        "id": 1,
        "title": "Advanced Equipment",
        "description": "State-of-the-art medical equipment",
        "icon": "icofont-medical-sign"
      }
    ],
    "schedules": [...]
  },
  "message": "Service retrieved successfully"
}
```

---

### Create Service (Admin)
**POST** `/api/services`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Request Body:**
```json
{
  "title": "Cardiology",
  "slug": "cardiology",
  "description": "Heart care services",
  "full_description": "Comprehensive heart care...",
  "image": "/storage/images/cardiology.jpg",
  "main_image": "/storage/images/cardiology-main.jpg",
  "icon": "icofont-heart",
  "is_featured": true,
  "category_id": 1,
  "order": 0,
  "status": "active",
  "meta_title": "Cardiology Services",
  "meta_description": "Best cardiology services",
  "meta_keywords": "cardiology, heart, care",
  "benefits": [
    "24/7 Emergency Care",
    "Expert Cardiologists",
    "Advanced Equipment"
  ],
  "features": [
    {
      "title": "Advanced Equipment",
      "description": "State-of-the-art medical equipment",
      "icon": "icofont-medical-sign"
    }
  ]
}
```

---

### Update Service (Admin)
**PUT** `/api/services/{id}`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Request Body:** Same as Create Service

---

### Delete Service (Admin)
**DELETE** `/api/services/{id}`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Response:**
```json
{
  "success": true,
  "message": "Service deleted successfully"
}
```

---

## 👨‍⚕️ Doctors

### List Doctors
**GET** `/api/doctors`

**Query Parameters:**
- `page` (optional): Page number
- `per_page` (optional): Items per page
- `status` (optional): Filter by status
- `department_id` (optional): Filter by department
- `is_featured` (optional): Filter featured doctors
- `search` (optional): Search by name or speciality

**Response:**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "name": "Dr. John Smith",
        "slug": "dr-john-smith",
        "speciality": "Cardiologist",
        "experience": "12+ Years",
        "qualification": "MD, Cardiology",
        "image": "/storage/images/doctor-1.jpg",
        "department": {...},
        "qualifications": [...],
        "schedules": [...],
        "social_links": [...]
      }
    ]
  },
  "message": "Doctors retrieved successfully"
}
```

---

### Get Featured Doctors
**GET** `/api/doctors/featured`

---

### Get Single Doctor
**GET** `/api/doctors/{id}`

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Dr. John Smith",
    "slug": "dr-john-smith",
    "speciality": "Cardiologist",
    "experience": "12+ Years",
    "qualification": "MD, Cardiology",
    "description": "Short bio",
    "full_description": "Full detailed bio",
    "image": "/storage/images/doctor-1.jpg",
    "email": "john.smith@hospital.com",
    "phone": "+91 90000 00000",
    "is_featured": true,
    "department": {
      "id": 1,
      "name": "Cardiology"
    },
    "qualifications": [
      {
        "id": 1,
        "qualification": "MD",
        "institution": "Harvard Medical School",
        "year": 2010
      }
    ],
    "schedules": [
      {
        "id": 1,
        "day": "Monday",
        "start_time": "09:00",
        "end_time": "17:00",
        "is_available": true
      }
    ],
    "social_links": [
      {
        "id": 1,
        "platform": "facebook",
        "url": "https://facebook.com/drjohnsmith"
      }
    ]
  },
  "message": "Doctor retrieved successfully"
}
```

---

### Create Doctor (Admin)
**POST** `/api/doctors`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Request Body:**
```json
{
  "name": "Dr. John Smith",
  "slug": "dr-john-smith",
  "speciality": "Cardiologist",
  "experience": "12+ Years",
  "qualification": "MD, Cardiology",
  "description": "Short bio",
  "full_description": "Full detailed bio",
  "image": "/storage/images/doctor-1.jpg",
  "email": "john.smith@hospital.com",
  "phone": "+91 90000 00000",
  "is_featured": true,
  "department_id": 1,
  "order": 0,
  "status": "active",
  "qualifications": [
    {
      "qualification": "MD",
      "institution": "Harvard Medical School",
      "year": 2010
    }
  ],
  "schedule": [
    {
      "day": "Monday",
      "start_time": "09:00",
      "end_time": "17:00",
      "is_available": true
    }
  ],
  "social_links": [
    {
      "platform": "facebook",
      "url": "https://facebook.com/drjohnsmith"
    }
  ]
}
```

---

### Update Doctor (Admin)
**PUT** `/api/doctors/{id}`

---

### Delete Doctor (Admin)
**DELETE** `/api/doctors/{id}`

---

## 📝 Blog/Posts

### List Posts
**GET** `/api/posts`

**Query Parameters:**
- `page`, `per_page`
- `category_id`: Filter by category
- `search`: Search term

**Response:**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Health Tips for Winter",
        "slug": "health-tips-winter",
        "short_description": "Stay healthy during winter...",
        "featured_image": "/storage/images/post-1.jpg",
        "author": {...},
        "category": {...},
        "tags": [...],
        "published_at": "2024-01-15T10:00:00.000000Z",
        "views": 150
      }
    ]
  },
  "message": "Posts retrieved successfully"
}
```

---

### Get Popular Posts
**GET** `/api/posts/popular`

---

### Get Latest Posts
**GET** `/api/posts/latest`

---

### Get Single Post
**GET** `/api/posts/{id}`

**GET** `/api/posts/slug/{slug}`

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Health Tips for Winter",
    "slug": "health-tips-winter",
    "content": "Full blog content...",
    "short_description": "Stay healthy...",
    "featured_image": "/storage/images/post-1.jpg",
    "author": {
      "id": 1,
      "name": "Admin User"
    },
    "category": {
      "id": 1,
      "name": "Health Tips"
    },
    "tags": [
      {"id": 1, "name": "health", "slug": "health"}
    ],
    "approvedComments": [...],
    "published_at": "2024-01-15T10:00:00.000000Z",
    "views": 151
  },
  "message": "Post retrieved successfully"
}
```

---

### Create Post (Admin)
**POST** `/api/posts`

**Request Body:**
```json
{
  "title": "Health Tips for Winter",
  "slug": "health-tips-winter",
  "content": "Full blog content...",
  "short_description": "Stay healthy during winter...",
  "featured_image": "/storage/images/post-1.jpg",
  "author_id": 1,
  "published_at": "2024-01-15 10:00:00",
  "status": "published",
  "category_id": 1,
  "meta_title": "Health Tips",
  "meta_description": "Best health tips",
  "meta_keywords": "health, tips, winter",
  "tags": [1, 2, 3]
}
```

---

### Update Post (Admin)
**PUT** `/api/posts/{id}`

---

### Delete Post (Admin)
**DELETE** `/api/posts/{id}`

---

## 💬 Testimonials

### List Testimonials
**GET** `/api/testimonials`

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "title": "Amazing service!",
      "text": "The doctors were very professional...",
      "rating": 5,
      "image": "/storage/images/testimonial-1.jpg",
      "designation": "Patient"
    }
  ]
}
```

---

### Get Single Testimonial
**GET** `/api/testimonials/{id}`

---

### Create Testimonial (Admin)
**POST** `/api/testimonials`

**Request Body:**
```json
{
  "name": "John Doe",
  "title": "Amazing service!",
  "text": "The doctors were very professional...",
  "rating": 5,
  "image": "/storage/images/testimonial-1.jpg",
  "designation": "Patient",
  "order": 0,
  "status": "active"
}
```

---

### Update Testimonial (Admin)
**PUT** `/api/testimonials/{id}`

---

### Delete Testimonial (Admin)
**DELETE** `/api/testimonials/{id}`

---

## 📦 Packages

### List Packages
**GET** `/api/packages`

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Starter",
      "slug": "starter",
      "price": "99.00",
      "currency": "USD",
      "duration": "Per month",
      "description": "Basic health package",
      "image": "/storage/images/package-1.jpg",
      "discount": 10.00,
      "is_popular": false,
      "features": [
        {"id": 1, "feature": "Cancer Services"},
        {"id": 2, "feature": "Cardiovascular Services"}
      ]
    }
  ]
}
```

---

### Get Single Package
**GET** `/api/packages/{id}`

---

### Create Package (Admin)
**POST** `/api/packages`

**Request Body:**
```json
{
  "name": "Starter",
  "slug": "starter",
  "price": 99.00,
  "currency": "USD",
  "duration": "Per month",
  "description": "Basic health package",
  "image": "/storage/images/package-1.jpg",
  "discount": 10.00,
  "is_popular": false,
  "order": 0,
  "status": "active",
  "features": [
    "Cancer Services",
    "Cardiovascular Services"
  ]
}
```

---

### Update Package (Admin)
**PUT** `/api/packages/{id}`

---

### Delete Package (Admin)
**DELETE** `/api/packages/{id}`

---

## 🖼️ Gallery

### List Gallery Images
**GET** `/api/gallery`

---

### Get Gallery Categories
**GET** `/api/gallery/categories`

---

### Get Single Image
**GET** `/api/gallery/{id}`

---

### Upload Image (Admin)
**POST** `/api/gallery`

**Request Body:**
```json
{
  "title": "Hospital Facility",
  "image": "/storage/images/gallery-1.jpg",
  "description": "Modern hospital facility",
  "category": "Facilities",
  "order": 0,
  "status": "active"
}
```

---

### Update Image (Admin)
**PUT** `/api/gallery/{id}`

---

### Delete Image (Admin)
**DELETE** `/api/gallery/{id}`

---

## ❓ FAQs

### List FAQs
**GET** `/api/faqs`

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "question": "What are your working hours?",
      "answer": "We are open Monday to Saturday from 8 AM to 9 PM...",
      "category": "General",
      "order": 0
    }
  ]
}
```

---

### Get FAQ Categories
**GET** `/api/faqs/categories`

---

### Get Single FAQ
**GET** `/api/faqs/{id}`

---

### Create FAQ (Admin)
**POST** `/api/faqs`

**Request Body:**
```json
{
  "question": "What are your working hours?",
  "answer": "We are open Monday to Saturday...",
  "category": "General",
  "order": 0,
  "status": "active"
}
```

---

### Update FAQ (Admin)
**PUT** `/api/faqs/{id}`

---

### Delete FAQ (Admin)
**DELETE** `/api/faqs/{id}`

---

## 📋 Departments

### List Departments
**GET** `/api/departments`

---

### Get Single Department
**GET** `/api/departments/{id}`

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Cardiology",
    "slug": "cardiology",
    "description": "Heart care department",
    "full_description": "Comprehensive heart care...",
    "image": "/storage/images/cardiology-dept.jpg",
    "icon": "icofont-heart",
    "head_doctor": {...},
    "doctors": [...]
  }
}
```

---

### Create Department (Admin)
**POST** `/api/departments`

---

### Update Department (Admin)
**PUT** `/api/departments/{id}`

---

### Delete Department (Admin)
**DELETE** `/api/departments/{id}`

---

## 🔍 Facilities

### List Facilities
**GET** `/api/facilities`

---

### Get Single Facility
**GET** `/api/facilities/{id}`

---

### Create Facility (Admin)
**POST** `/api/facilities`

---

### Update Facility (Admin)
**PUT** `/api/facilities/{id}`

---

### Delete Facility (Admin)
**DELETE** `/api/facilities/{id}`

---

## 📄 Pages

### Get Page by Slug
**GET** `/api/pages/{slug}`

---

### Get About Page
**GET** `/api/pages/about`

---

### List Pages (Admin)
**GET** `/api/pages`

---

### Create Page (Admin)
**POST** `/api/pages`

**Request Body:**
```json
{
  "title": "Privacy Policy",
  "slug": "privacy-policy",
  "content": "Full page content...",
  "excerpt": "Short excerpt",
  "featured_image": "/storage/images/privacy.jpg",
  "meta_title": "Privacy Policy",
  "meta_description": "Our privacy policy",
  "meta_keywords": "privacy, policy",
  "status": "published"
}
```

---

### Update Page (Admin)
**PUT** `/api/pages/{id}`

---

### Update About Page (Admin)
**PUT** `/api/pages/about`

---

### Delete Page (Admin)
**DELETE** `/api/pages/{id}`

---

## ⚙️ Settings

### Get All Settings
**GET** `/api/settings`

**Response:**
```json
{
  "success": true,
  "data": {
    "site_name": {
      "key": "site_name",
      "value": "DS Healthcare",
      "type": "text",
      "group": "general"
    },
    "contact_phone": {
      "key": "contact_phone",
      "value": "+91 90000 00000",
      "type": "text",
      "group": "contact"
    }
  }
}
```

---

### Get Specific Setting
**GET** `/api/settings/{key}`

---

### Update Settings (Admin)
**PUT** `/api/settings`

**Request Body:**
```json
{
  "settings": [
    {
      "key": "site_name",
      "value": "DS Healthcare",
      "type": "text",
      "group": "general"
    },
    {
      "key": "contact_phone",
      "value": "+91 90000 00000",
      "type": "text",
      "group": "contact"
    }
  ]
}
```

---

## 📞 Contact

### Submit Contact Form
**POST** `/api/contact`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "+91 90000 00000",
  "subject": "General Inquiry",
  "message": "I would like to know more about your services..."
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+91 90000 00000",
    "subject": "General Inquiry",
    "message": "I would like to know more...",
    "status": "new",
    "created_at": "2024-01-15T10:00:00.000000Z"
  },
  "message": "Contact message submitted successfully"
}
```

---

### List Contact Messages (Admin)
**GET** `/api/contact/messages`

**Headers:**
```
Authorization: Bearer {admin_token}
```

---

### Get Single Message (Admin)
**GET** `/api/contact/messages/{id}`

---

### Update Message Status (Admin)
**PUT** `/api/contact/messages/{id}`

**Request Body:**
```json
{
  "status": "read",
  "reply_message": "Thank you for contacting us..."
}
```

---

### Delete Message (Admin)
**DELETE** `/api/contact/messages/{id}`

---

## 📅 Appointments

### Create Appointment (Public)
**POST** `/api/appointments`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "+91 90000 00000",
  "service_id": 1,
  "doctor_id": 1,
  "date": "2024-01-20",
  "time": "10:00",
  "message": "I need a checkup"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+91 90000 00000",
    "service": {...},
    "doctor": {...},
    "date": "2024-01-20",
    "time": "10:00:00",
    "status": "pending",
    "created_at": "2024-01-15T10:00:00.000000Z"
  },
  "message": "Appointment created successfully"
}
```

---

### Get Available Time Slots
**GET** `/api/appointments/available-slots`

**Query Parameters:**
- `date`: Date (YYYY-MM-DD)
- `doctor_id`: Doctor ID (optional)

**Response:**
```json
{
  "success": true,
  "data": {
    "available_slots": ["09:00", "10:00", "11:00", "14:00", "15:00", "16:00"]
  },
  "message": "Available slots retrieved successfully"
}
```

---

### List User Appointments (Authenticated)
**GET** `/api/appointments`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "service": {...},
        "doctor": {...},
        "date": "2024-01-20",
        "time": "10:00:00",
        "status": "pending"
      }
    ],
    "current_page": 1,
    "per_page": 15,
    "total": 5
  },
  "message": "Appointments retrieved successfully"
}
```

---

### Get Single Appointment
**GET** `/api/appointments/{id}`

---

### Update Appointment
**PUT** `/api/appointments/{id}`

**Request Body:**
```json
{
  "date": "2024-01-21",
  "time": "11:00",
  "status": "confirmed"
}
```

---

### Cancel Appointment
**DELETE** `/api/appointments/{id}`

---

### List All Appointments (Admin)
**GET** `/api/appointments/all`

**Headers:**
```
Authorization: Bearer {admin_token}
```

---

## 📊 Dashboard (Admin)

### Get Dashboard Statistics
**GET** `/api/dashboard/stats`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "total_appointments": 150,
    "pending_appointments": 25,
    "total_doctors": 12,
    "total_services": 8,
    "total_posts": 45,
    "total_testimonials": 20
  },
  "message": "Dashboard statistics retrieved successfully"
}
```

---

### Get Recent Appointments
**GET** `/api/dashboard/recent-appointments`

---

### Get Upcoming Appointments
**GET** `/api/dashboard/upcoming-appointments`

---

### Get Recent Messages
**GET** `/api/dashboard/recent-messages`

---

## 📋 Response Format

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

## 🔒 Authentication & Authorization

### Token-Based Authentication
- Use Bearer token authentication for protected routes
- Token is returned in login/register response
- Include token in Authorization header: `Authorization: Bearer {token}`
- Token expiration: 24 hours (configurable)

### Admin Role Check
- All POST, PUT, DELETE operations require admin role
- Check user role: `user.role === 'admin'`
- Returns 403 Forbidden if non-admin tries to access admin endpoints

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

## 📝 Pagination

All list endpoints support pagination:

### Query Parameters
- `page` - Page number (default: 1)
- `per_page` - Items per page (default: 15, max: 100)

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

## 📝 Notes

1. **All timestamps** are in UTC and should be converted to user's timezone on frontend
2. **Slugs** are auto-generated from titles (lowercase, hyphenated, unique)
3. **Image paths** are stored relative to storage/public directory
4. **Status fields** default to 'active' or 'published' for better UX
5. **Rate limiting** should be implemented for public endpoints
6. **CORS** is configured properly for API access
7. **API versioning** recommended (e.g., `/api/v1/...`)

---

**Last Updated:** 2024
**Version:** 1.0.0

