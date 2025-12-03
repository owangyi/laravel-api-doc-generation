# Frontend TypeScript Type Generation

This directory contains the TypeScript type generation setup for the Laravel API.

## Setup

1. Install dependencies:
   ```bash
   npm install
   ```

2. Make sure the Laravel backend is running:
   ```bash
   cd ../backend
   php artisan serve
   ```

3. Generate TypeScript types from the API:
   ```bash
   npm run codegen:api
   ```

## What Gets Generated

The `codegen:api` script fetches the OpenAPI specification from the Laravel backend at `http://localhost:8000/docs/api.json` and generates TypeScript type definitions in `src/types/api.d.ts`.

## Usage

See `src/example-usage.ts` for examples of how to use the generated types in your TypeScript code.

### Benefits

- **Type Safety**: Catch API contract violations at compile time
- **Auto-completion**: Get intelligent code completion in your IDE
- **Always Up-to-Date**: Regenerate types whenever the backend API changes
- **Zero Manual Work**: No need to manually write or maintain type definitions

## Workflow

1. **Backend Developer** updates the Laravel API (models, requests, resources, controllers)
2. **Scramble** automatically generates the OpenAPI specification
3. **Frontend Developer** runs `npm run codegen:api` to update TypeScript types
4. **TypeScript** validates that all frontend code matches the API contract

## Integration with CI/CD

You can add this to your CI pipeline to ensure types are always in sync:

```yaml
# Example GitHub Actions workflow
- name: Generate API Types
  run: |
    cd backend && php artisan serve &
    sleep 5
    cd ../frontend && npm run codegen:api
    git diff --exit-code src/types/api.d.ts || (echo "API types are out of sync!" && exit 1)
```

