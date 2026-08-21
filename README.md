# FloraFetch 🌿

FloraFetch is a web-based online plant store developed with Laravel. The
platform provides a centralized marketplace where customers can browse
and purchase indoor plants, outdoor plants, succulents, flowering
plants, and medicinal plants. It also provides plant care information,
order tracking, customer reviews, and an administration panel for
managing the store.

## Project Overview

As urban gardening and plant parenting continue to grow in popularity,
customers need a convenient way to find healthy plants and useful care
information. FloraFetch allows users to explore plants by category,
review plant requirements, add products to a shopping cart, place
orders, and track delivery progress.

The system also includes an admin dashboard for plant inventory,
categories, customer orders, and reviews.

## Features

### Customer Features

-   User registration and login
-   Browse the plant catalog
-   Search for plants
-   Filter plants by category, price, growth rate, pet friendliness, and
    maintenance level
-   View botanical names and detailed plant descriptions
-   View sunlight and watering requirements
-   View plant size and growth rate
-   Add plants to a shopping cart
-   Update or remove cart items
-   Save and manage delivery addresses
-   Place orders through checkout
-   Select a payment method
-   Add delivery instructions
-   View order history
-   Track order status
-   View order confirmation and invoice
-   Submit plant reviews

### Admin Features

-   Secure admin access
-   Admin dashboard
-   Add, edit, and delete plants
-   Manage plant inventory and stock
-   Manage plant categories
-   View customer orders
-   Update order status
-   View customer reviews
-   Reply to customer reviews
-   Delete reviews

## Plant Categories

FloraFetch currently supports the following categories:

-   Indoor
-   Outdoor
-   Succulents
-   Flowering
-   Medicinal

## Order Tracking

Orders move through four delivery stages:

1.  Order Confirmed
2.  Quality Check
3.  In Transit
4.  Delivered

## Technologies Used

-   PHP 8.1+
-   Laravel 11
-   Laravel Breeze
-   MySQL
-   Blade Templates
-   Tailwind CSS
-   Alpine.js
-   Vite
-   HTML and CSS
-   JavaScript

## System Requirements

Before running the project, install:

-   PHP 8.1 or later
-   Composer
-   MySQL
-   Node.js and npm
-   XAMPP, Laragon, or another suitable local development environment


## Demo Accounts

### Admin

``` text
Email: admin@florafetch.com
Password: password
```

### Customer

``` text
Email: customer@florafetch.com
Password: password
```

> The demo passwords are intended for local development only. Change
> them before deploying the application.

## Project Structure

``` text
florafetch/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
├── routes/
│   ├── auth.php
│   └── web.php
├── .env.example
├── artisan
├── composer.json
└── package.json
```

## Main Database Entities

The application uses the following main entities:

-   User
-   Address
-   Category
-   Plant
-   Order
-   Order Item
-   Review

## Payment Methods

The checkout system currently accepts the following payment method
selections:

-   Cash on Delivery
-   JazzCash
-   Easypaisa
-   Card

The current project records the selected payment method as part of the
order process. Integration with external payment gateways can be added
as a future enhancement.

## Future Enhancements

Possible improvements include:

-   Real-time online payment gateway integration
-   Email and SMS order notifications
-   Plant recommendation system
-   Wishlist functionality
-   Advanced inventory alerts
-   Sales analytics and charts
-   Delivery service integration
-   Mobile application
-   Plant care reminders
-   Live customer support

## Security

The project uses Laravel authentication and role-based admin middleware.
Authenticated routes protect checkout, orders, addresses, reviews, and
profile functionality. Administrative routes are restricted to admin
users.

## Purpose

FloraFetch was developed as an academic web development project to
demonstrate:

-   Laravel MVC architecture
-   Authentication and authorization
-   Database relationships
-   CRUD operations
-   Session-based shopping cart management
-   Order processing
-   Role-based access control
-   Responsive web interface development

## License

This project is intended for educational and academic purposes.

------------------------------------------------------------------------

**Project Name:** FloraFetch\
**Project Type:** Online Plant Store / E-Commerce Web Application\
**Framework:** Laravel 11
