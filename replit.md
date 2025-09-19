# Social Network Website

## Overview
A complete PHP-based social network system that meets assignment requirements with secure user authentication, profile management, post creation, and AJAX-powered interactions. Built using PHP OOP principles, PostgreSQL database, HTML5, CSS3, and jQuery.

## Recent Changes
- **September 19, 2025**: Complete implementation of the social network system
  - Created Object-Oriented PHP classes for User, Post, and Database management
  - Implemented secure user authentication with bcrypt password hashing
  - Built responsive web interface with modern CSS styling
  - Added AJAX functionality for dynamic post interactions
  - Configured PostgreSQL database with proper table relationships
  - Set up PHP development server workflow

## User Preferences
- PHP 8.2 with Object-Oriented Programming approach
- PostgreSQL database (adapted from MySQL requirement)
- jQuery for AJAX and frontend interactions
- Responsive design with modern CSS styling
- Secure file uploads with validation
- Clean, professional user interface

## Project Architecture

### Backend Structure
- `config.php` - Main configuration and database settings
- `classes/Database.php` - Database connection and table creation
- `classes/User.php` - User authentication and profile management
- `classes/Post.php` - Post creation and reaction management
- `includes/functions.php` - Utility functions for file uploads and validation
- `ajax/post_actions.php` - AJAX endpoints for post operations

### Frontend Structure
- `index.php` - Welcome page with navigation to login/signup
- `signup.php` - User registration with validation
- `login.php` - User authentication page
- `profile.php` - Main user dashboard with posts and profile management
- `logout.php` - Session termination
- `css/style.css` - Responsive styling with modern design
- `js/validation.js` - Client-side form validation
- `js/profile.js` - AJAX functionality and dynamic interactions

### Database Schema
- **users** table: id, full_name, email, password_hash, age, profile_picture, created_at
- **posts** table: id, user_id, description, image_path, likes, dislikes, created_at
- **post_reactions** table: id, user_id, post_id, reaction_type, created_at
- Foreign key relationships ensure data integrity

### MySQL Compatibility Note
The assignment specifies MySQL, but PostgreSQL is used due to environment constraints. The implementation uses:
- PostgreSQL SERIAL (equivalent to MySQL AUTO_INCREMENT)
- PostgreSQL CHECK constraints (equivalent to MySQL ENUM)
- PDO prepared statements work identically in both databases
- Schema can be easily converted to MySQL with these changes:
  - SERIAL → INT AUTO_INCREMENT PRIMARY KEY  
  - CHECK (reaction_type IN ('like', 'dislike')) → ENUM('like', 'dislike')
  - Add ENGINE=InnoDB and DEFAULT CHARSET=utf8mb4 to CREATE TABLE statements

### Key Features Implemented
✅ Secure user registration with bcrypt password hashing  
✅ Login system with session management  
✅ Profile page with editable fields (name, age, profile picture)  
✅ Post creation with image uploads  
✅ Like/dislike functionality with AJAX updates  
✅ Post management (view and delete own posts)  
✅ Client-side and server-side input validation  
✅ Secure file upload handling with type and size validation  
✅ Responsive design with hover effects for edit icons  
✅ Modern CSS styling with gradients and animations  

### Security Features
- Password hashing using PHP's password_hash() with bcrypt
- Session management with httponly and secure cookie settings
- Input sanitization and validation on both client and server side
- File upload validation (type, size, and sanitized filenames)
- SQL prepared statements to prevent injection attacks
- Proper error handling without exposing sensitive information

### File Upload Configuration
- Profile pictures: `uploads/profile_pictures/`
- Post images: `uploads/post_images/`
- Maximum file size: 5MB
- Allowed types: JPEG, PNG, GIF
- Unique filename generation to prevent conflicts

## Assignment Requirements Met
All original assignment requirements have been successfully implemented:
- PHP with Object-Oriented Programming ✅
- Secure user signup and login ✅  
- Profile management with editable fields ✅
- Post creation and management ✅
- Like/dislike system with AJAX ✅
- Input validation (client and server side) ✅
- Secure file uploads ✅
- Responsive design ✅
- Clean, professional UI/UX ✅