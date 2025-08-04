<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tina's Delights - Fast Food Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #e74c3c;
            --secondary: #f39c12;
            --dark: #2c3e50;
            --light: rgba(236, 240, 241, 0.8);
            --glass: rgba(255, 255, 255, 0.2);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(-45deg, #f5f5f5, #f0f0f0, #f9f9f9, #f5f5f5);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: #333;
            overflow-x: hidden;
            position: relative;
            min-height: 100vh;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        header {
            background-color: var(--primary);
            color: white;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            position: relative;
            z-index: 10;
        }
        
        .logo {
            font-size: clamp(1.8rem, 5vw, 2.2rem);
            font-weight: bold;
            margin-bottom: 0.5rem;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
        }
        
        .address {
            font-style: italic;
            margin-bottom: 0.5rem;
            opacity: 0.9;
            font-size: clamp(0.9rem, 3vw, 1rem);
        }
        
        nav {
            background-color: var(--dark);
            padding: 0.8rem;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        nav ul {
            display: flex;
            justify-content: center;
            list-style: none;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        nav li {
            margin: 0 0.5rem;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: clamp(0.9rem, 3vw, 1.1rem);
            transition: all 0.3s;
            padding: 0.3rem 0;
            position: relative;
            white-space: nowrap;
        }
        
        nav a:hover {
            color: var(--secondary);
        }
        
        nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--secondary);
            transition: width 0.3s;
        }
        
        nav a:hover::after {
            width: 100%;
        }
        
        .container {
            max-width: 1200px;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            width: 100%;
        }
        
        .menu-image-container {
            text-align: center;
            margin: 2rem 0;
        }
        
        .menu-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid rgba(0,0,0,0.1);
        }
        
        .menu-section {
            margin-bottom: 3rem;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--dark);
            position: relative;
            font-size: clamp(1.5rem, 5vw, 2rem);
        }
        
        .section-title::after {
            content: '';
            display: block;
            width: 120px;
            height: 4px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            margin: 0.8rem auto;
            border-radius: 2px;
        }
        
        .menu-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(300px, 100%), 1fr));
            gap: 1.5rem;
        }
        
        .menu-item {
            background: var(--glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 200px;
        }
        
        .menu-item:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 14px 28px rgba(0,0,0,0.12), 0 10px 10px rgba(0,0,0,0.08);
        }
        
        .menu-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        
        .item-details {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .item-name {
            font-size: clamp(1.1rem, 3vw, 1.3rem);
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }
        
        .item-price {
            color: var(--primary);
            font-weight: bold;
            font-size: clamp(1rem, 3vw, 1.2rem);
            margin-bottom: 1rem;
        }
        
        .add-to-cart {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0.7rem 1.2rem;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
            font-size: clamp(0.9rem, 3vw, 1rem);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            margin-top: auto;
        }
        
        .add-to-cart:hover {
            background-color: #c0392b;
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(231, 76, 60, 0.3);
        }
        
        .add-to-cart:active {
            transform: translateY(1px);
        }
        
        .add-to-cart:after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }
        
        .add-to-cart:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }
        
        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }
        
        .order-section {
            background: var(--glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: clamp(1.5rem, 3vw, 2.5rem);
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }
        
        .order-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: var(--dark);
            font-size: clamp(0.9rem, 3vw, 1rem);
        }
        
        input, select, textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: clamp(0.9rem, 3vw, 1rem);
            transition: all 0.3s;
            background: rgba(255,255,255,0.8);
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(231, 76, 60, 0.2);
        }
        
        .delivery-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(200px, 100%), 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .delivery-option {
            background-color: rgba(255,255,255,0.7);
            padding: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        .delivery-option:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .delivery-option.selected {
            border-color: var(--primary);
            background-color: rgba(231, 76, 60, 0.1);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.1);
        }
        
        .delivery-option input {
            display: none;
        }
        
        .delivery-option div strong {
            font-size: clamp(0.9rem, 3vw, 1rem);
        }
        
        .delivery-option div p {
            font-size: clamp(0.8rem, 3vw, 0.9rem);
            margin-top: 0.3rem;
        }
        
        .payment-options {
            margin-top: 1.2rem;
        }
        
        .payment-method {
            margin-bottom: 0.7rem;
            display: flex;
            align-items: center;
        }
        
        .payment-method input {
            width: auto;
            margin-right: 0.7rem;
        }
        
        .payment-method label {
            margin-bottom: 0;
            font-weight: normal;
        }
        
        .bank-details {
            background-color: #f8f9fa;
            border-left: 4px solid var(--primary);
            padding: 1rem;
            margin: 1rem 0;
            display: none;
            font-size: clamp(0.8rem, 3vw, 0.9rem);
        }
        
        .bank-details p {
            margin: 0.5rem 0;
        }
        
        .bank-details strong {
            color: var(--dark);
        }
        
        .bank-details a {
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
        }
        
        .bank-details a:hover {
            text-decoration: underline;
        }
        
        .cart-summary {
            background-color: rgba(255,255,255,0.7);
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 2rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        .cart-summary h3 {
            margin-bottom: 1.2rem;
            color: var(--dark);
            font-size: clamp(1.1rem, 3vw, 1.3rem);
            border-bottom: 1px solid #eee;
            padding-bottom: 0.5rem;
        }
        
        .cart-items {
            margin-bottom: 1.2rem;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.7rem;
            padding-bottom: 0.7rem;
            border-bottom: 1px solid #eee;
            font-size: clamp(0.9rem, 3vw, 1rem);
        }
        
        .cart-total {
            font-weight: bold;
            font-size: clamp(1rem, 3vw, 1.2rem);
            text-align: right;
            margin-top: 0.8rem;
        }
        
        .submit-order {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 1rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: clamp(1rem, 3vw, 1.1rem);
            font-weight: bold;
            width: 100%;
            margin-top: 1.2rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .submit-order:hover {
            background-color: #c0392b;
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(231, 76, 60, 0.3);
        }
        
        .submit-order:active {
            transform: translateY(1px);
        }
        
        .loader {
            display: none;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top: 3px solid white;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .contact-section {
            background: var(--glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: clamp(1.5rem, 3vw, 2.5rem);
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }
        
        .contact-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(250px, 100%), 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .contact-info h3 {
            margin-bottom: 1.2rem;
            color: var(--dark);
            font-size: clamp(1.1rem, 3vw, 1.3rem);
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .contact-info h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--primary);
        }
        
        .contact-method {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .contact-icon {
            margin-right: 1rem;
            color: var(--primary);
            font-size: clamp(1.2rem, 3vw, 1.5rem);
            width: 30px;
            text-align: center;
            flex-shrink: 0;
        }
        
        .contact-method a {
            color: var(--dark);
            text-decoration: none;
            transition: all 0.3s;
            font-size: clamp(0.9rem, 3vw, 1rem);
        }
        
        .contact-method a:hover {
            color: var(--primary);
            text-decoration: underline;
        }
        
        .contact-method div {
            flex-grow: 1;
        }
        
        /* Technical Support Section */
        .tech-support {
            margin-top: 3rem;
            background: rgba(255,255,255,0.7);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .tech-support h3 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: var(--dark);
        }
        
        .tech-support p.subtitle {
            text-align: center;
            margin-bottom: 1.5rem;
            font-style: italic;
        }
        
        .developer-profile {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            align-items: center;
            justify-content: center;
        }
        
        .developer-image {
            flex: 0 0 150px;
            text-align: center;
        }
        
        .developer-image img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
        }
        
        .developer-info {
            flex: 1;
            min-width: 250px;
        }
        
        .developer-info h4 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .developer-info p.title {
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        footer {
            background-color: var(--dark);
            color: white;
            text-align: center;
            padding: 2rem 1rem;
            margin-top: 3rem;
        }
        
        .footer-logo {
            font-size: clamp(1.5rem, 5vw, 2rem);
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            margin: 1.2rem 0;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .social-link {
            color: white;
            font-size: clamp(1.3rem, 3vw, 1.8rem);
            transition: all 0.3s;
            position: relative;
        }
        
        .social-link:hover {
            color: var(--secondary);
            transform: translateY(-3px);
            text-shadow: 0 0 10px var(--secondary), 0 0 20px var(--secondary);
        }
        
        .copyright {
            opacity: 0.8;
            font-size: clamp(0.8rem, 3vw, 0.9rem);
        }
        
        /* Map styles */
        .map-container {
            margin-top: 15px;
            display: none;
        }
        
        .map-iframe {
            width: 100%;
            height: 300px;
            border: 0;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
                margin: 1.5rem auto;
            }
            
            .menu-section, .order-section, .contact-section {
                margin-bottom: 2rem;
            }
            
            .section-title {
                margin-bottom: 1.5rem;
            }
            
            nav ul {
                gap: 0.3rem;
            }
            
            nav li {
                margin: 0 0.3rem;
            }
        }
        
        @media (max-width: 480px) {
            .delivery-options {
                grid-template-columns: 1fr;
            }
            
            .contact-info {
                grid-template-columns: 1fr;
            }
            
            .menu-item img {
                height: 150px;
            }
            
            .item-details {
                padding: 1rem;
            }
            
            .map-iframe {
                height: 250px;
            }
            
            .developer-profile {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">TINA'S DELIGHTS</div>
        <div class="address">47 Temple Road, Felixton, Empangeni, KZN</div>
    </header>
    
    <nav>
        <ul>
            <li><a href="#menu">Menu</a></li>
            <li><a href="#order">Order Online</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="menu-image-container">
            <img src="Tina.jpg" alt="Tina's Delights Menu" class="menu-image">
        </div>
       
        <section id="menu" class="menu-section">
            <h2 class="section-title">Order Now</h2>
            
            <div class="menu-items">
                <div class="menu-item">
                    <img src="smallfries.jpg" alt="Small Fries">
                    <div class="item-details">
                        <div class="item-name">Small Fries</div>
                        <div class="item-price">R20</div>
                        <button class="add-to-cart" data-name="Small Fries" data-price="20">Add to Order</button>
                    </div>
                </div>
                
                <div class="menu-item">
                    <img src="largefries.jpg" alt="Large Fries">
                    <div class="item-details">
                        <div class="item-name">Large Fries</div>
                        <div class="item-price">R30</div>
                        <button class="add-to-cart" data-name="Large Fries" data-price="30">Add to Order</button>
                    </div>
                </div>
                
                <div class="menu-item">
                    <img src="friespatty.jpg" alt="Fries + Burger">
                    <div class="item-details">
                        <div class="item-name">Fries + Burger</div>
                        <div class="item-price">R35</div>
                        <button class="add-to-cart" data-name="Fries + Burger" data-price="35">Add to Order</button>
                    </div>
                </div>
                
                <div class="menu-item">
                    <img src="friesfish.jpg" alt="Fries + Fish">
                    <div class="item-details">
                        <div class="item-name">Fries + Fish</div>
                        <div class="item-price">R60</div>
                        <button class="add-to-cart" data-name="Fries + Fish" data-price="60">Add to Order</button>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="order" class="order-section">
            <h2 class="section-title">Place Your Order</h2>
            <form class="order-form" id="orderForm">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                
                <div class="form-group">
                    <label>Delivery Method</label>
                    <div class="delivery-options">
                        <label class="delivery-option">
                            <input type="radio" name="delivery" value="delivery-local" data-fee="10" required>
                            <div>
                                <strong>Delivery (Felixton)</strong>
                                <p>R10 delivery fee</p>
                            </div>
                        </label>
                        
                        <label class="delivery-option">
                            <input type="radio" name="delivery" value="delivery-other" data-fee="30">
                            <div>
                                <strong>Delivery (Outside Felixton)</strong>
                                <p>R30 delivery fee</p>
                            </div>
                        </label>
                        
                        <label class="delivery-option">
                            <input type="radio" name="delivery" value="collection" data-fee="0">
                            <div>
                                <strong>Collection</strong>
                                <p>47 Temple Rd, Felixton</p>
                            </div>
                        </label>
                    </div>
                    <div id="collectionMapContainer" class="map-container">
                        <iframe class="map-iframe" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3448.0000000000005!2d31.887398!3d-28.832738!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjjCsDQ5JzU3LjgiUyAzMcKwNTMnMTQuNiJF!5e0!3m2!1sen!2sus!4v1712345678901!5m2!1sen!2sus" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                
                <div class="form-group" id="addressGroup" style="display: none;">
                    <label for="address">Delivery Address</label>
                    <textarea id="address" name="address" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Payment Method</label>
                    <div class="payment-options">
                        <div class="payment-method">
                            <input type="radio" id="cash" name="payment" value="cash" required checked>
                            <label for="cash">Cash on Delivery/Collection</label>
                        </div>
                        <div class="payment-method">
                            <input type="radio" id="card" name="payment" value="card">
                            <label for="card">EFT/Card Payment</label>
                        </div>
                    </div>
                    
                    <div id="bankDetails" class="bank-details">
                        <p><strong>Capitec Bank Details:</strong></p>
                        <p>Account Holder: Tina's Delights</p>
                        <p>Linked number: +27 73 098 2888</p>
                        <p><strong>IMPORTANT:</strong> Please send proof of payment via WhatsApp to: <a href="https://wa.me/27732331616">073 233 1616</a></p>
                        <p>Your order will only be processed once payment is confirmed.</p>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="notes">Special Instructions</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Any allergies or special requests?"></textarea>
                </div>
                
                <div class="cart-summary">
                    <h3>Your Order</h3>
                    <div class="cart-items" id="cartItems">
                        <p>No items added yet</p>
                    </div>
                    <div class="cart-total">
                        <span>Subtotal: R</span><span id="subtotal">0.00</span>
                    </div>
                    <div class="cart-total">
                        <span>Delivery Fee: R</span><span id="deliveryFee">0.00</span>
                    </div>
                    <div class="cart-total" style="font-size: 1.3rem; margin-top: 1.5rem;">
                        <span>Total: R</span><span id="total">0.00</span>
                    </div>
                </div>
                
                <button type="submit" class="submit-order">
                    <span>Place Order</span>
                    <div class="loader" style="display: none;"></div>
                </button>
            </form>
        </section>
        
        <section id="contact" class="contact-section">
            <h2 class="section-title">Contact Us</h2>
            <div class="contact-info">
                <div>
                    <h3>Visit Us</h3>
                    <div class="contact-method">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>47 Temple Road, Felixton, Empangeni, KZN</div>
                    </div>
                    <div class="contact-method">
                        <div class="contact-icon"><i class="fas fa-clock"></i></div>
                        <div>Monday-Saturday: 9am - 8pm<br>Sunday: 10am - 6pm</div>
                    </div>
                </div>
                
                <div>
                    <h3>Call Us</h3>
                    <div class="contact-method">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <div>+27 73 233 1616</div>
                    </div>
                    <div class="contact-method">
                        <div class="contact-icon"><i class="fab fa-whatsapp"></i></div>
                        <div><a href="https://wa.me/27732331616">WhatsApp: +27 73 233 1616</a></div>
                    </div>
                </div>
                
                <div>
                    <h3>Connect With Us</h3>
                    <div class="contact-method">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div><a href="mailto:tinaonwukai@gmail.com">tinaonwukai@gmail.com</a></div>
                    </div>
                    <div class="contact-method">
                        <div class="contact-icon"><i class="fab fa-tiktok"></i></div>
                        <div><a href="https://www.tiktok.com/@tinas_delights?_t=ZS-8yYikzn3PaK&_r=1" target="_blank">@tinas_delights</a></div>
                    </div>
                    <div class="contact-method">
                        <div class="contact-icon"><i class="fab fa-whatsapp"></i></div>
                        <div><a href="https://whatsapp.com/channel/0029Vb6WBYiCxoAmxXqRvP1W" target="_blank">WhatsApp Channel</a></div>
                    </div>
                </div>
            </div>

            <!-- Technical Support Section -->
            <div class="tech-support">
                <h3>Technical Support & Development</h3>
                <p class="subtitle">For website issues or development inquiries</p>
                
                <div class="developer-profile">
                    <div class="developer-image">
                        <img src="Mnqobi.jpg" alt="Mnqobi Zondi">
                    </div>
                    
                    <div class="developer-info">
                        <h4>Mnqobi Zondi</h4>
                        <p class="title">Full Stack Developer</p>
                        <p>Website Development & Maintenance</p>
                        
                        <div class="contact-method">
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div><a href="tel:+27787572258">(+27) 78 757 2258</a></div>
                        </div>
                        
                        <div class="contact-method">
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div><a href="mailto:mnqobiezondie03@gmail.com">mnqobiezondie03@gmail.com</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    
    <footer>
        <div class="footer-logo">TINA'S DELIGHTS</div>
        <div class="social-links">
            <a href="https://www.tiktok.com/@tinas_delights?_t=ZS-8yYikzn3PaK&_r=1" class="social-link" target="_blank"><i class="fab fa-tiktok"></i></a>
            <a href="https://wa.me/27732331616" class="social-link" target="_blank"><i class="fab fa-whatsapp"></i></a>
            <a href="https://whatsapp.com/channel/0029Vb6WBYiCxoAmxXqRvP1W" class="social-link" target="_blank"><i class="fab fa-whatsapp"></i></a>
        </div>
        <p class="copyright">&copy; 2024 Tina's Delights. All rights reserved.</p>
    </footer>
    
    <script>
        // Cart functionality
        let cart = [];
        let deliveryFee = 0;
        
        // Add to cart buttons
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const name = this.getAttribute('data-name');
                const price = parseFloat(this.getAttribute('data-price'));
                
                // Check if item already in cart
                const existingItem = cart.find(item => item.name === name);
                
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({
                        name: name,
                        price: price,
                        quantity: 1
                    });
                }
                
                // Button animation
                this.classList.add('active');
                setTimeout(() => {
                    this.classList.remove('active');
                }, 300);
                
                updateCart();
            });
        });
        
        // Delivery method selection
        document.querySelectorAll('input[name="delivery"]').forEach(radio => {
            radio.addEventListener('change', function() {
                deliveryFee = parseFloat(this.getAttribute('data-fee'));
                
                // Show/hide address field and map
                const addressGroup = document.getElementById('addressGroup');
                const mapContainer = document.getElementById('collectionMapContainer');
                
                if (this.value.includes('delivery')) {
                    addressGroup.style.display = 'block';
                    mapContainer.style.display = 'none';
                } else if (this.value === 'collection') {
                    addressGroup.style.display = 'none';
                    mapContainer.style.display = 'block';
                } else {
                    addressGroup.style.display = 'none';
                    mapContainer.style.display = 'none';
                }
                
                updateCart();
            });
        });
        
        // Payment method selection
        document.querySelectorAll('input[name="payment"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const bankDetails = document.getElementById('bankDetails');
                if (this.value === 'card') {
                    bankDetails.style.display = 'block';
                } else {
                    bankDetails.style.display = 'none';
                }
            });
        });
        
        // Update cart display
        function updateCart() {
            const cartItemsElement = document.getElementById('cartItems');
            const subtotalElement = document.getElementById('subtotal');
            const deliveryFeeElement = document.getElementById('deliveryFee');
            const totalElement = document.getElementById('total');
            
            if (cart.length === 0) {
                cartItemsElement.innerHTML = '<p>No items added yet</p>';
                subtotalElement.textContent = '0.00';
                deliveryFeeElement.textContent = '0.00';
                totalElement.textContent = '0.00';
                return;
            }
            
            let subtotal = 0;
            let cartHTML = '';
            
            cart.forEach(item => {
                subtotal += item.price * item.quantity;
                cartHTML += `
                    <div class="cart-item">
                        <span>${item.name} x${item.quantity}</span>
                        <span>R${(item.price * item.quantity).toFixed(2)}</span>
                    </div>
                `;
            });
            
            cartItemsElement.innerHTML = cartHTML;
            subtotalElement.textContent = subtotal.toFixed(2);
            deliveryFeeElement.textContent = deliveryFee.toFixed(2);
            totalElement.textContent = (subtotal + deliveryFee).toFixed(2);
        }
        
        // Form submission
   // Form submission
document.getElementById('orderForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    if (cart.length === 0) {
        alert('Please add items to your order first.');
        return;
    }

    // Show loader
    const submitBtn = this.querySelector('.submit-order');
    const btnText = submitBtn.querySelector('span');
    const loader = submitBtn.querySelector('.loader');
    
    submitBtn.disabled = true;
    btnText.textContent = 'Processing...';
    loader.style.display = 'block';

    try {
        // Collect form data
        const formData = new FormData(this);
        const orderData = {
            customer: {
                name: formData.get('name').trim(),
                phone: formData.get('phone').trim(),
                address: formData.get('address') ? formData.get('address').trim() : 'Collection',
                notes: formData.get('notes') ? formData.get('notes').trim() : ''
            },
            delivery: {
                method: formData.get('delivery'),
                fee: deliveryFee
            },
            payment: formData.get('payment'),
            items: cart,
            subtotal: parseFloat(document.getElementById('subtotal').textContent),
            total: parseFloat(document.getElementById('total').textContent)
        };

        // Validate required fields
        if (!orderData.customer.name || !orderData.customer.phone) {
            throw new Error('Name and phone number are required');
        }

        // Send to server
        const response = await fetch('save_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(orderData)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.error || 'Failed to process order');
        }

        // Show success message
        let successMessage = `Thank you for your order, ${orderData.customer.name}!\n\n`;
        successMessage += `Order #${data.order_id}\n`;
        successMessage += `Total: R${orderData.total.toFixed(2)}\n\n`;
        
        if (orderData.payment === 'card' && data.payment_instructions) {
            successMessage += `Please make payment to:\n`;
            successMessage += `Bank: ${data.payment_instructions.bank}\n`;
            successMessage += `Account: ${data.payment_instructions.account_name}\n`;
            successMessage += `Linked number: ${data.payment_instructions.linked_number}\n\n`;
            successMessage += `Send proof of payment via WhatsApp to: ${data.payment_instructions.whatsapp_number}`;
        } else {
            successMessage += `Please have cash ready for ${orderData.delivery.method === 'collection' ? 'collection' : 'delivery'}.`;
        }
        
        successMessage += `\n\nWe'll contact you shortly to confirm.`;
        
        alert(successMessage);
        
        // Reset form
        this.reset();
        cart = [];
        deliveryFee = 0;
        updateCart();
        document.getElementById('addressGroup').style.display = 'none';
        document.getElementById('bankDetails').style.display = 'none';
        document.getElementById('collectionMapContainer').style.display = 'none';
        document.querySelector('input[name="delivery"][value="delivery-local"]').checked = true;
        document.querySelector('input[name="payment"][value="cash"]').checked = true;

    } catch (error) {
        console.error('Error:', error);
        alert(`Order submission failed: ${error.message}\n\nPlease try again or contact us at 073 233 1616.`);
    } finally {
        submitBtn.disabled = false;
        btnText.textContent = 'Place Order';
        loader.style.display = 'none';
    }
});
        
        // Initialize the map container when the page loads
        window.addEventListener('load', function() {
            // Check if the collection option is selected by default
            const collectionRadio = document.querySelector('input[name="delivery"][value="collection"]');
            if (collectionRadio && collectionRadio.checked) {
                const mapContainer = document.getElementById('collectionMapContainer');
                if (mapContainer) {
                    mapContainer.style.display = 'block';
                }
            }
        });
    </script>
</body>
</html>