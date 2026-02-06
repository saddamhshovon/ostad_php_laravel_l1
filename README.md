# Repository & Service Pattern - Laravel 12

Welcome to the **Repository and Service Pattern** class! This repository contains comprehensive examples and practical implementations to help you learn these essential design patterns in Laravel.

- Repository Pattern implementation
- Service Layer architecture
- Dependency Injection
- Interface-based programming
- Environment-based configuration

## 🎓 Learning Resources

### 📖 Main Documentation

👉 **[REPOSITORY_SERVICE_PATTERN.md](REPOSITORY_SERVICE_PATTERN.md)** - Complete implementation guide with detailed explanations

### 📺 Video Tutorials

#### PHP Fundamentals

**[Best PHP Tutorial for Everyone (Beginner to Advance)](https://youtube.com/playlist?list=PLr3d3QYzkw2xabQRUpcZ_IBk9W50M9pe-&si=wpYY4kpf35JoDr_z)**

- Complete PHP basics for beginners
- Object-Oriented Programming concepts
- Essential foundation for Laravel development

#### Laravel In-Depth Concepts

**[Laravel Middleware - Complete Guide](https://youtu.be/C63AxM2y3pc?si=4JEmhLIOjRFU1Hsv)**

- Understanding middleware in Laravel
- Creating custom middleware
- Middleware groups and priorities

**Laravel Service Container & Service Providers**

- Deep dive into Laravel's [service container](https://youtu.be/VO6Sm3GbCUk?si=DKK3Xs8OMiwAft76)
- [Service providers](https://youtu.be/r4A_3f7KxbQ?si=BTf4FZxBFasHxSVO) and binding

### 📋 Coding Guidelines & Best Practices

#### Coding GuideLines

- **[PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)** - PHP coding style guide
- **[Spatie PHP & Laravel Guideline](https://spatie.be/guidelines/laravel-php)** - Provided by one of the prominent software company `Spatie`
- **[MindTwo PHP & Laravel Guideline](https://spatie.be/guidelines/laravel-php)**

#### Design Patterns

- **[Repository Pattern](https://designpatternsphp.readthedocs.io/en/latest/More/Repository/README.html)** - Detailed explanation
- **[Service Layer Pattern](https://martinfowler.com/eaaCatalog/serviceLayer.html)** - Martin Fowler's guide
- **[SOLID Principles](https://www.digitalocean.com/community/conceptual-articles/s-o-l-i-d-the-first-five-principles-of-object-oriented-design)** - Foundation of good OOP

## 📝 Student Assignment

### Task: Build a Book Management System

**Objective:** Implement Repository and Service patterns for a simple book management system.

**Time Estimate:** 2-3 hours

#### Requirements

Create a book management system with the following features:

1. **Book Model & Database**
    - Fields: `title`, `author`, `isbn`, `published_year`, `available_copies`, `total_copies`
    - Create migration, model, and factory

2. **Repository Layer**
    - Create `BookRepositoryInterface` with methods:
        - `all()` - Get all books
        - `find($id)` - Find book by ID
        - `findByIsbn($isbn)` - Find book by ISBN
        - `create($data)` - Create new book
        - `update($id, $data)` - Update book
        - `delete($id)` - Delete book
3. **Service Layer**
    - Create `BookServiceInterface` with methods:
        - `getAllBooks()` - Get all books
        - `getBookById($id)` - Get single book
        - `createBook($data)` - Create with validation
        - `updateBook($id, $data)` - Update with validation
        - `deleteBook($id)` - Delete book
        - `borrowBook($id)` - Decrease available copies (business logic)
        - `returnBook($id)` - Increase available copies (business logic)
        - `isAvailable($id)` - Check if book is available to borrow

4. **Business Rules (in Service Layer)**
    - `available_copies` cannot be negative
    - `available_copies` cannot exceed `total_copies`
    - `published_year` must be between 1800 and current year
    - ISBN must be unique
    - When borrowing: check if `available_copies > 0`
    - When returning: check if `available_copies < total_copies`

5. **Container Binding**
    - Register repository in `AppServiceProvider`
    - Register service in `AppServiceProvider`
    - Use dependency injection

6. **API Endpoints (Bonus)**
    - Create `BookController` with RESTful endpoints
    - POST `/api/books/{id}/borrow` - Borrow a book
    - POST `/api/books/{id}/return` - Return a book

#### Folder Structure

```
app/
├── Models/
│   └── Book.php
├── Repositories/
│   ├── Contracts/
│   │   └── BookRepositoryInterface.php
│   └── BookRepository.php
├── Services/
│   ├── Contracts/
│   │   └── BookServiceInterface.php
│   └── BookService.php
└── Providers/
    └── AppServiceProvider.php (update this)
```

#### Getting Started

```bash
# Create model with migration and factory
php artisan make:model Book -mf

# Create repository class
php artisan make:class Repositories/BookRepository

# Create service class
php artisan make:class Services/BookService
```

#### Tips for Success

1. **Start Simple**: Begin with the model and repository, then add service layer
2. **Follow the Example**: Look at the Product implementation as reference
3. **Business Logic**: Remember - repositories handle data, services handle business rules
4. **Use Interfaces**: Always create and implement interfaces for repositories and services
5. **Ask Questions**: If you're stuck, review the documentation or ask for help

#### Submission Checklist

- [ ] Book model with all required fields
- [ ] Migration file created
- [ ] Factory with realistic fake data
- [ ] BookRepositoryInterface created
- [ ] BookRepository implements interface
- [ ] BookServiceInterface created
- [ ] BookService implements interface with business logic
- [ ] Container bindings in AppServiceProvider
- [ ] Business rules properly implemented
- [ ] Code formatted with Pint

#### Evaluation Criteria

- **Correctness** (40%): Does it work as specified?
- **Code Quality** (30%): Clean, readable, follows patterns
- **Best Practices** (30%): Proper use of interfaces, DI, and patterns

## 🎯 Learning Objectives

By completing this course and assignment, you will:

- ✅ Understand the Repository pattern and when to use it
- ✅ Implement the Service Layer pattern for business logic
- ✅ Use interfaces for abstraction and flexibility
- ✅ Apply dependency injection in Laravel
- ✅ Structure Laravel applications professionally
- ✅ Follow Laravel and PHP best practices

## 🔍 Project Structure

```
app/
├── Http/Controllers/        # HTTP request handlers
├── Models/                  # Eloquent models
├── Repositories/
│   ├── Contracts/          # Repository interfaces
│   └── *Repository.php     # Repository implementations
├── Services/
│   ├── Contracts/          # Service interfaces
│   └── *Service.php        # Service implementations
└── Providers/
    └── AppServiceProvider.php  # Container bindings

database/
├── factories/              # Model factories for testing
├── migrations/             # Database migrations
└── seeders/               # Database seeders
```

## 💬 Getting Help

- Review the [REPOSITORY_SERVICE_PATTERN.md](REPOSITORY_SERVICE_PATTERN.md) documentation
- Check the Product implementation as a reference
- Watch the recommended video tutorials
- Ask during class
- Collaborate with classmates (but write your own code!)

## 🎉 Success Tips

1. **Read the Documentation**: Start with REPOSITORY_SERVICE_PATTERN.md
2. **Understand, Don't Copy**: Study the Product example, understand the patterns
3. **Small Steps**: Build one feature at a time
4. **Use Pint**: Keep your code clean and formatted
5. **Ask Questions**: No question is too small!

**Happy Coding! 🚀**
