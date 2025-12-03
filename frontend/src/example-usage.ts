/**
 * Example: How to use the auto-generated API types
 * 
 * After running `npm run codegen:api`, you'll have type-safe interfaces
 * for all your API endpoints defined in the backend.
 */

import type { paths, components } from './types/api';

// Example 1: Type-safe fetch with GET request
type GetPostsResponse = paths['/api/posts']['get']['responses']['200']['content']['application/json'];
type GetPostResponse = paths['/api/posts/{id}']['get']['responses']['200']['content']['application/json'];

// Example 2: Type-safe POST request body
type CreatePostRequest = paths['/api/posts']['post']['requestBody']['content']['application/json'];

// Example 3: Using component schemas directly
type Post = components['schemas']['PostResource'];

// Example function with type-safe parameters
async function createPost(data: CreatePostRequest): Promise<Post> {
  const response = await fetch('http://localhost:8000/api/posts', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(data),
  });

  return response.json();
}

// Example usage
const newPost: CreatePostRequest = {
  title: 'My First Post',
  content: 'This is the content of my post',
  is_published: true,
};

// TypeScript will catch any type errors at compile time!
// Try changing the types above to see the errors.

