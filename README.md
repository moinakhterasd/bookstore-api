# 📚 Bookstore RESTful API

A professional and clean RESTful API built with Laravel 12 for managing a bookstore. This project supports CRUD operations for books, user authentication, and book-user associations.

## 🚀 Features

- **Full Book CRUD**: Create, Read, Update, and Delete books.
- **User Authentication**: Secure Register, Login, and Logout using Laravel Sanctum.
- **Search System**: Search books by title.
- **Data Persistence**: MySQL database integration.
- **RESTful Standards**: Standardized JSON responses and HTTP status codes.

## 🛠 Tech Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Database**: MySQL
- **Auth**: Laravel Sanctum (Token-based)
- **Tools**: Postman (Testing), Git/GitHub (Version Control)

## 🔧 Installation & Setup

1. **Clone the project**
   ```bash
   git clone <your-repo-link>
   cd bookstore-api
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure Environment**
   - Copy `.env.example` to `.env`
   - Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`
   - Run: `php artisan key:generate`

4. **Run Migrations**
   ```bash
   php artisan migrate
   ```

5. **Start Server**
   ```bash
   php artisan serve
   ```

---

## 📌 API Endpoints

### 🔓 Public Endpoints
No authentication required.

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/register` | Register a new user |
| `POST` | `/api/login` | Login and receive a Bearer Token |
| `GET` | `/api/books` | Get list of all books |
| `GET` | `/api/books/{id}` | Get details of a single book |
| `GET` | `/api/search-book/{title}` | Search books by title |

### 🔒 Protected Endpoints
Requires Header: `Authorization: Bearer <your_token>`

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/books` | Add a new book |
| `PUT` | `/api/books/{id}` | Update book details |
| `DELETE` | `/api/books/{id}` | Remove a book |
| `GET` | `/api/profile` | View authenticated user profile |
| `POST` | `/api/logout` | Revoke current token |

---

## 📝 Sample JSON Inputs

### Add/Update Book
**Endpoint**: `POST /api/books` or `PUT /api/books/{id}`
```json
{
    "title": "Atomic Habits",
    "author": "James Clear",
    "price": 25,
    "isbn": "978-0735211292",
    "publishedDate": "2018-10-16"
}
```

### Register User
**Endpoint**: `POST /api/register`
```json
{
    "name": "Moin Khan",
    "email": "moin@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

## 📄 License
This project is open-source and available under the MIT License.
