# Laravel Backend with Scramble API Documentation

This is the backend API built with Laravel 12 and documented using `dedoc/scramble`.

## 🚀 Quick Start

```bash
# Install dependencies
composer install

# Configure environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Start the development server
php artisan serve
```

## 📖 API Documentation

Once the server is running, access the API documentation at:

- **UI**: http://localhost:8000/docs/api
- **JSON Spec**: http://localhost:8000/docs/api.json

## 🔑 Key Features

### Scramble Configuration

Scramble is configured in `app/Providers/AppServiceProvider.php`:

- **Environment Restrictions**: Only accessible in `local` and `staging`
- **Custom Paths**: Documentation at `/docs/api`
- **Route Filtering**: Only documents routes starting with `api/`

### API Endpoints

All API endpoints are defined in `routes/api.php`:

```
GET    /api/posts          - List all posts (paginated)
POST   /api/posts          - Create a new post
GET    /api/posts/{id}     - Get a specific post
PUT    /api/posts/{id}     - Update a post
DELETE /api/posts/{id}     - Delete a post
```

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── PostController.php        # API controller with type hints
│   ├── Requests/
│   │   └── StorePostRequest.php      # Validation rules (request schema)
│   └── Resources/
│       └── PostResource.php           # Response transformer
├── Models/
│   └── Post.php                       # Eloquent model
└── Providers/
    └── AppServiceProvider.php         # Scramble configuration
```

## 🎯 Best Practices Demonstrated

### 1. Type-Hinted Controllers

```php
public function store(StorePostRequest $request): PostResource
{
    $post = Post::create($request->validated());
    return new PostResource($post);
}
```

### 2. Form Request Validation

```php
class StorePostRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
```

### 3. API Resources

```php
class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'is_published' => $this->is_published,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
```

## 🧪 Testing

### Manual Testing

```bash
# Create a post
curl -X POST http://localhost:8000/api/posts \
  -H "Content-Type: application/json" \
  -d '{"title":"Test","content":"Hello World","is_published":true}'

# List posts
curl http://localhost:8000/api/posts

# Get a post
curl http://localhost:8000/api/posts/1

# Update a post
curl -X PUT http://localhost:8000/api/posts/1 \
  -H "Content-Type: application/json" \
  -d '{"title":"Updated","content":"Updated content","is_published":false}'

# Delete a post
curl -X DELETE http://localhost:8000/api/posts/1
```

### PHPUnit Tests

```bash
php artisan test
```

## 🔧 Scramble Commands

```bash
# Export OpenAPI spec to a file
php artisan scramble:export > openapi.json

# Clear Scramble cache
php artisan cache:clear
```

## 📝 Adding New Endpoints

1. **Create Model & Migration:**
   ```bash
   php artisan make:model Product -m
   ```

2. **Create Request:**
   ```bash
   php artisan make:request StoreProductRequest
   ```

3. **Create Resource:**
   ```bash
   php artisan make:resource ProductResource
   ```

4. **Create Controller:**
   ```bash
   php artisan make:controller ProductController --api
   ```

5. **Add Routes:**
   ```php
   // routes/api.php
   Route::apiResource('products', ProductController::class);
   ```

6. **Documentation is auto-generated!** 🎉

## 🌍 Environment Configuration

### Local Development

```env
APP_ENV=local
APP_DEBUG=true
```

### Staging

```env
APP_ENV=staging
APP_DEBUG=true
```

### Production

```env
APP_ENV=production
APP_DEBUG=false
```

**Note**: API documentation is **NOT** accessible in production by default.

## 📦 Dependencies

- **dedoc/scramble**: ^0.13 - API documentation generator
- **Laravel Framework**: ^12.0 - PHP framework
- **PHP**: ^8.2 - Programming language

## 🔗 Related

- [Main Project README](../README.md)
- [Frontend README](../frontend/README.md)
- [Scramble Documentation](https://scramble.dedoc.co/)
