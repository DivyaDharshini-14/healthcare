# Front-End Requirements for DS Healthcare Website

Complete front-end requirements and specifications for implementing the healthcare website with all backend API integrations.

---

## 📋 Table of Contents

1. [Technology Stack](#technology-stack)
2. [Project Structure](#project-structure)
3. [Design Requirements](#design-requirements)
4. [Page Requirements](#page-requirements)
5. [Component Requirements](#component-requirements)
6. [API Integration](#api-integration)
7. [State Management](#state-management)
8. [Styling Guidelines](#styling-guidelines)
9. [Responsive Design](#responsive-design)
10. [Performance Requirements](#performance-requirements)

---

## 🛠️ Technology Stack

### Recommended Stack
- **Framework:** React.js with Next.js (or Vue.js with Nuxt.js)
- **Styling:** Tailwind CSS (already configured)
- **HTTP Client:** Axios (already installed)
- **State Management:** React Context API / Redux Toolkit (or Vuex/Pinia)
- **Form Handling:** React Hook Form (or VeeValidate)
- **Routing:** Next.js Router (or Vue Router)
- **Icons:** Icofont / Font Awesome / Heroicons
- **Date Handling:** date-fns or moment.js
- **Image Optimization:** Next.js Image (or Vue optimized images)

### Alternative Stack (Laravel Blade + Tailwind)
- **Framework:** Laravel Blade Templates
- **Styling:** Tailwind CSS
- **JavaScript:** Alpine.js or Vue.js
- **HTTP Client:** Axios / Fetch API
- **Build Tool:** Vite (already configured)

---

## 📁 Project Structure

### React/Next.js Structure
```
frontend/
├── src/
│   ├── app/                    # Next.js App Router
│   │   ├── (auth)/
│   │   │   ├── login/
│   │   │   └── register/
│   │   ├── (admin)/
│   │   │   ├── dashboard/
│   │   │   ├── services/
│   │   │   ├── doctors/
│   │   │   └── ...
│   │   ├── about/
│   │   ├── services/
│   │   ├── doctors/
│   │   ├── blog/
│   │   ├── contact/
│   │   └── ...
│   ├── components/
│   │   ├── common/
│   │   │   ├── Header.tsx
│   │   │   ├── Footer.tsx
│   │   │   ├── Button.tsx
│   │   │   ├── Input.tsx
│   │   │   └── Card.tsx
│   │   ├── home/
│   │   │   ├── Hero.tsx
│   │   │   ├── Features.tsx
│   │   │   ├── Services.tsx
│   │   │   ├── Counters.tsx
│   │   │   └── Testimonials.tsx
│   │   ├── services/
│   │   ├── doctors/
│   │   └── admin/
│   ├── lib/
│   │   ├── api.ts              # API client
│   │   ├── auth.ts             # Auth utilities
│   │   └── utils.ts            # Helper functions
│   ├── hooks/
│   │   ├── useAuth.ts
│   │   ├── useApi.ts
│   │   └── useAppointments.ts
│   ├── context/
│   │   ├── AuthContext.tsx
│   │   └── AppContext.tsx
│   ├── types/
│   │   └── index.ts            # TypeScript types
│   └── styles/
│       └── globals.css
├── public/
│   ├── images/
│   └── icons/
└── package.json
```

### Laravel Blade Structure
```
resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php
│   │   └── admin.blade.php
│   ├── components/
│   │   ├── header.blade.php
│   │   ├── footer.blade.php
│   │   └── ...
│   ├── pages/
│   │   ├── home.blade.php
│   │   ├── about.blade.php
│   │   ├── services/
│   │   ├── doctors/
│   │   └── ...
│   └── admin/
│       ├── dashboard.blade.php
│       └── ...
├── js/
│   ├── app.js
│   ├── api.js
│   └── components/
└── css/
    └── app.css
```

---

## 🎨 Design Requirements

### Color Scheme
- **Primary Color:** Medical Blue (#0066CC or similar)
- **Secondary Color:** Green (#00AA44 for health/wellness)
- **Accent Color:** Orange/Red (#FF6B35 for emergency/CTA)
- **Background:** White (#FFFFFF) and Light Gray (#F8F9FA)
- **Text:** Dark Gray (#333333) and Medium Gray (#666666)

### Typography
- **Headings:** Bold, large (2rem - 3rem)
- **Body:** Regular, readable (1rem - 1.125rem)
- **Font Family:** System fonts or Google Fonts (Inter, Poppins, or similar)

### Design Principles
- **Modern & Clean:** Minimal design with plenty of white space
- **Professional:** Medical/healthcare appropriate
- **Accessible:** WCAG 2.1 AA compliance
- **Premium Feel:** High-quality images and smooth animations

---

## 📄 Page Requirements

### 1. Home/Landing Page (`/`)

**Sections:**
1. **Header/Navigation**
   - Logo
   - Main menu (Home, About, Services, Doctors, Blog, Contact)
   - CTA button (Make Appointment)
   - User menu (if logged in) / Login button

2. **Hero Section**
   - Large headline: "Your most trusted health partner"
   - Subtitle: "Total Health care solution"
   - Description text
   - CTA button: "Make appointment"
   - Hero background image

3. **Features Section** (Below Hero)
   - 3 feature cards:
     - 24 Hours Service, Online Appointment
     - Timing schedule, Working Hours
     - Emergency Cases, Phone number
   - Icons for each feature

4. **About Section**
   - Title: "Personal care & healthy living"
   - Description
   - 3 images (about/img-1.jpg, img-2.jpg, img-3.jpg)
   - CTA button: "Services"

5. **CTA Counters Section**
   - 4 counter cards with:
     - Icon
     - Number with suffix (e.g., "100+", "50%")
     - Label (e.g., "Years of Experience", "Happy Patients")

6. **Why Choose Us Section** (Featured Services)
   - Title: "Why Choose Us"
   - Grid of featured services (3-4 columns)
   - Each service card shows: icon, title, description

7. **Services Section** (Main)
   - Title: "Our Services"
   - Grid of all services (3-4 columns)
   - Filter by category
   - "View All" button

8. **Appointment & FAQ Section**
   - Left: Appointment booking form
   - Right: Top 3-5 FAQs with accordion

9. **Testimonials Section**
   - Title: "What Our Patients Say"
   - Carousel/slider of testimonials
   - Each testimonial: image, name, rating (stars), text, designation

10. **Clients/Partners Section**
    - Logo grid of partner organizations

11. **Footer**
    - About text
    - Quick links
    - Contact info
    - Social media links
    - Copyright

**API Endpoints Used:**
- `GET /api/home` - Get all home page data
- `POST /api/appointments` - Submit appointment form
- `GET /api/faqs` - Get FAQs (limit 5)

---

### 2. About Page (`/about`)

**Sections:**
1. **Page Header**
   - Breadcrumb navigation
   - Page title

2. **Main About Section**
   - Title: "Personal care for your healthy living"
   - Main description
   - Signature image

3. **About Features Section**
   - Grid of feature cards (3-4 columns)
   - Each card: image, title, description
   - Examples: "Healthcare for Kids", etc.

4. **Awards Section**
   - Grid of awards/achievements
   - Each award: image, title, description, year

5. **Team Section**
   - Title: "Our Expert Doctors"
   - Grid of 4 featured doctors
   - Each doctor card: image, name, speciality, view profile button

6. **Testimonials Section**
   - Same as home page testimonials

**API Endpoints Used:**
- `GET /api/pages/about` - Get about page content
- `GET /api/doctors/featured` - Get featured doctors (limit 4)
- `GET /api/testimonials` - Get testimonials

---

### 3. Services Page (`/services`)

**Layout:**
- **Header:** Title, description
- **Filters:** Category filter buttons
- **Search:** Search input
- **Grid:** 3-4 column grid of service cards
- **Pagination:** Page numbers at bottom

**Service Card:**
- Image/Icon
- Title
- Short description
- "Learn More" button

**API Endpoints Used:**
- `GET /api/services` - List all services (with pagination, filters)
- `GET /api/categories?type=service` - Get service categories

---

### 4. Service Detail Page (`/services/{slug}`)

**Sections:**
1. **Header:** Service title, breadcrumb
2. **Hero Image:** Main service image
3. **Content:**
   - Full description
   - Benefits list
   - Features grid
   - Schedule (if applicable)
4. **Sidebar:**
   - Quick info card
   - Related services
   - CTA button (Book Appointment)
5. **Related Services:** Same category, exclude current

**API Endpoints Used:**
- `GET /api/services/{id}` - Get service details
- `GET /api/services?category_id={id}` - Get related services

---

### 5. Doctors Page (`/doctors`)

**Layout:**
- **Header:** Title, description
- **Filters:** Department/Speciality filter buttons
- **Search:** Search by name
- **Grid:** 3-4 column grid of doctor cards
- **Pagination:** Page numbers

**Doctor Card:**
- Image
- Name
- Speciality
- Experience
- Qualification
- "View Profile" button

**API Endpoints Used:**
- `GET /api/doctors` - List all doctors
- `GET /api/departments` - Get departments for filters

---

### 6. Doctor Detail Page (`/doctors/{slug}`)

**Sections:**
1. **Header:** Doctor name, speciality, breadcrumb
2. **Profile Section:**
   - Large image
   - Name, speciality, experience
   - Qualifications list
   - Social media links
3. **Bio:** Full description
4. **Schedule:** Weekly schedule table
5. **Sidebar:**
   - Quick info card
   - Book appointment button
   - Related doctors (same department)
6. **Related Doctors:** Same department

**API Endpoints Used:**
- `GET /api/doctors/{id}` - Get doctor details
- `GET /api/doctors?department_id={id}` - Get related doctors

---

### 7. Blog Page (`/blog`)

**Layout:**
- **Header:** Title, description
- **Sidebar:**
   - Recent posts (5)
   - Categories list
   - Popular posts
   - Tags cloud
- **Main Content:**
   - Grid of blog posts (2-3 columns)
   - Each post card: featured image, title, excerpt, author, date, category
   - Pagination

**API Endpoints Used:**
- `GET /api/posts` - List all posts
- `GET /api/posts/popular` - Get popular posts
- `GET /api/posts/latest` - Get latest posts
- `GET /api/categories?type=post` - Get post categories

---

### 8. Blog Post Detail Page (`/blog/{slug}`)

**Sections:**
1. **Header:** Post title, breadcrumb
2. **Featured Image:** Large hero image
3. **Meta Info:** Author, date, category, tags
4. **Content:** Full blog post content
5. **Comments Section:**
   - List of approved comments
   - Comment form (if logged in)
6. **Sidebar:** Same as blog index
7. **Related Posts:** Same category

**API Endpoints Used:**
- `GET /api/posts/slug/{slug}` - Get post by slug
- `POST /api/post-comments` - Submit comment (if implemented)

---

### 9. Contact Page (`/contact`)

**Sections:**
1. **Header:** Title, description
2. **Contact Form:**
   - Name, Email, Phone, Subject, Message
   - Submit button
3. **Contact Information:**
   - Phone, Email, Address
   - Working hours
   - Emergency phone
4. **Google Maps:** Embedded map with location

**API Endpoints Used:**
- `POST /api/contact` - Submit contact form
- `GET /api/settings` - Get contact information

---

### 10. Appointment Booking Page (`/appointments/book`)

**Form Fields:**
- Name (required)
- Email (required)
- Phone (required)
- Service (dropdown, optional)
- Doctor (dropdown, optional, filtered by service)
- Date (date picker, required)
- Time (time picker, required, shows available slots)
- Message (textarea, optional)

**Features:**
- Real-time available slot checking
- Service/Doctor selection affects available slots
- Form validation
- Success message after submission

**API Endpoints Used:**
- `GET /api/services` - Get services list
- `GET /api/doctors` - Get doctors list
- `GET /api/appointments/available-slots` - Get available time slots
- `POST /api/appointments` - Create appointment

---

### 11. User Dashboard (`/dashboard`)

**Sections (for authenticated users):**
1. **Profile Info:** Name, email, phone
2. **My Appointments:**
   - List of user's appointments
   - Status badges
   - Actions: View, Cancel
3. **Quick Actions:**
   - Book New Appointment
   - Update Profile

**API Endpoints Used:**
- `GET /api/me` - Get current user
- `GET /api/appointments` - Get user's appointments
- `PUT /api/appointments/{id}` - Update appointment
- `DELETE /api/appointments/{id}` - Cancel appointment

---

### 12. Admin Dashboard (`/admin/dashboard`)

**Sections:**
1. **Statistics Cards:**
   - Total Appointments
   - Pending Appointments
   - Total Doctors
   - Total Services
   - Total Posts
   - Total Testimonials

2. **Recent Appointments Table:**
   - Name, Email, Service, Doctor, Date, Time, Status
   - Actions: View, Update Status

3. **Upcoming Appointments:**
   - Next 10 upcoming appointments

4. **Recent Messages:**
   - Latest contact form submissions

5. **Quick Actions:**
   - Add Service, Add Doctor, Add Post, etc.

**API Endpoints Used:**
- `GET /api/dashboard/stats` - Get statistics
- `GET /api/dashboard/recent-appointments` - Get recent appointments
- `GET /api/dashboard/upcoming-appointments` - Get upcoming appointments
- `GET /api/dashboard/recent-messages` - Get recent messages

---

### 13. Admin Pages

#### Services Management (`/admin/services`)
- List all services with actions (Edit, Delete)
- Add New Service button
- Service form (create/edit)
- Image upload

#### Doctors Management (`/admin/doctors`)
- List all doctors
- Add New Doctor button
- Doctor form with qualifications, schedule, social links

#### Posts Management (`/admin/posts`)
- List all posts
- Add New Post button
- Post editor (rich text editor recommended)

#### Appointments Management (`/admin/appointments`)
- List all appointments
- Filter by status
- Update appointment status
- View appointment details

#### Contact Messages (`/admin/messages`)
- List all contact messages
- Filter by status
- Reply to messages
- Mark as read/replied

**API Endpoints Used:**
- All CRUD endpoints for respective resources
- See API_DOCUMENTATION.md for details

---

## 🧩 Component Requirements

### Common Components

#### Header Component
- Logo (clickable, links to home)
- Navigation menu (responsive hamburger menu on mobile)
- User menu (if authenticated)
- Login/Register buttons (if not authenticated)
- CTA button (Make Appointment)

#### Footer Component
- About text
- Quick links (Services, Doctors, About, Contact)
- Contact information
- Social media icons
- Copyright text

#### Button Component
- Variants: primary, secondary, outline, danger
- Sizes: small, medium, large
- Loading state
- Disabled state

#### Input Component
- Text, email, phone, textarea, select, date, time
- Label, placeholder, error message
- Required indicator
- Validation styling

#### Card Component
- Header, body, footer sections
- Image support
- Action buttons

#### Modal Component
- Open/close functionality
- Backdrop/overlay
- Close button
- Responsive

#### Loading Spinner
- Centered spinner
- Full page overlay option

#### Alert/Notification
- Success, error, warning, info variants
- Auto-dismiss option
- Manual dismiss

---

## 🔌 API Integration

### API Client Setup

**Create API Client (api.ts):**
```typescript
import axios from 'axios';

const api = axios.create({
  baseURL: process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

// Request interceptor to add auth token
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Response interceptor for error handling
api.interceptors.response.use(
  (response) => response.data,
  (error) => {
    if (error.response?.status === 401) {
      // Handle unauthorized - redirect to login
      localStorage.removeItem('token');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

export default api;
```

### API Functions

**Example Service API:**
```typescript
// services/api.ts
import api from '@/lib/api';

export const servicesApi = {
  getAll: (params?: any) => api.get('/services', { params }),
  getFeatured: () => api.get('/services/featured'),
  getById: (id: number) => api.get(`/services/${id}`),
  create: (data: any) => api.post('/services', data),
  update: (id: number, data: any) => api.put(`/services/${id}`, data),
  delete: (id: number) => api.delete(`/services/${id}`),
};
```

---

## 🗄️ State Management

### Authentication State
- User data
- Token
- Login/logout functions
- Check if user is admin

### App State
- Loading states
- Error messages
- Notifications
- Theme (if applicable)

### Data State (Optional - use React Query/SWR for caching)
- Services list
- Doctors list
- Posts list
- etc.

---

## 🎨 Styling Guidelines

### Tailwind CSS Configuration

**tailwind.config.js:**
```javascript
module.exports = {
  content: [
    './src/**/*.{js,ts,jsx,tsx}',
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#0066CC',
          dark: '#0052A3',
          light: '#3385D6',
        },
        secondary: {
          DEFAULT: '#00AA44',
          dark: '#008833',
          light: '#33BB66',
        },
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
```

### Utility Classes
- Use Tailwind utility classes
- Create custom components for repeated patterns
- Use CSS modules or styled-components for complex components

### Responsive Breakpoints
- Mobile: < 640px
- Tablet: 640px - 1024px
- Desktop: > 1024px

---

## 📱 Responsive Design

### Mobile-First Approach
- Design for mobile first
- Progressive enhancement for larger screens
- Touch-friendly buttons (min 44x44px)
- Readable font sizes (min 16px)

### Breakpoints
- `sm`: 640px
- `md`: 768px
- `lg`: 1024px
- `xl`: 1280px
- `2xl`: 1536px

---

## ⚡ Performance Requirements

### Optimization
- Image optimization (WebP format, lazy loading)
- Code splitting
- Lazy load components
- Minimize bundle size
- Cache API responses

### Loading States
- Show loading spinners for async operations
- Skeleton screens for better UX
- Optimistic updates where appropriate

### SEO
- Meta tags for all pages
- Open Graph tags
- Structured data (JSON-LD)
- Sitemap
- robots.txt

---

## 🔐 Authentication Flow

### Login Flow
1. User enters email/password
2. POST `/api/login`
3. Store token in localStorage
4. Redirect to dashboard or home
5. Update auth state

### Protected Routes
- Check if user is authenticated
- Redirect to login if not
- Show admin-only content only if user.role === 'admin'

### Token Management
- Store token in localStorage
- Include in Authorization header
- Handle token expiration
- Refresh token if implemented

---

## 📝 Form Handling

### Validation
- Client-side validation (before submit)
- Server-side validation (error display)
- Real-time validation feedback
- Error messages below fields

### Form Libraries
- React Hook Form (React)
- VeeValidate (Vue)
- Or native HTML5 validation

---

## 🎯 Implementation Checklist

### Phase 1: Core Setup
- [ ] Project setup (Next.js/React or Laravel Blade)
- [ ] Tailwind CSS configuration
- [ ] API client setup
- [ ] Authentication context/hooks
- [ ] Routing setup
- [ ] Header & Footer components

### Phase 2: Public Pages
- [ ] Home page
- [ ] About page
- [ ] Services listing & detail
- [ ] Doctors listing & detail
- [ ] Blog listing & detail
- [ ] Contact page
- [ ] Appointment booking page

### Phase 3: User Features
- [ ] Login/Register pages
- [ ] User dashboard
- [ ] My appointments
- [ ] Profile management

### Phase 4: Admin Features
- [ ] Admin dashboard
- [ ] Services management
- [ ] Doctors management
- [ ] Posts management
- [ ] Appointments management
- [ ] Contact messages management
- [ ] Settings management

### Phase 5: Polish
- [ ] Loading states
- [ ] Error handling
- [ ] Form validation
- [ ] Responsive design
- [ ] Performance optimization
- [ ] SEO optimization

---

## 📚 Additional Resources

### Icons
- Icofont (medical icons)
- Font Awesome
- Heroicons
- Material Icons

### Images
- Use high-quality medical/healthcare images
- Optimize images (WebP, compression)
- Lazy load images
- Use placeholder images during loading

### Animations
- Smooth page transitions
- Hover effects on cards
- Loading animations
- Form validation animations

---

**Last Updated:** 2024
**Version:** 1.0.0

