# Nykaa Beauty E-Commerce Website

## Overview
A fully functional e-commerce website inspired by Nykaa, India's leading beauty and cosmetics platform. Built with HTML, CSS, JavaScript, and PHP with session-based cart and wishlist management.

## Project Features

### Implemented Features
- **User Authentication**: Complete login/registration system with secure password hashing
  - Registration page with email validation and password confirmation
  - Interactive login page with social media options
  - User account dashboard with profile information
  - Secure logout while preserving cart and wishlist
  - User dropdown menu in header
- **Homepage**: Hero banner, category grid, featured products, bestsellers, brand showcase, and feature highlights
- **Product Catalog**: Filterable product grid with category, price, and brand filters, plus sorting options
- **Product Details**: Individual product pages with images, descriptions, ratings, quantity selector, and add to cart/wishlist
- **Shopping Cart**: Full cart management with quantity updates, item removal, and dynamic total calculations
- **Wishlist**: Save favorite products with easy add/remove functionality
- **Responsive Design**: Mobile-friendly layout that works on all screen sizes
- **Search Functionality**: Real-time product search across all products
- **Session Management**: PHP sessions for cart and wishlist persistence

### Design Elements
- **Brand Colors**: Nykaa's signature fuchsia pink (#fc2779) theme throughout
- **Interactive UI**: Smooth animations, hover effects, and toast notifications
- **Product Images**: AI-generated professional beauty product photography
- **Typography**: Clean Poppins font family for modern aesthetic

## Technical Stack

### Frontend
- HTML5
- CSS3 (Flexbox, Grid, responsive design)
- Vanilla JavaScript (no frameworks)
- Font Awesome icons
- Google Fonts (Poppins)

### Backend
- PHP 8.2
- SQLite database for user authentication
- Session-based state management with secure cookie flags
- Password hashing with PHP's password_hash/verify
- JSON file-based product data storage
- RESTful API endpoints for cart and wishlist

## Project Structure
```
/
├── index.php                 # Homepage
├── products.php              # Product catalog with filters
├── product-detail.php        # Individual product pages
├── cart.php                  # Shopping cart
├── wishlist.php              # User wishlist
├── login.php                 # User login page
├── register.php              # User registration page
├── logout.php                # Logout handler
├── account.php               # User account dashboard
├── includes/
│   ├── session.php          # Session management & helper functions
│   ├── auth.php             # Authentication helper functions
│   ├── db.php               # SQLite database connection
│   ├── header.php           # Shared header component
│   └── footer.php           # Shared footer component
├── api/
│   ├── cart.php             # Cart API endpoint
│   └── wishlist.php         # Wishlist API endpoint
├── assets/
│   ├── css/
│   │   └── style.css        # Comprehensive styling
│   ├── js/
│   │   └── script.js        # Interactive features
│   └── images/              # Product images
└── data/
    ├── products.json        # Product catalog data
    └── users.db             # SQLite database for users
```

## Product Catalog
8 beauty products across multiple categories:
- **Makeup**: Lipsticks, foundation, eyeshadow palette, mascara
- **Skincare**: Face serum, moisturizer
- **Haircare**: Hair serum

Each product includes:
- Name, brand, category, subcategory
- Price, original price, discount percentage
- Rating, review count
- Stock status, featured/bestseller flags
- Detailed description
- Professional product image

## Key Functionalities

### Shopping Cart
- Add products with custom quantities
- Update quantities directly in cart
- Remove items
- Real-time price calculations
- Free delivery notification (orders above ₹499)
- Persistent across pages using PHP sessions

### Wishlist
- One-click add/remove from any page
- Visual feedback with heart icon toggle
- Persistent across pages
- Quick add to cart from wishlist

### Search & Filters
- Real-time search across product names, brands, and categories
- Category-based filtering
- Price range filtering
- Brand filtering
- Multiple sorting options (featured, price, rating, discount)

### Responsive Design
- Desktop-first approach with mobile breakpoints
- Collapsible mobile menu
- Touch-friendly buttons and controls
- Optimized layouts for all screen sizes

## Recent Changes
- **2025-11-20**: Added user authentication system
  - Implemented SQLite database for user storage
  - Created secure registration and login pages
  - Built user account dashboard
  - Added password hashing with PHP's password_hash
  - Integrated authentication with header (dynamic login/logout display)
  - Implemented session security with session_regenerate_id
  - Preserved cart and wishlist during logout

- **2025-11-20**: Initial project creation
  - Set up complete project structure
  - Generated AI product images for beauty products
  - Implemented all core features (homepage, catalog, cart, wishlist)
  - Created comprehensive CSS with Nykaa branding
  - Built interactive JavaScript functionality
  - Configured PHP workflow on port 5000

## Running the Project
The project runs on PHP's built-in development server:
```bash
php -S 0.0.0.0:5000
```

Access the website at: http://localhost:5000 or through the Replit webview

## Future Enhancements
- User authentication and account management
- Product review and rating system
- Order history and tracking
- Virtual try-on feature using AR
- Beauty blog and tutorial section
- Advanced filtering (skin type, concerns, ingredients)
- Database integration for persistent data storage
- Checkout and payment gateway integration
