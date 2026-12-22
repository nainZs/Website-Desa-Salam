<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private function login(): User
    {
        $admin = User::factory()->create(['role' => 'administrator', 'is_active' => true, 'auth_version' => 1]);
        $this->actingAs($admin)->withSession(['admin_auth_version' => 1]);

        return $admin;
    }

    public function test_new_review_is_pending_even_when_a_public_request_sets_approval_fields(): void
    {
        $this->get('/ulasan')->assertOk()->assertSee('Belum ada ulasan');
        $this->post('/ulasan', ['rating' => 5, 'comment' => 'Informasi terbaru mudah dicari.', 'status' => 'approved', 'moderated_by' => 1])
            ->assertRedirect('/ulasan#tulis-ulasan')->assertSessionHas('review_sent');
        $this->assertDatabaseHas('reviews', ['name' => null, 'status' => 'pending', 'rating' => 5, 'moderated_by' => null]);
        foreach (['/', '/ulasan'] as $page) {
            $this->get($page)->assertDontSee('Informasi terbaru mudah dicari.');
        }
        $this->login();
        $this->get('/admin/ulasan')->assertOk()->assertSee('Informasi terbaru mudah dicari.')->assertSee('Anonim');
    }

    public function test_validation_handles_invalid_ratings_comment_name_and_spam(): void
    {
        $this->post('/ulasan', [])->assertSessionHasErrors(['rating', 'comment']);
        $this->post('/ulasan', ['rating' => 0, 'comment' => 'bad'])->assertSessionHasErrors(['rating', 'comment']);
        $this->post('/ulasan', ['rating' => 6, 'name' => str_repeat('a', 61), 'comment' => str_repeat('a', 601)])->assertSessionHasErrors(['rating', 'name', 'comment']);
        $this->post('/ulasan', ['rating' => '1.5', 'comment' => 'Teks valid'])->assertSessionHasErrors('rating');
        $this->post('/ulasan', ['rating' => 3, 'comment' => 'Teks valid', 'website' => 'spam'])->assertSessionHasErrors('website');
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_rate_limit_keeps_comment_and_stops_excessive_posts(): void
    {
        $payload = ['rating' => 4, 'comment' => 'Tampilan jelas.'];
        for ($i = 0; $i < 5; $i++) {
            $this->post('/ulasan', $payload)->assertSessionHasNoErrors();
        }
        $this->post('/ulasan', $payload)->assertSessionHasErrors('rating')->assertSessionHasInput('comment', $payload['comment']);
        $this->assertDatabaseCount('reviews', 5);
    }

    public function test_guests_cannot_moderate_and_invalid_moderation_fails(): void
    {
        $item = Review::factory()->create();
        $url = '/admin/ulasan/'.$item->id;
        $this->get('/admin/ulasan')->assertRedirect('/admin/login');
        $this->patch($url, ['status' => 'approved', 'previous' => 'pending'])->assertRedirect('/admin/login');
        $this->login();
        $this->patch($url, ['status' => 'wrong', 'previous' => 'pending'])->assertSessionHasErrors('status');
        $this->patch($url, ['status' => 'approved', 'previous' => 'rejected'])->assertSessionHas('status');
        $this->assertSame('pending', $item->fresh()->status);
    }

    public function test_approved_reviews_are_escaped_and_counted_until_withdrawn(): void
    {
        $review = Review::factory()->create(['rating' => 4, 'name' => '<em>Nana</em>', 'comment' => 'Bagus <script>teks</script>']);
        Review::factory()->create(['rating' => 5, 'name' => null, 'status' => 'approved']);
        Review::factory()->create(['rating' => 1, 'status' => 'rejected', 'comment' => 'Jangan tampilkan ini.']);
        $admin = $this->login();
        $this->patch('/admin/ulasan/'.$review->id, ['status' => 'approved', 'previous' => 'pending'])
            ->assertRedirect('/admin/ulasan?status=pending')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'status' => 'approved', 'moderated_by' => $admin->id]);
        $this->assertDatabaseHas('audit_logs', ['section' => 'ulasan', 'action' => 'approved', 'user_id' => $admin->id]);
        $this->get('/admin/ulasan?status=approved')->assertOk()->assertSee($admin->name);
        foreach (['/', '/ulasan'] as $page) {
            $this->get($page)->assertOk()->assertSee('4,5')->assertSee('2 ulasan')->assertSee('Anonim')
                ->assertSee($review->name)->assertSee($review->comment)->assertDontSee($review->comment, false)
                ->assertDontSee('Jangan tampilkan ini.');
        }
        $this->patch('/admin/ulasan/'.$review->id, ['status' => 'rejected', 'previous' => 'approved'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('audit_logs', ['section' => 'ulasan', 'action' => 'rejected']);
        $this->get('/ulasan')->assertSee('5,0')->assertSee('1 ulasan')->assertDontSee($review->comment);
        $this->get('/admin/ulasan?status=rejected')->assertOk()->assertSee($review->comment);
    }

    public function test_pagination_and_home_preview_show_newest_public_reviews(): void
    {
        Review::factory()->create(['status' => 'approved', 'comment' => 'Paling awal']);
        Review::factory()->count(5)->create(['status' => 'approved']);
        Review::factory()->create(['status' => 'approved', 'comment' => 'Paling baru']);
        $this->get('/ulasan')->assertSee('Paling baru')->assertSee('7 ulasan')->assertDontSee('Paling awal');
        $this->get('/ulasan?page=2')->assertSee('Paling awal')->assertDontSee('Paling baru');
        $this->get('/')->assertSee('Paling baru')->assertDontSee('Paling awal');
    }
}
