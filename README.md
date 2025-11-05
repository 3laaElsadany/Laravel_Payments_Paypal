# 💳 PayPal Payments Integration with Laravel

This project demonstrates how to integrate **PayPal Checkout** into a **Laravel** application .

---

## 🚀 Features

- Create and capture PayPal payment orders.
- Handle success and cancel callbacks.
- Store payment details in the database.
- front-end payment view.
- Uses Laravel session to track order data.

---

## ⚙️ Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/3laaElsadany/Laravel_Payments_Paypal.git
   cd Laravel_Payments_Paypal
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Copy the environment file**
   ```bash
   cp .env.example .env
   ```

4. **Set up your environment variables**
   ```env
   PAYPAL_MODE=sandbox
   PAYPAL_SANDBOX_CLIENT_ID=your_client_id_here
   PAYPAL_SANDBOX_CLIENT_SECRET=your_client_secret_here
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Serve the application**
   ```bash
   php artisan serve
   ```
