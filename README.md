# Finance API – Laravel 12 + Passport 12

A secure financial transaction API built with **Laravel 12** and **Laravel Passport 12**, following PSR-12 coding standards, service-layer architecture, and strict authentication & authorization rules.

This project fully implements the required specification:

- Secure OAuth2 authentication with Laravel Passport
- Multi-account support per user
- Transaction engine (deposit, withdrawal)
- Overdraft protection
- Per-user authorization (users cannot access others' accounts/transactions)
- Clean architecture (Form Requests, Services, DTOs, API Resources)
- Comprehensive Feature Test Suite

---

# 🚀 Quick Start

## 1. Clone the repository

```bash
git clone https://github.com/PeterNHub/finance-api.git
cd finance-api
````

---

## 2. Install dependencies

```bash
composer install
```

---

## 3. Environment setup

Copy `.env.example`:

```bash
cp .env.example .env
```

Update DB credentials:

```.env
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_DATABASE=finance_api
DB_USERNAME=finance_api
DB_PASSWORD=StrongPass123!
```

Generate app key:

```bash
php artisan key:generate
```

---

# 🗄 Database Setup

## 4. Create the databases

### Main DB:

```sql
CREATE DATABASE finance_api;
```

---

## 5. Migrate the main database

```bash
php artisan migrate
```

---

# 🔐 Passport Setup

## 6. Install Passport and generate OAuth clients

```bash
php artisan passport:install
```

This creates:

* **Personal Access Client**
* **Password Grant Client** (used for `/oauth/token` login)

---

## 7. Enable Password Grant (Passport 12 requires manual enabling)

In `app/Providers/AppServiceProvider.php`:

```php
public function boot(): void
{
    Passport::enablePasswordGrant();
}
```

Then clear caches:

```bash
php artisan optimize:clear
```

---

# ▶️ Running the API

```bash
php artisan serve
```

Your API is now available at:

```
http://127.0.0.1:8000
```

---

# 🔑 Authentication Flow (OAuth2 Password Grant)

### 1. Register a user

```bash
curl -X POST http://127.0.0.1:8000/api/register \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
        "name": "Peter",
        "email": "peter@example.com",
        "password": "password123",
        "password_confirmation": "password123"
      }'
```

---

### 2. Login using the OAuth password grant

```bash
curl -X POST http://127.0.0.1:8000/oauth/token \
  -d "grant_type=password" \
  -d "client_id=2" \
  -d "client_secret=<your-secret>" \
  -d "username=peter@example.com" \
  -d "password=password123" \
  -d "scope=*"
```

Response contains:

* `access_token`
* `refresh_token`
* Token expiry

Use the `access_token` in:

```
Authorization: Bearer <token>
```

---

# 📘 API Endpoints

## 🔐 Authentication

| Method | Endpoint      | Description                            |
| ------ | ------------- | -------------------------------------- |
| POST   | /api/register | Register user + returns passport token |
| POST   | /oauth/token  | Login via OAuth (password grant)       |

---

## 🏦 Accounts

| Method | Endpoint           | Description                            |
| ------ | ------------------ | -------------------------------------- |
| POST   | /api/accounts      | Create an account                      |
| GET    | /api/accounts      | List authenticated user's accounts     |
| GET    | /api/accounts/{id} | View single account (403 if not owned) |

All account routes require:

```
Authorization: Bearer <token>
```

---

## 💰 Transactions

| Method | Endpoint                        | Description       |
| ------ | ------------------------------- | ----------------- |
| POST   | /api/accounts/{id}/transactions | Deposit/withdraw  |
| GET    | /api/accounts/{id}/transactions | Paginated history |

Rules:

* Deposit increases balance
* Withdrawal decreases balance
* Withdrawal **cannot exceed available balance** (returns 422)
* Users **cannot** access transaction history of accounts they don't own

---

# 🔒 Security & Authorization

### Implemented via:

* Laravel Policies
* `$this->authorize()` checks inside controllers
* Route-level `auth:api` middleware
* Strict owner-based access control

### Ensures:

* Users **only access their own accounts**
* Users **only access their own transactions**
* Users **cannot modify another user's balances**
* Invalid withdrawals return a **422 error**

---

# 🧱 Code Architecture

### ✔ PSR-12 Compliant

All classes follow PSR-12 standards.

### ✔ Form Requests

Encapsulated validation:

* `RegisterRequest`
* `StoreAccountRequest`
* `StoreTransactionRequest`

### ✔ Services

Core logic extracted into service classes:

* `TransactionService`
* `AccountService`

### ✔ DTOs

Used for transaction data passing:

* `TransactionData`

### ✔ Resources

Consistent JSON output format:

* `AccountResource`
* `TransactionResource`

### ✔ Policies

Authorization logic in:

* `AccountPolicy`
* `TransactionPolicy`

Controllers remain thin and clean.

---

# 🚨 Error Handling

The API uses:

* 422 for validation errors & over-withdrawal
* 403 for unauthorized access attempts
* 404 for accessing missing resources
* Standard Laravel JSON exception formatting

---

# 🧪 Testing

Run the complete test suite:

```bash
php artisan test
```

Test classes cover:

### ✔ Authentication

* User registration
* OAuth token acquisition

### ✔ Authorization

* User cannot access another user’s accounts
* User cannot access another user’s transactions

### ✔ Transactions

* Deposits increase balance
* Withdrawals decrease balance
* Overdraw attempts fail with 422
* Transaction integrity & correctness

---

# 📂 Project Structure

```
app/
  Http/
    Controllers/
    Requests/
    Resources/
  Models/
  Policies/
  Services/
  DataTransferObjects/

database/
  factories/
  migrations/

tests/
  Feature/
    AuthTest.php
    AccountTest.php
    TransactionTest.php
```

---

# 🏁 Conclusion

This project delivers:

* ✔ Secure OAuth2 authentication via Passport
* ✔ Correct authorization (policies + guards)
* ✔ Multi-account + transaction system
* ✔ Balance integrity, overdraw protection
* ✔ PSR-12 compliant, professional codebase
* ✔ High-quality automated tests
* ✔ Clear documentation

Fully satisfies all evaluation criteria for the original technical assignment.

---

# 🏁 Future Work (If we have more time)

---

✅ OpenAPI/Swagger documentation  
✅ Docker setup (`docker-compose.yml`)  
✅ Postman collection  
✅ Makefile developer shortcuts  
✅ Add more Unit/Integrity/Smoke tests