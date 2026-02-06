# Repository and Service Pattern Implementation

This project demonstrates a comprehensive implementation of the Repository and Service design patterns in Laravel 12, featuring environment-based switching, dependency injection, and thorough test coverage.

## 📁 Project Structure

```
app/
├── Models/
│   └── Product.php                                    # Eloquent model
├── Repositories/
│   ├── Contracts/
│   │   └── ProductRepositoryInterface.php             # Repository contract
│   ├── ProductRepository.php                          # Production implementation
│   └── DevProductRepository.php                       # Development implementation
├── Services/
│   ├── Contracts/
│   │   └── ProductServiceInterface.php                # Service contract
│   ├── ProductService.php                             # Production implementation
│   └── DevProductService.php                          # Development implementation
├── Http/Controllers/
│   └── ProductController.php                          # API controller
└── Providers/
    └── AppServiceProvider.php                         # Container bindings

tests/
├── Unit/
│   └── ProductRepositoryTest.php                      # Repository tests
└── Feature/
    └── ProductServiceTest.php                         # Service tests
```

## 🎯 Key Features

### 1. **Interface-Based Design**

- All repositories and services implement interfaces
- Enables loose coupling and easy testing
- Allows for multiple implementations

### 2. **Environment-Based Switching**

The application automatically switches between implementations based on the environment:

**Production Environment:**

- `ProductRepository` - Standard database operations with info-level logging
- `ProductService` - Core business logic with validation

**Development Environment:**

- `DevProductRepository` - Enhanced with caching and debug logging
- `DevProductService` - Additional profiling and detailed logging

### 3. **Dependency Injection**

- Constructor injection throughout
- Automatic resolution via service container
- Easy to mock for testing

### 4. **Service Provider Bindings**

Located in `app/Providers/AppServiceProvider.php`:

```php
public function register(): void
{
    // Repository binding
    $this->app->bind(ProductRepositoryInterface::class, function ($app) {
        return config('app.env') === 'production'
            ? new ProductRepository()
            : new DevProductRepository();
    });

    // Service binding
    $this->app->bind(ProductServiceInterface::class, function ($app) {
        $repository = $app->make(ProductRepositoryInterface::class);

        return config('app.env') === 'production'
            ? new ProductService($repository)
            : new DevProductService($repository);
    });
}
```

## 🔧 Installation & Setup

1. **Run migrations:**

```bash
php artisan migrate
```

2. **Seed database (optional):**

```bash
php artisan db:seed
```

3. **Run tests:**

```bash
php artisan test
```

## 📝 API Endpoints

All endpoints are prefixed with `/api/products`:

| Method | Endpoint                   | Description              |
| ------ | -------------------------- | ------------------------ |
| GET    | `/api/products`            | Get all products         |
| GET    | `/api/products/{id}`       | Get a specific product   |
| POST   | `/api/products`            | Create a new product     |
| PUT    | `/api/products/{id}`       | Update a product         |
| DELETE | `/api/products/{id}`       | Delete a product         |
| GET    | `/api/products/{id}/stock` | Check stock availability |

### Example Request

**Create a product:**

```bash
curl -X POST http://localhost/api/products \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Laptop",
    "price": 999.99,
    "description": "High-performance laptop",
    "stock": 50
  }'
```

## 🏗️ Architecture Layers

### 1. Repository Layer

**Purpose:** Data access abstraction

- Handles all database operations
- Provides a clean API for data retrieval and persistence
- Can be easily swapped for different storage solutions

**Methods:**

- `all()` - Get all products
- `find(int $id)` - Find by ID
- `create(array $data)` - Create new product
- `update(int $id, array $data)` - Update product
- `delete(int $id)` - Delete product

### 2. Service Layer

**Purpose:** Business logic implementation

- Contains application-specific business rules
- Orchestrates repository operations
- Validates data and enforces constraints

**Business Rules Implemented:**

- Stock cannot be negative (auto-corrected to 0)
- Price must be positive (throws exception if negative)
- Additional validation and logging in development

### 3. Controller Layer

**Purpose:** HTTP request handling

- Receives and validates HTTP requests
- Delegates to service layer
- Formats responses

## 🧪 Testing

### Unit Tests (`ProductRepositoryTest`)

Tests the repository layer in isolation:

- CRUD operations
- Error handling
- Interface compliance

### Feature Tests (`ProductServiceTest`)

Tests the service layer with dependencies:

- Business logic validation
- Integration with repository
- Environment-based implementation switching
- Error handling and exceptions

**Run tests:**

```bash
# All tests
php artisan test

# Specific test file
php artisan test --filter ProductRepositoryTest

# With coverage (if configured)
php artisan test --coverage
```

## 🔄 Environment Switching

To switch between production and development implementations:

**Development Mode (default):**

```bash
# In .env
APP_ENV=local
```

Features: Caching, profiling, detailed debug logs

**Production Mode:**

```bash
# In .env
APP_ENV=production
```

Features: Standard operations, info-level logging only

## 💡 Usage Examples

### Direct Service Usage

```php
use App\Services\Contracts\ProductServiceInterface;

class ExampleController extends Controller
{
    public function __construct(
        protected ProductServiceInterface $productService
    ) {}

    public function example()
    {
        // Get all products
        $products = $this->productService->getAllProducts();

        // Create a product
        $product = $this->productService->createProduct([
            'name' => 'Widget',
            'price' => 29.99,
            'stock' => 100,
        ]);

        // Check stock
        $inStock = $this->productService->isInStock($product->id);
    }
}
```

### Manual Resolution

```php
// Resolve from container
$service = app(ProductServiceInterface::class);
$repository = app(ProductRepositoryInterface::class);

// Use the services
$products = $service->getAllProducts();
```

## 🎓 Design Pattern Benefits

### Repository Pattern

- ✅ Separation of data access logic
- ✅ Easier to test (mock the repository)
- ✅ Consistent data access API
- ✅ Can switch storage mechanisms easily

### Service Pattern

- ✅ Encapsulates business logic
- ✅ Reusable across controllers/commands
- ✅ Easier to maintain complex workflows
- ✅ Single source of truth for business rules

### Dependency Injection

- ✅ Loose coupling between components
- ✅ Easy to test with mocks
- ✅ Flexible and maintainable code
- ✅ Clear dependencies

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Repository Pattern](https://martinfowler.com/eaaCatalog/repository.html)
- [Service Layer Pattern](https://martinfowler.com/eaaCatalog/serviceLayer.html)

## 🚀 Extending the Implementation

To add a new entity with the same pattern:

1. Create the model: `php artisan make:model YourModel -mf`
2. Create repository interface in `app/Repositories/Contracts/`
3. Create repository implementations (production and dev)
4. Create service interface in `app/Services/Contracts/`
5. Create service implementations (production and dev)
6. Register bindings in `AppServiceProvider`
7. Create tests for repository and service
8. Create controller for HTTP endpoints

---

**Created with Laravel 12** 🎉
