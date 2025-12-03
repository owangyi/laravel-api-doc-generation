# Laravel API Documentation Automation with Scramble

A complete "Code-First" API documentation and TypeScript type generation workflow for Laravel projects using `dedoc/scramble`.

## 🎯 Project Overview

This project demonstrates how to:
1. **Automatically generate API documentation** from your Laravel code
2. **Auto-generate TypeScript types** from the OpenAPI specification
3. **Minimize maintenance overhead** with a code-first approach
4. **Ensure type safety** between backend and frontend

## 📁 Project Structure

```
api-doc-genenration/
├── backend/               # Laravel 12 API
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   └── PostController.php      # Example API controller
│   │   │   ├── Requests/
│   │   │   │   └── StorePostRequest.php    # Form validation
│   │   │   └── Resources/
│   │   │       └── PostResource.php         # API response transformer
│   │   ├── Models/
│   │   │   └── Post.php                     # Eloquent model
│   │   └── Providers/
│   │       └── AppServiceProvider.php       # Scramble configuration
│   ├── config/
│   │   └── scramble.php                     # Scramble settings
│   ├── routes/
│   │   └── api.php                          # API routes
│   └── database/
│       └── migrations/
│           └── *_create_posts_table.php     # Database schema
├── frontend/              # TypeScript type generation
│   ├── src/
│   │   ├── types/
│   │   │   └── api.d.ts                     # Auto-generated types
│   │   └── example-usage.ts                 # Usage examples
│   ├── package.json                         # npm scripts
│   └── README.md                            # Frontend docs
└── README.md                                # This file
```

## 🚀 Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- SQLite (or your preferred database)

### Backend Setup

1. **Install Laravel dependencies:**
   ```bash
   cd backend
   composer install
   ```

2. **Configure environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Run migrations:**
   ```bash
   php artisan migrate
   ```

4. **Start the development server:**
   ```bash
   php artisan serve
   ```

5. **View API documentation:**
   Open http://localhost:8000/docs/api in your browser

   The OpenAPI JSON specification is available at:
   http://localhost:8000/docs/api.json

### Frontend Setup

1. **Install npm dependencies:**
   ```bash
   cd frontend
   npm install
   ```

2. **Generate TypeScript types:**
   ```bash
   npm run codegen:api
   ```

   This fetches the OpenAPI spec from the backend and generates `src/types/api.d.ts`

## 📖 How It Works

### 1. Backend: Code-First API Documentation

Scramble automatically generates API documentation by analyzing your Laravel code:

#### **Models** define the data structure:
```php
class Post extends Model
{
    protected $fillable = ['title', 'content', 'is_published'];
    
    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }
}
```

#### **Form Requests** define validation rules (request body schema):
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

#### **Resources** define response structure:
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

#### **Controllers** with type hints and PHPDoc:
```php
class PostController extends Controller
{
    /**
     * Create a new post
     *
     * Store a newly created post in the database.
     */
    public function store(StorePostRequest $request): PostResource
    {
        $post = Post::create($request->validated());
        return new PostResource($post);
    }
}
```

**Key Points:**
- ✅ Native PHP 8 return types (`: PostResource`)
- ✅ Type-hinted request objects (`StorePostRequest`)
- ✅ PHPDoc summary and description
- ✅ No manual annotation needed!

### 2. Scramble Configuration

Configured in `backend/app/Providers/AppServiceProvider.php`:

```php
public function boot(): void
{
    // Configure Scramble UI and JSON routes
    Scramble::registerUiRoute(path: 'docs/api');
    Scramble::registerJsonSpecificationRoute(path: 'docs/api.json');

    // Restrict access to local and staging environments only
    Gate::define('viewApiDocs', function (?object $user = null) {
        return in_array(app()->environment(), ['local', 'staging']);
    });

    // Only document routes starting with 'api/'
    Scramble::routes(function (Route $route) {
        return Str::startsWith($route->uri, 'api/');
    });
}
```

**Configuration Features:**
- ✅ Custom documentation paths
- ✅ Environment-based access control
- ✅ Selective route documentation
- ✅ No production exposure

### 3. Frontend: TypeScript Type Generation

Using `openapi-typescript`, the frontend automatically generates type-safe interfaces:

```typescript
// Auto-generated types from backend API
import type { paths, components } from './types/api';

type CreatePostRequest = paths['/api/posts']['post']['requestBody']['content']['application/json'];
type Post = components['schemas']['PostResource'];

// Type-safe API calls
async function createPost(data: CreatePostRequest): Promise<Post> {
  const response = await fetch('http://localhost:8000/api/posts', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data),
  });
  return response.json();
}
```

**Benefits:**
- ✅ Compile-time type checking
- ✅ IDE auto-completion
- ✅ Refactoring safety
- ✅ API contract enforcement

## 🔄 Development Workflow

### Daily Development Cycle

1. **Backend Developer** updates the API:
   - Modify models, requests, resources, or controllers
   - Run tests to ensure everything works
   - Commit changes

2. **Scramble** automatically updates the documentation:
   - No manual documentation needed
   - Visit `/docs/api` to view updated docs
   - OpenAPI JSON is always in sync

3. **Frontend Developer** regenerates types:
   ```bash
   cd frontend
   npm run codegen:api
   ```
   - TypeScript types are updated
   - Type errors surface immediately
   - Fix any breaking changes

### When Adding New Endpoints

1. Create the model, migration, request, resource, and controller
2. Follow the "gold standard" pattern (see `PostController` example)
3. Add route to `routes/api.php`
4. Test the endpoint
5. Documentation is automatically generated!

### Environment Configuration

The API documentation is **only accessible** in `local` and `staging` environments:

```php
// backend/app/Providers/AppServiceProvider.php
Gate::define('viewApiDocs', function (?object $user = null) {
    return in_array(app()->environment(), ['local', 'staging']);
});
```

## 🎓 Gold Standard Code Examples

The `Post` resource demonstrates best practices:

### ✅ DO: Use Native Type Hints

```php
// ✅ Good - Scramble can infer the response structure
public function store(StorePostRequest $request): PostResource
{
    $post = Post::create($request->validated());
    return new PostResource($post);
}
```

```php
// ❌ Bad - No type information
public function store(Request $request)
{
    $post = Post::create($request->all());
    return response()->json($post);
}
```

### ✅ DO: Use Form Requests

```php
// ✅ Good - Validation rules = Request schema
class StorePostRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ];
    }
}
```

### ✅ DO: Use API Resources

```php
// ✅ Good - Clear response structure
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

### ✅ DO: Add PHPDoc Comments

```php
/**
 * Create a new post
 *
 * Store a newly created post in the database. All fields are validated.
 */
public function store(StorePostRequest $request): PostResource
```

## 🧪 Testing the Setup

### 1. Test Backend API

```bash
cd backend

# Create a post
curl -X POST http://localhost:8000/api/posts \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Test Post",
    "content": "This is a test",
    "is_published": true
  }'

# List all posts
curl http://localhost:8000/api/posts

# Get a specific post
curl http://localhost:8000/api/posts/1
```

### 2. Test API Documentation

Visit http://localhost:8000/docs/api and you should see:
- All endpoints documented
- Request/response schemas
- Validation rules
- Try-it-out functionality

### 3. Test TypeScript Generation

```bash
cd frontend
npm run codegen:api
cat src/types/api.d.ts
```

You should see TypeScript interfaces for all your API endpoints!

## 📚 Additional Resources

### Scramble Documentation
- Official Docs: https://scramble.dedoc.co/
- GitHub: https://github.com/dedoc/scramble

### OpenAPI & TypeScript
- openapi-typescript: https://github.com/drwpow/openapi-typescript
- OpenAPI Specification: https://swagger.io/specification/

### Alternative Tools
- **orval**: Generates TypeScript + HTTP clients (more opinionated)
- **openapi-generator**: Multi-language support (heavier)

## 🔧 Troubleshooting

### API Documentation Not Showing

1. Check environment configuration:
   ```php
   // backend/.env
   APP_ENV=local
   ```

2. Clear Laravel cache:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

### TypeScript Generation Fails

1. Ensure backend is running:
   ```bash
   curl http://localhost:8000/docs/api.json
   ```

2. Check if OpenAPI JSON is valid:
   - Visit the URL in browser
   - Should return valid JSON

3. Install/reinstall dependencies:
   ```bash
   cd frontend
   rm -rf node_modules package-lock.json
   npm install
   ```

### Type Mismatches

If TypeScript types don't match your API:

1. Regenerate types:
   ```bash
   npm run codegen:api
   ```

2. Check backend return types:
   - Ensure all controller methods have explicit return types
   - Use `PostResource` instead of generic arrays

3. Clear backend caches:
   ```bash
   php artisan cache:clear
   ```

## 🎉 Next Steps

Now that you have the foundation:

1. **Add Authentication**: Integrate Laravel Sanctum for API tokens
2. **Add More Resources**: Create User, Comment, Category resources
3. **Enhance Validation**: Add custom validation rules
4. **API Versioning**: Implement v1, v2 API versions
5. **CI/CD Integration**: Auto-verify types in your pipeline

## 📝 License

This is a demonstration project. Feel free to use it as a template for your own projects.

## 🤝 Contributing

This is an internal demonstration project. For questions or suggestions, please contact the development team.

---

**Built with ❤️ using Laravel & Scramble**

