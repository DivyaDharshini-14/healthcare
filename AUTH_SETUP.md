# 🔐 Authentication & Appointment Booking Setup

## ✅ What's Been Created

### **JavaScript Files:**
- `resources/js/api.js` - API helper for backend communication
- `resources/js/auth.js` - Login/Register handlers
- `resources/js/guard.js` - Auth guard for protected pages
- `resources/js/appointments.js` - Appointment booking handler

### **Blade Views:**
- `resources/views/auth/login.blade.php` - Login page
- `resources/views/auth/register.blade.php` - Register page
- `resources/views/auth/dashboard.blade.php` - User dashboard
- `resources/views/appointments/book.blade.php` - Appointment booking page
- `resources/views/layouts/auth.blade.php` - Clean layout for auth pages

### **Controller:**
- `app/Http/Controllers/AuthController.php` - Handles page routes

### **Routes:**
- `/login` - Login page
- `/register` - Register page
- `/dashboard` - User dashboard (protected)
- `/appointments/book` - Book appointment (protected)

---

## ⚙️ Configuration

### **Step 1: Set Backend API URL**

Add to your `.env` file:

```env
BACKEND_API_URL=http://localhost:8000/api
```

**Replace `8000` with your backend port!**

### **Step 2: Clear Config Cache**

```bash
php artisan config:clear
```

---

## 🔗 Backend API Endpoints Expected

Your backend should have these endpoints:

### **Authentication:**
```
POST /api/login
Body: { "email": "user@example.com", "password": "password" }
Response: { "token": "1|abc123...", "user": {...} }

POST /api/register
Body: { "name": "John Doe", "email": "user@example.com", "password": "password" }
Response: { "message": "Registration successful" }

POST /api/logout
Headers: { "Authorization": "Bearer {token}" }
Response: { "message": "Logged out" }
```

### **Appointments:**
```
POST /api/appointments
Headers: { "Authorization": "Bearer {token}" }
Body: { "date": "2025-01-15", "time": "10:00", "reason": "Checkup" }
Response: { "message": "Appointment booked successfully" }

GET /api/appointments
Headers: { "Authorization": "Bearer {token}" }
Response: { "data": [{ "id": 1, "date": "2025-01-15", ... }] }
```

---

## 🚀 How It Works

### **1. Login Flow:**
```
User fills form → JavaScript collects data → POST /api/login → 
Backend returns token → Store in localStorage → Redirect to dashboard
```

### **2. Register Flow:**
```
User fills form → JavaScript collects data → POST /api/register → 
Backend creates user → Redirect to login page
```

### **3. Appointment Booking:**
```
User fills form → JavaScript collects data → POST /api/appointments → 
Backend stores appointment → Show success message
```

### **4. Protected Pages:**
```
Page loads → guard.js checks token → If no token → Redirect to /login
```

---

## 🧪 Testing

### **1. Test Login:**
1. Visit `http://localhost:3000/login`
2. Enter credentials
3. Check browser console for API calls
4. Verify token is stored: `localStorage.getItem('auth_token')`

### **2. Test Registration:**
1. Visit `http://localhost:3000/register`
2. Fill form and submit
3. Should redirect to login page

### **3. Test Appointment Booking:**
1. Login first
2. Visit `http://localhost:3000/appointments/book`
3. Fill form and submit
4. Check success message

### **4. Test Dashboard:**
1. Login first
2. Visit `http://localhost:3000/dashboard`
3. Should see appointments list
4. Click "Logout" button

---

## 🐛 Troubleshooting

### **Issue: "CORS policy blocked"**
**Solution:** Configure CORS on your backend to allow requests from frontend domain.

### **Issue: "401 Unauthorized"**
**Solution:** 
- Check token exists: `localStorage.getItem('auth_token')`
- Verify backend authentication middleware
- Check token format (should be `Bearer {token}`)

### **Issue: Scripts not loading**
**Solution:**
- Run `npm run build` or `npm run dev`
- Check browser console for errors
- Verify Vite is running

### **Issue: "Network Error"**
**Solution:**
- Check `BACKEND_API_URL` in `.env`
- Verify backend server is running
- Check backend port matches configuration

---

## 📝 Next Steps

1. **Configure Backend URL** - Set `BACKEND_API_URL` in `.env`
2. **Test Connection** - Submit login form and check network tab
3. **Customize UI** - Adjust colors/styling in Blade templates
4. **Add Features** - Extend with more functionality as needed

---

## 🎯 Key Features

✅ **Clean Separation** - Frontend connects to separate backend  
✅ **Token-Based Auth** - Uses Laravel Sanctum Bearer tokens  
✅ **Protected Routes** - Auth guard redirects unauthenticated users  
✅ **Error Handling** - Shows user-friendly error messages  
✅ **Loading States** - Buttons show loading during requests  
✅ **Responsive Design** - Works on mobile and desktop  

---

**Ready to use!** Just configure your backend URL and start testing! 🚀


