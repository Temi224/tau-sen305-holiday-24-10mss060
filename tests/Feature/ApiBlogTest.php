<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiBlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_blank_filters_are_ignored_and_zero_is_a_search_term(): void
    {
        $category = Category::factory()->create(['slug' => 'design']);
        $post = Post::factory()->published()->for($category)->create(['title' => 'Design 101']);
        Post::factory()->published()->for(Category::factory()->create(['slug' => 'writing']))->create([
            'title' => 'Writing tips', 'body' => 'Tell a story.',
        ]);

        foreach (['search=0&category=', 'search=&category=design'] as $query) {
            $this->getJson('/api/v1/posts?'.$query)->assertOk()
                ->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $post->id);
        }

        $this->getJson('/api/v1/posts?search=&category=')->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_invalid_filters_and_page_size_return_422(): void
    {
        $this->getJson('/api/v1/posts?category[]=design&search[]=word&per_page=51')
            ->assertUnprocessable()->assertJsonValidationErrors(['category', 'search', 'per_page']);
    }

    public function test_public_posts_can_be_filtered_and_drafts_are_hidden(): void
    {
        $category = Category::factory()->create(['slug' => 'technology']);
        $author = User::factory()->create();
        $matchingPost = Post::factory()->published()->for($author)->for($category)->create([
            'title' => 'Laravel web development',
        ]);
        Post::factory()->published()->for($author)->for($category)->create([
            'title' => 'A story about campus life',
        ]);
        Post::factory()->for($author)->for($category)->create([
            'title' => 'Draft Laravel article',
        ]);

        $this->getJson('/api/v1/posts?category=technology&search=Laravel&per_page=1')
            ->assertOk()
            ->assertJsonPath('data.0.id', $matchingPost->id)
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/v1/posts/'.$matchingPost->id)->assertOk();
        $this->getJson('/api/v1/posts/999999')->assertNotFound();
    }

    public function test_protected_api_requires_a_jwt_and_validation_errors_are_json(): void
    {
        $this->postJson('/api/v1/posts', [])->assertUnauthorized();

        $token = auth('api')->login(User::factory()->create());

        $this->withToken($token)
            ->postJson('/api/v1/posts', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['category_id', 'title', 'body']);
    }

    public function test_registration_login_me_refresh_and_logout_work_with_jwt(): void
    {
        $registration = $this->postJson('/api/v1/auth/register', [
            'name' => 'Amina Writer',
            'username' => 'amina_writer',
            'email' => 'amina@example.test',
            'password' => 'Correct-Horse-842!',
            'password_confirmation' => 'Correct-Horse-842!',
        ]);

        $registration->assertCreated()->assertJsonPath('user.username', 'amina_writer');
        $token = $registration->json('access_token');

        $this->withToken($token)->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'amina@example.test');

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'amina@example.test',
            'password' => 'Correct-Horse-842!',
        ])->assertOk();

        $this->withToken($login->json('access_token'))
            ->postJson('/api/v1/auth/refresh')
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in']);

        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();
    }

    public function test_users_cannot_update_or_delete_another_users_content(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->for($owner)->create();
        $comment = Comment::factory()->for($post)->for($owner)->create();
        $token = auth('api')->login($otherUser);

        $this->withToken($token)
            ->patchJson('/api/v1/posts/'.$post->id, ['title' => 'Attempted change'])
            ->assertForbidden();

        $this->withToken($token)
            ->deleteJson('/api/v1/posts/'.$post->id)
            ->assertForbidden();

        $this->withToken($token)
            ->deleteJson('/api/v1/comments/'.$comment->id)
            ->assertForbidden();
    }

    public function test_authenticated_users_can_create_and_delete_their_own_comments(): void
    {
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $post = Post::factory()->published()->for($author)->create();
        $token = auth('api')->login($reader);

        $comment = $this->withToken($token)
            ->postJson('/api/v1/posts/'.$post->id.'/comments', ['body' => 'A thoughtful reply.'])
            ->assertCreated()
            ->assertJsonPath('data.body', 'A thoughtful reply.')
            ->json('data.id');

        $this->withToken($token)->deleteJson('/api/v1/comments/'.$comment)->assertNoContent();
    }

    public function test_post_owner_can_create_publish_update_and_delete_a_post(): void
    {
        $author = User::factory()->create();
        $category = Category::factory()->create();
        $token = auth('api')->login($author);

        $post = $this->withToken($token)
            ->postJson('/api/v1/posts', [
                'category_id' => $category->id,
                'title' => 'An API authored post',
                'body' => 'This post is created through the protected REST API endpoint.',
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'draft')
            ->json('data.id');

        $this->withToken($token)
            ->patchJson('/api/v1/posts/'.$post, [
                'status' => 'published',
                'title' => 'A published API authored post',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'published')
            ->assertJsonPath('data.title', 'A published API authored post');

        $this->withToken($token)->deleteJson('/api/v1/posts/'.$post)->assertNoContent();
    }

    public function test_database_seeder_creates_categories_and_public_sample_stories(): void
    {
        $this->seed();

        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('posts', 5);
        $this->assertDatabaseCount('comments', 10);
        $this->assertSame(5, Post::query()->published()->count());
    }
}
