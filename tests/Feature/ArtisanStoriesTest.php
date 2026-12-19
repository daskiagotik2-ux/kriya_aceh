<?php

use App\Models\ArtisanStory;
use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->seller = SellerProfile::factory()->create([
        'status' => 'approved',
        'story' => 'Kisah perjalanan pengrajin Aceh.',
    ]);
});

it('lets admins publish artisan stories with a public detail page', function () {
    $this->actingAs($this->admin)->post(route('admin.stories.store'), [
        'seller_profile_id' => $this->seller->id,
        'title' => 'Jejak Tenun dari Gampong',
        'slug' => 'jejak-tenun-gampong',
        'excerpt' => 'Cerita tentang tradisi menenun yang terus dijaga.',
        'body' => "Motif diwariskan dari ibu ke anak.\nSetiap helai dibuat dengan teliti.",
        'cover_image' => UploadedFile::fake()->image('tenun.jpg'),
        'is_published' => 1,
    ])->assertRedirect(route('admin.stories.index'));

    $story = ArtisanStory::where('slug', 'jejak-tenun-gampong')->firstOrFail();
    Storage::disk('public')->assertExists($story->cover_image);

    $this->get(route('stories.index'))->assertOk()->assertSee($story->title);
    $this->get(route('stories.show', $story))
        ->assertOk()
        ->assertSee($story->body)
        ->assertSee($this->seller->shop_name)
        ->assertSee('Terverifikasi');
    $this->get(route('home'))
        ->assertSee($story->title);

    $this->get(route('sellers.show', $this->seller))
        ->assertOk()
        ->assertSee('Pengrajin terverifikasi');

    $this->put(route('admin.stories.update', $story), [
        'seller_profile_id' => $this->seller->id,
        'title' => 'Jejak Tenun yang Dirawat',
        'slug' => 'jejak-tenun-gampong',
        'excerpt' => 'Cerita yang telah diperbarui.',
        'body' => 'Isi cerita terbaru.',
        'is_published' => 0,
    ])->assertRedirect(route('admin.stories.index'));

    expect($story->fresh()->published_at)->toBeNull();
    $this->get(route('stories.show', $story))->assertNotFound();

    $this->delete(route('admin.stories.destroy', $story))
        ->assertRedirect(route('admin.stories.index'));
    $this->assertDatabaseMissing('artisan_stories', ['id' => $story->id]);
});

it('keeps unpublished stories private and limits story management to admins', function () {
    $story = ArtisanStory::create([
        'seller_profile_id' => $this->seller->id,
        'created_by' => $this->admin->id,
        'title' => 'Kisah Belum Terbit',
        'slug' => 'kisah-belum-terbit',
        'excerpt' => 'Cerita yang belum selesai ditinjau.',
        'body' => 'Isi cerita.',
        'is_published' => false,
    ]);

    $this->get(route('stories.index'))->assertOk()->assertDontSee($story->title);
    $this->get(route('stories.show', $story))->assertNotFound();

    $this->actingAs(User::factory()->create(['role' => 'buyer']))
        ->get(route('admin.stories.index'))
        ->assertForbidden();
});

it('shows a useful empty state and readable breadcrumb when no stories are published', function () {
    $this->get(route('stories.index'))
        ->assertOk()
        ->assertSee(__('ui.stories_empty_title'))
        ->assertSee(__('ui.stories_empty'))
        ->assertSee(route('sellers.index'), false)
        ->assertSee(route('products.index'), false)
        ->assertSee('Blog &amp; Cerita Pengrajin — Kriya Aceh', false)
        ->assertDontSee('Blog &amp;amp; Cerita Pengrajin', false);
});

it('shows final policy content and custom not-found and server-error pages', function () {
    $this->get(route('pages.policies'))
        ->assertOk()
        ->assertSee('Kebijakan privasi')
        ->assertDontSee('Draf');

    $this->get('/halaman-yang-tidak-ada')
        ->assertNotFound()
        ->assertSee('Halaman tidak ditemukan');

    $this->view('errors.500')->assertSee('Terjadi kendala');
});
