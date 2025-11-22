<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supermarket Felix - Belanja Mudah, Harga Terjangkau</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2E7D32;
            --primary-light: #4CAF50;
            --primary-dark: #1B5E20;
            --secondary: #FF6F00;
            --accent: #FFC107;
            --dark: #212121;
            --light: #FAFAFA;
            --gray: #757575;
            --danger: #D32F2F;
            --success: #4CAF50;
            --warning: #FF9800;
            --info: #2196F3;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: var(--light);
            overflow-x: hidden;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Header */
        header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 2rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .logo i {
            margin-right: 15px;
            color: var(--accent);
            font-size: 2.5rem;
        }

        .search-bar {
            flex: 1;
            max-width: 500px;
            margin: 0 2rem;
            position: relative;
        }

        .search-bar input {
            width: 100%;
            padding: 12px 50px 12px 20px;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .search-bar input:focus {
            outline: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }

        .search-bar button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--accent);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            color: var(--dark);
            transition: all 0.3s;
        }

        .search-bar button:hover {
            background: var(--secondary);
            transform: translateY(-50%) scale(1.1);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .header-action {
            position: relative;
            cursor: pointer;
            font-size: 1.3rem;
            transition: transform 0.3s;
        }

        .header-action:hover {
            transform: scale(1.2);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(211, 47, 47, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(211, 47, 47, 0); }
            100% { box-shadow: 0 0 0 0 rgba(211, 47, 47, 0); }
        }

        /* Navigation */
        nav {
            background: rgba(0, 0, 0, 0.1);
            padding: 0.5rem 0;
            border-radius: 10px;
        }

        nav ul {
            display: flex;
            list-style: none;
            justify-content: center;
            flex-wrap: wrap;
        }

        nav ul li {
            margin: 0 1rem;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        nav ul li a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* Main Content */
        main {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
            min-height: calc(100vh - 200px);
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Hero Banner */
        .hero-banner {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('https://picsum.photos/seed/supermarket-hero/1400/400.jpg');
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            margin-bottom: 3rem;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            z-index: 1;
            animation: slideInDown 1s;
        }

        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.5);
        }

        .hero-content p {
            font-size: 1.3rem;
            max-width: 800px;
            margin: 0 auto 2rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-hero {
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: var(--accent);
            color: var(--dark);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        /* Categories */
        .categories-section {
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            text-align: center;
            color: var(--primary);
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .category-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border: 2px solid transparent;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border-color: var(--primary);
        }

        .category-card.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border-color: var(--primary);
        }

        .category-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }

        .category-card.active .category-icon {
            color: white;
        }

        .category-name {
            font-weight: 600;
            font-size: 1.1rem;
        }

        /* Products Grid */
        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .products-count {
            color: var(--gray);
            font-size: 1.1rem;
        }

        .sort-dropdown {
            padding: 10px 20px;
            border: 2px solid var(--gray);
            border-radius: 10px;
            background: white;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .sort-dropdown:focus {
            outline: none;
            border-color: var(--primary);
        }

        .products-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--danger);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            z-index: 1;
        }

        .product-badge.new {
            background: var(--success);
        }

        .product-img {
            height: 200px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .product-card:hover .product-img {
            transform: scale(1.1);
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-name {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark);
        }

        .product-description {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-weight: bold;
            font-size: 1.3rem;
            color: var(--primary);
        }

        .product-price .old-price {
            font-size: 0.9rem;
            color: var(--gray);
            text-decoration: line-through;
            margin-left: 0.5rem;
        }

        .add-to-cart {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .add-to-cart:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            transform: scale(1.05);
        }

        .add-to-cart i {
            margin-right: 5px;
        }

        /* Cart Page */
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray);
        }

        .cart-items {
            margin-bottom: 2rem;
        }

        .cart-item {
            display: flex;
            align-items: center;
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 1rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .cart-item:hover {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            transform: translateX(5px);
        }

        .cart-item-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            margin-right: 1.5rem;
        }

        .cart-item-info {
            flex-grow: 1;
        }

        .cart-item-name {
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .cart-item-price {
            color: var(--primary);
            font-size: 1.1rem;
            font-weight: 600;
        }

        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .quantity-btn {
            background: var(--primary);
            color: white;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            font-size: 1.2rem;
        }

        .quantity-btn:hover {
            background: var(--primary-dark);
            transform: scale(1.1);
        }

        .quantity-display {
            font-size: 1.2rem;
            font-weight: bold;
            min-width: 30px;
            text-align: center;
        }

        .cart-item-remove {
            background: var(--danger);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
            margin-left: 1rem;
            transition: all 0.3s;
        }

        .cart-item-remove:hover {
            background: #B71C1C;
            transform: scale(1.05);
        }

        .cart-summary {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .summary-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
            text-align: center;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .summary-row.total {
            font-weight: bold;
            font-size: 1.3rem;
            border-top: 2px solid var(--gray);
            padding-top: 1rem;
            margin-top: 1rem;
            color: var(--primary);
        }

        .checkout-btn {
            background: linear-gradient(135deg, var(--accent), var(--secondary));
            color: var(--dark);
            border: none;
            padding: 15px;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            font-size: 1.2rem;
            font-weight: bold;
            margin-top: 1.5rem;
            transition: all 0.3s;
        }

        .checkout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 152, 0, 0.3);
        }

        .empty-cart {
            text-align: center;
            padding: 4rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .empty-cart i {
            font-size: 5rem;
            color: var(--gray);
            margin-bottom: 1.5rem;
        }

        .empty-cart h2 {
            color: var(--dark);
            margin-bottom: 1rem;
        }

        /* Checkout Page */
        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .checkout-form, .order-summary {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark);
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #E0E0E0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .payment-method {
            border: 2px solid #E0E0E0;
            border-radius: 10px;
            padding: 1.5rem 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .payment-method:hover, .payment-method.selected {
            border-color: var(--primary);
            background: rgba(76, 175, 80, 0.1);
            transform: translateY(-3px);
        }

        .payment-method i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }

        .place-order-btn {
            background: linear-gradient(135deg, var(--success), #66BB6A);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            font-size: 1.2rem;
            font-weight: bold;
            margin-top: 1.5rem;
            transition: all 0.3s;
        }

        .place-order-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(76, 175, 80, 0.3);
        }

        /* Success Page */
        .success-container {
            background: white;
            padding: 4rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }

        .success-container i {
            font-size: 5rem;
            color: var(--success);
            margin-bottom: 2rem;
            animation: bounceIn 1s;
        }

        @keyframes bounceIn {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .success-container h2 {
            margin-bottom: 1.5rem;
            color: var(--primary);
            font-size: 2rem;
        }

        .order-number {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin: 2rem 0;
            font-family: 'Courier New', monospace;
            font-size: 1.3rem;
            font-weight: bold;
        }

        .continue-shopping-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: bold;
            margin-top: 2rem;
            transition: all 0.3s;
        }

        .continue-shopping-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(46, 125, 50, 0.3);
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 100px;
            right: 20px;
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 1rem;
            transform: translateX(400px);
            transition: transform 0.3s ease-out;
            z-index: 2000;
            min-width: 300px;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification i {
            font-size: 1.5rem;
        }

        .notification.success i {
            color: var(--success);
        }

        .notification.error i {
            color: var(--danger);
        }

        .notification.info i {
            color: var(--info);
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--dark), #424242);
            color: white;
            padding: 3rem 2rem 1rem;
            margin-top: 4rem;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            color: var(--accent);
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section ul li a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section ul li a:hover {
            color: var(--accent);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: var(--accent);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .products-container {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }
        }

        @media (max-width: 992px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
            
            .payment-methods {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .header-top {
                flex-direction: column;
                gap: 1rem;
            }
            
            .search-bar {
                width: 100%;
                margin: 0;
            }
            
            nav ul {
                flex-direction: column;
                align-items: center;
            }
            
            nav ul li {
                margin: 0.25rem 0;
            }
            
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .products-container {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 1rem;
            }
            
            .cart-item {
                flex-direction: column;
                text-align: center;
            }
            
            .cart-item-img {
                margin-right: 0;
                margin-bottom: 1rem;
            }
            
            .cart-item-remove {
                margin-left: 0;
                margin-top: 1rem;
            }
        }

        @media (max-width: 576px) {
            .products-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .categories {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-hero {
                width: 200px;
            }
        }

        /* Loading Spinner */
        .loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .loading.show {
            display: flex;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Loading Spinner -->
    <div class="loading" id="loading">
        <div class="spinner"></div>
    </div>

    <!-- Header -->
    <header>
        <div class="header-top">
            <div class="logo">
                <i class="fas fa-shopping-basket"></i>
                Supermarket Felix
            </div>
            <div class="search-bar">
                <input type="text" id="search-input" placeholder="Cari produk yang Anda inginkan...">
                <button onclick="searchProducts()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <div class="header-actions">
                <div class="header-action" title="Akun Saya">
                    <i class="fas fa-user"></i>
                </div>
                <div class="header-action" title="Wishlist">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="header-action" onclick="showPage('cart-page')" title="Keranjang">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" id="cart-count">0</span>
                </div>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="#" onclick="showPage('products-page')"><i class="fas fa-home"></i> Beranda</a></li>
                <li><a href="#"><i class="fas fa-percentage"></i> Promo Hari Ini</a></li>
                <li><a href="#"><i class="fas fa-truck"></i> Pengiriman</a></li>
                <li><a href="#"><i class="fas fa-map-marker-alt"></i> Lokasi Toko</a></li>
                <li><a href="#"><i class="fas fa-phone"></i> Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Products Page -->
        <div id="products-page" class="page active">
            <!-- Hero Banner -->
            <div class="hero-banner">
                <div class="hero-content">
                    <h1>Selamat Datang di Supermarket Felix</h1>
                    <p>Belanja kebutuhan sehari-hari dengan mudah, murah, dan terpercaya</p>
                    <div class="hero-buttons">
                        <button class="btn-hero btn-primary" onclick="scrollToProducts()">
                            <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                        </button>
                        <button class="btn-hero btn-secondary">
                            <i class="fas fa-tags"></i> Lihat Promo
                        </button>
                    </div>
                </div>
            </div>

            <!-- Categories Section -->
            <div class="categories-section">
                <h2 class="section-title">Kategori Produk</h2>
                <div class="categories" id="categories">
                    <!-- Categories will be dynamically added -->
                </div>
            </div>

            <!-- Products Section -->
            <div id="products-section">
                <h2 class="section-title">Produk Pilihan</h2>
                <div class="products-header">
                    <div class="products-count" id="products-count">Menampilkan 0 produk</div>
                    <select class="sort-dropdown" id="sort-dropdown" onchange="sortProducts()">
                        <option value="default">Urutkan</option>
                        <option value="name-asc">Nama (A-Z)</option>
                        <option value="name-desc">Nama (Z-A)</option>
                        <option value="price-asc">Harga (Rendah ke Tinggi)</option>
                        <option value="price-desc">Harga (Tinggi ke Rendah)</option>
                    </select>
                </div>
                <div class="products-container" id="products-container">
                    <!-- Products will be dynamically added -->
                </div>
            </div>
        </div>

        <!-- Cart Page -->
        <div id="cart-page" class="page">
            <div class="cart-header">
                <h1>Keranjang Belanja Saya</h1>
                <button class="btn-hero btn-primary" onclick="showPage('products-page')">
                    <i class="fas fa-arrow-left"></i> Lanjut Belanja
                </button>
            </div>

            <div id="cart-content">
                <!-- Cart items will be dynamically added -->
            </div>
        </div>

        <!-- Checkout Page -->
        <div id="checkout-page" class="page">
            <h1 class="section-title">Checkout Pesanan</h1>
            
            <div class="checkout-container">
                <div class="checkout-form">
                    <h2>Informasi Pengiriman</h2>
                    <form id="checkout-form">
                        <div class="form-group">
                            <label for="name">Nama Lengkap *</label>
                            <input type="text" id="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Nomor Telepon *</label>
                            <input type="tel" id="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Alamat Lengkap *</label>
                            <textarea id="address" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="payment">Metode Pembayaran *</label>
                            <div class="payment-methods">
                                <div class="payment-method selected" data-payment="transfer">
                                    <i class="fas fa-university"></i>
                                    <p>Transfer Bank</p>
                                </div>
                                <div class="payment-method" data-payment="ewallet">
                                    <i class="fas fa-wallet"></i>
                                    <p>E-Wallet</p>
                                </div>
                                <div class="payment-method" data-payment="cod">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <p>Bayar di Tempat</p>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="place-order-btn">
                            <i class="fas fa-check-circle"></i> Proses Pembayaran
                        </button>
                    </form>
                </div>
                
                <div class="order-summary">
                    <h2 class="summary-title">Ringkasan Pesanan</h2>
                    <div id="order-summary-content">
                        <!-- Order summary will be dynamically added -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Page -->
        <div id="success-page" class="page">
            <div class="success-container">
                <i class="fas fa-check-circle"></i>
                <h2>Pesanan Anda Berhasil!</h2>
                <p>Terima kasih telah berbelanja di Supermarket Felix. Pesanan Anda sedang kami proses.</p>
                <div class="order-number">
                    Nomor Pesanan: <strong id="order-number">#FLX-12345</strong>
                </div>
                <p><strong>Estimasi Pengiriman:</strong> 2-3 hari kerja</p>
                <p><strong>Metode Pembayaran:</strong> <span id="payment-method">Transfer Bank</span></p>
                <button class="continue-shopping-btn" onclick="resetAndContinue()">
                    <i class="fas fa-shopping-bag"></i> Lanjut Belanja
                </button>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Tentang Felix</h3>
                <p>Supermarket Felix adalah supermarket online terpercaya yang menyediakan berbagai kebutuhan sehari-hari dengan harga terjangkau dan kualitas terbaik.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Layanan Pelanggan</h3>
                <ul>
                    <li><a href="#">Bantuan</a></li>
                    <li><a href="#">Pengiriman</a></li>
                    <li><a href="#">Pengembalian</a></li>
                    <li><a href="#">Cara Pembayaran</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Kategori</h3>
                <ul>
                    <li><a href="#">Buah Segar</a></li>
                    <li><a href="#">Sayuran</a></li>
                    <li><a href="#">Daging & Seafood</a></li>
                    <li><a href="#">Minuman</a></li>
                    <li><a href="#">Snack & Makanan</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Kontak Kami</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> Jl. Sudirman No. 123, Jakarta</li>
                    <li><i class="fas fa-phone"></i> (021) 1234-5678</li>
                    <li><i class="fas fa-envelope"></i> info@supermarketfelix.com</li>
                    <li><i class="fas fa-clock"></i> Senin - Minggu: 08:00 - 22:00</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2023 Supermarket Felix. All rights reserved. | Privacy Policy | Terms of Service</p>
        </div>
    </footer>

    <!-- Notification -->
    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i>
        <span id="notification-message">Item ditambahkan ke keranjang</span>
    </div>

    <script>
        // Data produk yang lebih lengkap
        const products = [
            // Buah-buahan
            { id: 1, name: 'Apel Fuji Import', price: 45000, category: 'buah', image: 'https://picsum.photos/seed/apel-fuji/300/200.jpg', description: 'Apel Fuji segar import dari Jepang', badge: 'new' },
            { id: 2, name: 'Pisang Ambon Lokal', price: 25000, category: 'buah', image: 'https://picsum.photos/seed/pisang-ambon/300/200.jpg', description: 'Pisang Ambon manis dan segar', badge: null },
            { id: 3, name: 'Jeruk Mandarin', price: 35000, category: 'buah', image: 'https://picsum.photos/seed/jeruk-mandarin/300/200.jpg', description: 'Jeruk Mandarin manis tanpa biji', badge: null },
            { id: 4, name: 'Semangka Merah', price: 28000, category: 'buah', image: 'https://picsum.photos/seed/semangka/300/200.jpg', description: 'Semangka merah manis dan segar', badge: null },
            { id: 5, name: 'Anggur Import', price: 85000, category: 'buah', image: 'https://picsum.photos/seed/anggur/300/200.jpg', description: 'Anggur import tanpa biji', badge: 'promo' },
            { id: 6, name: 'Mangga Harum Manis', price: 32000, category: 'buah', image: 'https://picsum.photos/seed/mangga/300/200.jpg', description: 'Mangga Harum Manis pilihan', badge: null },
            { id: 7, name: 'Strawberry Segar', price: 55000, category: 'buah', image: 'https://picsum.photos/seed/strawberry/300/200.jpg', description: 'Strawberry segar dari pegunungan', badge: 'new' },
            { id: 8, name: 'Alpukat Mentega', price: 22000, category: 'buah', image: 'https://picsum.photos/seed/alpukat/300/200.jpg', description: 'Alpukat mentega berkualitas', badge: null },
            
            // Sayuran
            { id: 9, name: 'Tomat Segar', price: 18000, category: 'sayur', image: 'https://picsum.photos/seed/tomat/300/200.jpg', description: 'Tomat merah segar organik', badge: null },
            { id: 10, name: 'Wortel Organik', price: 15000, category: 'sayur', image: 'https://picsum.photos/seed/wortel/300/200.jpg', description: 'Wortel organik dari petani lokal', badge: null },
            { id: 11, name: 'Bayam Hijau', price: 12000, category: 'sayur', image: 'https://picsum.photos/seed/bayam/300/200.jpg', description: 'Bayam hijau segar dan bergizi', badge: null },
            { id: 12, name: 'Brokoli Import', price: 28000, category: 'sayur', image: 'https://picsum.photos/seed/brokoli/300/200.jpg', description: 'Brokoli import berkualitas', badge: 'new' },
            { id: 13, name: 'Kentang Besar', price: 20000, category: 'sayur', image: 'https://picsum.photos/seed/kentang/300/200.jpg', description: 'Kentang besar berkualitas', badge: null },
            { id: 14, name: 'Bawang Merah', price: 35000, category: 'sayur', image: 'https://picsum.photos/seed/bawang-merah/300/200.jpg', description: 'Bawang merah lokal', badge: null },
            { id: 15, name: 'Bawang Putih', price: 38000, category: 'sayur', image: 'https://picsum.photos/seed/bawang-putih/300/200.jpg', description: 'Bawang putih kualitas super', badge: null },
            { id: 16, name: 'Cabai Merah', price: 42000, category: 'sayur', image: 'https://picsum.photos/seed/cabai/300/200.jpg', description: 'Cabai merah pedas segar', badge: null },
            
            // Daging & Seafood
            { id: 17, name: 'Daging Ayam Segar', price: 38000, category: 'daging', image: 'https://picsum.photos/seed/ayam-segar/300/200.jpg', description: 'Daging ayam segar tanpa pengawet', badge: null },
            { id: 18, name: 'Daging Sapi Premium', price: 150000, category: 'daging', image: 'https://picsum.photos/seed/sapi-premium/300/200.jpg', description: 'Daging sapi pilihan grade A', badge: 'promo' },
            { id: 19, name: 'Ikan Salmon Norwegia', price: 180000, category: 'daging', image: 'https://picsum.photos/seed/salmon/300/200.jpg', description: 'Salmon import dari Norwegia', badge: 'new' },
            { id: 20, name: 'Udang Segar', price: 95000, category: 'daging', image: 'https://picsum.photos/seed/udang-segar/300/200.jpg', description: 'Udang segar size besar', badge: null },
            { id: 21, name: 'Daging Kambing', price: 120000, category: 'daging', image: 'https://picsum.photos/seed/kambing/300/200.jpg', description: 'Daging kambing muda empuk', badge: null },
            { id: 22, name: 'Cumi-cumi Segar', price: 75000, category: 'daging', image: 'https://picsum.photos/seed/cumi/300/200.jpg', description: 'Cumi-cumi segar berkualitas', badge: null },
            { id: 23, name: 'Telur Ayam Kampung', price: 35000, category: 'daging', image: 'https://picsum.photos/seed/telur-kampung/300/200.jpg', description: 'Telur ayam kampung organik', badge: null },
            { id: 24, name: 'Ikan Lele Segar', price: 25000, category: 'daging', image: 'https://picsum.photos/seed/lele/300/200.jpg', description: 'Ikan lele segar dari kolam', badge: null },
            
            // Minuman
            { id: 25, name: 'Coca Cola 1.5L', price: 15000, category: 'minuman', image: 'https://picsum.photos/seed/coca-cola/300/200.jpg', description: 'Coca Cola botol 1.5 Liter', badge: null },
            { id: 26, name: 'Teh Botol Sosro', price: 8000, category: 'minuman', image: 'https://picsum.photos/seed/teh-botol/300/200.jpg', description: 'Teh botol original 630ml', badge: null },
            { id: 27, name: 'Air Mineral Aqua', price: 6000, category: 'minuman', image: 'https://picsum.photos/seed/aqua/300/200.jpg', description: 'Air mineral 600ml', badge: null },
            { id: 28, name: 'Susu Ultra Milk', price: 12000, category: 'minuman', image: 'https://picsum.photos/seed/ultra-milk/300/200.jpg', description: 'Susu UHT full cream 1L', badge: null },
            { id: 29, name: 'Jus Buah ABC', price: 10000, category: 'minuman', image: 'https://picsum.photos/seed/jus-abc/300/200.jpg', description: 'Jus buah mix 1L', badge: null },
            { id: 30, name: 'Kopi Kapal Api', price: 25000, category: 'minuman', image: 'https://picsum.photos/seed/kopi-kapal/300/200.jpg', description: 'Kopi sachet 10x23g', badge: null },
            { id: 31, name: 'Yogurt Cimory', price: 18000, category: 'minuman', image: 'https://picsum.photos/seed/yogurt-cimory/300/200.jpg', description: 'Yogurt drink 1L', badge: 'new' },
            { id: 32, name: 'Milo Aktif', price: 22000, category: 'minuman', image: 'https://picsum.photos/seed/milo/300/200.jpg', description: 'Milo aktif 1kg', badge: null },
            
            // Snack & Makanan
            { id: 33, name: 'Keripik Kentang Lays', price: 15000, category: 'snack', image: 'https://picsum.photos/seed/lays/300/200.jpg', description: 'Keripik kentang rasa original', badge: null },
            { id: 34, name: 'Coklat SilverQueen', price: 25000, category: 'snack', image: 'https://picsum.photos/seed/silverqueen/300/200.jpg', description: 'Coklat almond 65g', badge: null },
            { id: 35, name: 'Biskuit Roma Kelapa', price: 12000, category: 'snack', image: 'https://picsum.photos/seed/roma-kelapa/300/200.jpg', description: 'Biskuit kelapa 150g', badge: null },
            { id: 36, name: 'Permen Mentos', price: 10000, category: 'snack', image: 'https://picsum.photos/seed/mentos/300/200.jpg', description: 'Permen Mentos tube', badge: null },
            { id: 37, name: 'Mie Instant Indomie', price: 3000, category: 'snack', image: 'https://picsum.photos/seed/indomie/300/200.jpg', description: 'Mie instant goreng 85g', badge: 'promo' },
            { id: 38, name: 'Makaroni Belut', price: 8000, category: 'snack', image: 'https://picsum.photos/seed/makaroni/300/200.jpg', description: 'Makaroni pedas level 10', badge: null },
            { id: 39, name: 'Wafer Tango', price: 14000, category: 'snack', image: 'https://picsum.photos/seed/tango/300/200.jpg', description: 'Wafer coklat 140g', badge: null },
            { id: 40, name: 'Chiki Balls', price: 12000, category: 'snack', image: 'https://picsum.photos/seed/chiki/300/200.jpg', description: 'Chiki balls rasa keju', badge: null },
            
            // Susu & Olahan
            { id: 41, name: 'Keju Kraft', price: 28000, category: 'susu', image: 'https://picsum.photos/seed/keju-kraft/300/200.jpg', description: 'Keju cheddar 170g', badge: null },
            { id: 42, name: 'Butter Anchor', price: 35000, category: 'susu', image: 'https://picsum.photos/seed/butter/300/200.jpg', description: 'Butter 200g', badge: null },
            { id: 43, name: 'Susu Bendera', price: 18000, category: 'susu', image: 'https://picsum.photos/seed/susu-bendera/300/200.jpg', description: 'Susu bubuk full cream 400g', badge: null },
            { id: 44, name: 'Susu Dancow', price: 45000, category: 'susu', image: 'https://picsum.photos/seed/dancow/300/200.jpg', description: 'Susu bubuk 1+ 800g', badge: null },
            { id: 45, name: 'Mayones Maestro', price: 22000, category: 'susu', image: 'https://picsum.photos/seed/mayones/300/200.jpg', description: 'Mayones 260ml', badge: null },
            { id: 46, name: 'Susu Kental Manis', price: 12000, category: 'susu', image: 'https://picsum.photos/seed/skm/300/200.jpg', description: 'Susu kental manis 370g', badge: null },
            { id: 47, name: 'Keju Prochiz', price: 20000, category: 'susu', image: 'https://picsum.photos/seed/prochiz/300/200.jpg', description: 'Keju slice 170g', badge: null },
            { id: 48, name: 'Whipping Cream', price: 32000, category: 'susu', image: 'https://picsum.photos/seed/whipping/300/200.jpg', description: 'Whipping cream 250ml', badge: null },
            
            // Bumbu & Bahan Masakan
            { id: 49, name: 'Minyak Goreng Bimoli', price: 28000, category: 'bumbu', image: 'https://picsum.photos/seed/minyak-bimoli/300/200.jpg', description: 'Minyak goreng 2L', badge: null },
            { id: 50, name: 'Gula Pasir Gulaku', price: 15000, category: 'bumbu', image: 'https://picsum.photos/seed/gula/300/200.jpg', description: 'Gula pasir 1kg', badge: null },
            { id: 51, name: 'Garam Halus', price: 8000, category: 'bumbu', image: 'https://picsum.photos/seed/garam/300/200.jpg', description: 'Garam halus 500g', badge: null },
            { id: 52, name: 'Kecap Manis Bango', price: 18000, category: 'bumbu', image: 'https://picsum.photos/seed/bango/300/200.jpg', description: 'Kecap manis 620ml', badge: null },
            { id: 53, name: 'Saus Tomat ABC', price: 12000, category: 'bumbu', image: 'https://picsum.photos/seed/saus-tomat/300/200.jpg', description: 'Saus tomat 335ml', badge: null },
            { id: 54, name: 'Tepung Terigu Segitiga', price: 12000, category: 'bumbu', image: 'https://picsum.photos/seed/terigu/300/200.jpg', description: 'Tepung terigu 1kg', badge: null },
            { id: 55, name: 'Merica Bubuk', price: 15000, category: 'bumbu', image: 'https://picsum.photos/seed/merica/300/200.jpg', description: 'Merica bubuk 50g', badge: null },
            { id: 56, name: 'Penyedap Royco', price: 8000, category: 'bumbu', image: 'https://picsum.photos/seed/royco/300/200.jpg', description: 'Penyedap rasa ayam 230g', badge: null }
        ];

        // Kategori produk
        const categories = [
            { id: 'all', name: 'Semua Produk', icon: 'fas fa-th' },
            { id: 'buah', name: 'Buah Segar', icon: 'fas fa-apple-alt' },
            { id: 'sayur', name: 'Sayuran', icon: 'fas fa-carrot' },
            { id: 'daging', name: 'Daging & Seafood', icon: 'fas fa-fish' },
            { id: 'minuman', name: 'Minuman', icon: 'fas fa-glass-water' },
            { id: 'snack', name: 'Snack & Makanan', icon: 'fas fa-cookie' },
            { id: 'susu', name: 'Susu & Olahan', icon: 'fas fa-cheese' },
            { id: 'bumbu', name: 'Bumbu Masakan', icon: 'fas fa-pepper-hot' }
        ];

        // State aplikasi
        let cart = [];
        let currentFilter = 'all';
        let selectedPayment = 'transfer';
        let filteredProducts = [...products];

        // Inisialisasi
        document.addEventListener('DOMContentLoaded', function() {
            renderCategories();
            renderProducts('all');
            setupEventListeners();
            updateCartUI();
        });

        // Setup event listeners
        function setupEventListeners() {
            // Payment method selection
            document.querySelectorAll('.payment-method').forEach(method => {
                method.addEventListener('click', function() {
                    document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedPayment = this.dataset.payment;
                });
            });

            // Checkout form submission
            document.getElementById('checkout-form').addEventListener('submit', function(e) {
                e.preventDefault();
                processOrder();
            });

            // Search on enter key
            document.getElementById('search-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchProducts();
                }
            });
        }

        // Render kategori
        function renderCategories() {
            const categoriesContainer = document.getElementById('categories');
            categoriesContainer.innerHTML = '';
            
            categories.forEach(category => {
                const categoryCard = document.createElement('div');
                categoryCard.className = `category-card ${category.id === currentFilter ? 'active' : ''}`;
                categoryCard.onclick = () => filterProducts(category.id);
                categoryCard.innerHTML = `
                    <div class="category-icon">
                        <i class="${category.icon}"></i>
                    </div>
                    <div class="category-name">${category.name}</div>
                `;
                categoriesContainer.appendChild(categoryCard);
            });
        }

        // Render produk
        function renderProducts(category) {
            const productsContainer = document.getElementById('products-container');
            productsContainer.innerHTML = '';
            
            filteredProducts = category === 'all' 
                ? [...products]
                : products.filter(product => product.category === category);
            
            updateProductsCount();
            
            filteredProducts.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.innerHTML = `
                    ${product.badge ? `<span class="product-badge ${product.badge}">${product.badge === 'new' ? 'Baru' : 'Promo'}</span>` : ''}
                    <img src="${product.image}" alt="${product.name}" class="product-img">
                    <div class="product-info">
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-description">${product.description}</p>
                        <div class="product-footer">
                            <div class="product-price">
                                Rp ${product.price.toLocaleString('id-ID')}
                                ${product.badge === 'promo' ? `<span class="old-price">Rp ${Math.floor(product.price * 1.3).toLocaleString('id-ID')}</span>` : ''}
                            </div>
                            <button class="add-to-cart" onclick="addToCart(${product.id})">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                `;
                productsContainer.appendChild(productCard);
            });
        }

        // Filter produk
        function filterProducts(category) {
            currentFilter = category;
            
            // Update active category
            document.querySelectorAll('.category-card').forEach(card => {
                card.classList.remove('active');
            });
            event.currentTarget.classList.add('active');
            
            // Render filtered products
            renderProducts(category);
        }

        // Search produk
        function searchProducts() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            
            if (searchTerm === '') {
                renderProducts(currentFilter);
                return;
            }
            
            filteredProducts = products.filter(product => 
                product.name.toLowerCase().includes(searchTerm) ||
                product.description.toLowerCase().includes(searchTerm)
            );
            
            const productsContainer = document.getElementById('products-container');
            productsContainer.innerHTML = '';
            
            updateProductsCount();
            
            if (filteredProducts.length === 0) {
                productsContainer.innerHTML = `
                    <div style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                        <i class="fas fa-search" style="font-size: 3rem; color: var(--gray); margin-bottom: 1rem;"></i>
                        <h3>Produk tidak ditemukan</h3>
                        <p>Coba kata kunci lain atau lihat kategori lainnya</p>
                    </div>
                `;
                return;
            }
            
            filteredProducts.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.innerHTML = `
                    ${product.badge ? `<span class="product-badge ${product.badge}">${product.badge === 'new' ? 'Baru' : 'Promo'}</span>` : ''}
                    <img src="${product.image}" alt="${product.name}" class="product-img">
                    <div class="product-info">
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-description">${product.description}</p>
                        <div class="product-footer">
                            <div class="product-price">
                                Rp ${product.price.toLocaleString('id-ID')}
                                ${product.badge === 'promo' ? `<span class="old-price">Rp ${Math.floor(product.price * 1.3).toLocaleString('id-ID')}</span>` : ''}
                            </div>
                            <button class="add-to-cart" onclick="addToCart(${product.id})">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                `;
                productsContainer.appendChild(productCard);
            });
        }

        // Sort produk
        function sortProducts() {
            const sortValue = document.getElementById('sort-dropdown').value;
            
            switch(sortValue) {
                case 'name-asc':
                    filteredProducts.sort((a, b) => a.name.localeCompare(b.name));
                    break;
                case 'name-desc':
                    filteredProducts.sort((a, b) => b.name.localeCompare(a.name));
                    break;
                case 'price-asc':
                    filteredProducts.sort((a, b) => a.price - b.price);
                    break;
                case 'price-desc':
                    filteredProducts.sort((a, b) => b.price - a.price);
                    break;
                default:
                    filteredProducts = currentFilter === 'all' 
                        ? [...products]
                        : products.filter(product => product.category === currentFilter);
            }
            
            // Re-render products
            const productsContainer = document.getElementById('products-container');
            productsContainer.innerHTML = '';
            
            filteredProducts.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.innerHTML = `
                    ${product.badge ? `<span class="product-badge ${product.badge}">${product.badge === 'new' ? 'Baru' : 'Promo'}</span>` : ''}
                    <img src="${product.image}" alt="${product.name}" class="product-img">
                    <div class="product-info">
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-description">${product.description}</p>
                        <div class="product-footer">
                            <div class="product-price">
                                Rp ${product.price.toLocaleString('id-ID')}
                                ${product.badge === 'promo' ? `<span class="old-price">Rp ${Math.floor(product.price * 1.3).toLocaleString('id-ID')}</span>` : ''}
                            </div>
                            <button class="add-to-cart" onclick="addToCart(${product.id})">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                `;
                productsContainer.appendChild(productCard);
            });
        }

        // Update products count
        function updateProductsCount() {
            const productsCount = document.getElementById('products-count');
            productsCount.textContent = `Menampilkan ${filteredProducts.length} produk`;
        }

        // Scroll to products section
        function scrollToProducts() {
            document.getElementById('products-section').scrollIntoView({ behavior: 'smooth' });
        }

        // Tambah produk ke keranjang
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            
            // Show loading
            showLoading();
            
            setTimeout(() => {
                // Cek apakah produk sudah ada di keranjang
                const existingItem = cart.find(item => item.id === productId);
                
                if (existingItem) {
                    existingItem.quantity++;
                } else {
                    cart.push({
                        ...product,
                        quantity: 1
                    });
                }
                
                updateCartUI();
                showNotification(`${product.name} ditambahkan ke keranjang`, 'success');
                hideLoading();
            }, 500);
        }

        // Update UI keranjang
        function updateCartUI() {
            // Update cart count
            const cartCount = document.getElementById('cart-count');
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            cartCount.textContent = totalItems;
            
            // Update cart content
            renderCartItems();
        }

        // Render item di keranjang
        function renderCartItems() {
            const cartContent = document.getElementById('cart-content');
            
            if (cart.length === 0) {
                cartContent.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <h2>Keranjang Belanja Kosong</h2>
                        <p>Belum ada produk di keranjang Anda</p>
                        <button class="btn-hero btn-primary" onclick="showPage('products-page')" style="margin-top: 1rem;">
                            <i class="fas fa-arrow-left"></i> Lanjut Belanja
                        </button>
                    </div>
                `;
                return;
            }
            
            let cartHTML = '<div class="cart-items">';
            
            cart.forEach(item => {
                cartHTML += `
                    <div class="cart-item">
                        <img src="${item.image}" alt="${item.name}" class="cart-item-img">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</div>
                        </div>
                        <div class="cart-item-quantity">
                            <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                            <span class="quantity-display">${item.quantity}</span>
                            <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                        </div>
                        <button class="cart-item-remove" onclick="removeFromCart(${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
            });
            
            cartHTML += '</div>';
            
            // Add cart summary
            const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            const tax = subtotal * 0.1; // 10% tax
            const shipping = 15000; // Flat shipping fee
            const total = subtotal + tax + shipping;
            
            cartHTML += `
                <div class="cart-summary">
                    <h3 class="summary-title">Ringkasan Belanja</h3>
                    <div class="summary-row">
                        <span>Subtotal (${cart.reduce((total, item) => total + item.quantity, 0)} barang):</span>
                        <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="summary-row">
                        <span>Pajak (10%):</span>
                        <span>Rp ${tax.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="summary-row">
                        <span>Biaya Pengiriman:</span>
                        <span>Rp ${shipping.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total Pembayaran:</span>
                        <span>Rp ${total.toLocaleString('id-ID')}</span>
                    </div>
                    <button class="checkout-btn" onclick="showPage('checkout-page')">
                        <i class="fas fa-credit-card"></i> Proses Checkout
                    </button>
                </div>
            `;
            
            cartContent.innerHTML = cartHTML;
        }

        // Update quantity item di keranjang
        function updateQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);
            
            if (item) {
                item.quantity += change;
                
                if (item.quantity <= 0) {
                    removeFromCart(productId);
                } else {
                    updateCartUI();
                }
            }
        }

        // Hapus item dari keranjang
        function removeFromCart(productId) {
            const item = cart.find(item => item.id === productId);
            cart = cart.filter(item => item.id !== productId);
            updateCartUI();
            showNotification(`${item.name} dihapus dari keranjang`, 'info');
        }

        // Tampilkan halaman
        function showPage(pageId) {
            // Hide all pages
            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active');
            });
            
            // Show selected page
            document.getElementById(pageId).classList.add('active');
            
            // Update order summary when showing checkout page
            if (pageId === 'checkout-page') {
                updateOrderSummary();
            }
        }

        // Update ringkasan pesanan di halaman checkout
        function updateOrderSummary() {
            const orderSummaryContent = document.getElementById('order-summary-content');
            
            if (cart.length === 0) {
                orderSummaryContent.innerHTML = '<p>Keranjang belanja kosong</p>';
                return;
            }
            
            let summaryHTML = '';
            let subtotal = 0;
            
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                
                summaryHTML += `
                    <div class="summary-row">
                        <span>${item.name} x${item.quantity}</span>
                        <span>Rp ${itemTotal.toLocaleString('id-ID')}</span>
                    </div>
                `;
            });
            
            const tax = subtotal * 0.1; // 10% tax
            const shipping = 15000; // Flat shipping fee
            const total = subtotal + tax + shipping;
            
            summaryHTML += `
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                </div>
                <div class="summary-row">
                    <span>Pajak (10%):</span>
                    <span>Rp ${tax.toLocaleString('id-ID')}</span>
                </div>
                <div class="summary-row">
                    <span>Biaya Pengiriman:</span>
                    <span>Rp ${shipping.toLocaleString('id-ID')}</span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>Rp ${total.toLocaleString('id-ID')}</span>
                </div>
            `;
            
            orderSummaryContent.innerHTML = summaryHTML;
        }

        // Proses pesanan
        function processOrder() {
            // Show loading
            showLoading();
            
            setTimeout(() => {
                // Generate random order number
                const orderNumber = '#FLX-' + Math.floor(Math.random() * 100000);
                document.getElementById('order-number').textContent = orderNumber;
                
                // Update payment method display
                const paymentMethods = {
                    'transfer': 'Transfer Bank',
                    'ewallet': 'E-Wallet',
                    'cod': 'Bayar di Tempat (COD)'
                };
                document.getElementById('payment-method').textContent = paymentMethods[selectedPayment];
                
                // Show success page
                showPage('success-page');
                
                // Reset cart
                cart = [];
                updateCartUI();
                
                // Hide loading
                hideLoading();
                
                // Show notification
                showNotification('Pesanan berhasil diproses!', 'success');
            }, 2000);
        }

        // Reset dan lanjut belanja
        function resetAndContinue() {
            // Reset form
            document.getElementById('checkout-form').reset();
            
            // Show products page
            showPage('products-page');
        }

        // Tampilkan notifikasi
        function showNotification(message, type) {
            const notification = document.getElementById('notification');
            const notificationMessage = document.getElementById('notification-message');
            const notificationIcon = notification.querySelector('i');
            
            // Set message
            notificationMessage.textContent = message;
            
            // Set icon and class based on type
            notification.className = 'notification ' + type;
            if (type === 'success') {
                notificationIcon.className = 'fas fa-check-circle';
            } else if (type === 'error') {
                notificationIcon.className = 'fas fa-exclamation-circle';
            } else if (type === 'info') {
                notificationIcon.className = 'fas fa-info-circle';
            }
            
            // Show notification
            notification.classList.add('show');
            
            // Hide after 3 seconds
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Show loading
        function showLoading() {
            document.getElementById('loading').classList.add('show');
        }

        // Hide loading
        function hideLoading() {
            document.getElementById('loading').classList.remove('show');
        }
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\laravel\resources\views/home.blade.php ENDPATH**/ ?>