<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebBlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_search_filter_by_topic_or_clear_both_fields(): void
    {
        $topic = Category::factory()->create(['slug' => 'design']);
        Post::factory()->published()->for($topic)->create(['title' => 'Typography basics', 'body' => 'Choosing readable fonts.']);
        Post::factory()->published()->for(Category::factory()->create(['slug' => 'coding']))->create([
            'title' => 'Laravel routing',
        ]);

        $this->get('/?search=Laravel&category=')->assertOk()
            ->assertSeeText('Laravel routing')->assertDontSeeText('Typography basics');
        $this->get('/?search=&category=design')->assertOk()
            ->assertSeeText('Typography basics')->assertDontSeeText('Laravel routing');
        $this->get('/?search=&category=')->assertOk()
            ->assertSeeText('Typography basics')->assertSeeText('Laravel routing');
    }

    public function test_visitors_can_register_sign_in_and_sign_out(): void
    {
        $this->get('/register')->assertOk();

        $this->post('/register', [
            'name' => 'Amina Writer',
            'username' => 'amina_writer',
            'email' => 'amina@example.test',
            'password' => 'Correct-Horse-842!',
            'password_confirmation' => 'Correct-Horse-842!',
        ])->assertRedirect(route('posts.mine'));

        $this->assertAuthenticated();
        $this->get('/my/posts')->assertOk();
        $this->post('/logout')->assertRedirect(route('posts.index'));
        $this->assertGuest();
    }

    public function test_home_page_lists_only_published_stories(): void
    {
        $author = User::factory()->create();
        $published = Post::factory()->published()->for($author)->create();
        Post::factory()->for($author)->create(['title' => 'Private draft']);

        $this->get('/')
            ->assertOk()
            ->assertSeeText($published->title)
            ->assertDontSeeText('Private draft');
    }

    public function test_registered_users_can_create_posts_and_editing_is_owner_only(): void
    {
        $writer = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->create();

        $this->actingAs($writer)->post('/my/posts', [
            'category_id' => $category->id,
            'title' => 'A story worth sharing',
            'body' => 'This is a sufficiently long story for the web application test.',
            'status' => 'published',
        ])->assertRedirect();

        $post = Post::query()->where('title', 'A story worth sharing')->firstOrFail();
        $this->actingAs($otherUser)->get('/my/posts/'.$post->id.'/edit')->assertForbidden();

        $this->actingAs($writer)->get('/posts/'.$post->slug)->assertOk();
    }

    public function test_users_can_delete_their_comments_but_not_other_writers_comments(): void
    {
        $author = User::factory()->create();
        $post = Post::factory()->published()->for($author)->create();
        $commentOwner = User::factory()->create();
        $comment = Comment::factory()->for($post)->for($commentOwner)->create();

        $this->actingAs(User::factory()->create())
            ->delete('/posts/'.$post->id.'/comments/'.$comment->id)
            ->assertForbidden();

        $this->actingAs($commentOwner)
            ->delete('/posts/'.$post->id.'/comments/'.$comment->id)
            ->assertRedirect(route('posts.show', $post->slug).'#comments');

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}
