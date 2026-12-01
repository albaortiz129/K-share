<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class FlujoAnunciosTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_can_browse_but_cannot_publish(): void
    {
        $this->withoutVite()->get(route('listings.index'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('listings.create'))->assertRedirect(route('login'));
        $this->post(route('listings.store'), $this->listingData())->assertRedirect(route('login'));
        $this->assertDatabaseCount('listings', 0);
    }

    public function test_registration_login_and_publishing_under_the_actual_account(): void
    {
        $this->withoutVite();
        $this->post(route('register.store'), [
            'username' => 'coleccionista',
            'name' => 'Coleccionista',
            'email' => 'coleccionista@example.test',
            'password' => 'test-password',
            'password_confirmation' => 'test-password',
        ])->assertRedirect(route('home'));

        $user = User::where('username', 'coleccionista')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->get(route('listings.create'))->assertRedirect(route('login'));
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'test-password',
        ])->assertRedirect(route('listings.create'));
        $this->get(route('listings.create'))->assertOk();
        $this->post(route('listings.store'), $this->listingData())->assertRedirect(route('home'));

        $listing = Listing::sole();
        $this->assertSame($user->id, $listing->user_id);
        $this->assertSame($this->listingData()['image_url'], $listing->photocard->image_url);
        $this->get(route('home'))->assertSee('Nayeon');
        $this->get(route('listings.show', $listing))->assertOk()->assertSee('Nayeon');
    }

    public function test_invalid_price_does_not_create_a_card_or_listing(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('listings.store'), array_replace($this->listingData(), ['price' => '1000000.00']))
            ->assertSessionHasErrors('price');

        $this->assertDatabaseCount('photocards', 0);
        $this->assertDatabaseCount('listings', 0);
    }

    public function test_an_uploaded_photo_is_stored_and_shown_in_the_listing_views(): void
    {
        Storage::fake('public');
        $this->withoutVite()->actingAs(User::factory()->create());

        $this->get(route('listings.create'))->assertOk()->assertSee('multipart/form-data');
        $this->post(route('listings.store'), $this->withPhoto($this->png()))->assertRedirect(route('home'));

        $listing = Listing::sole();
        $imagePath = $listing->photocard->image_url;
        $this->assertStringStartsWith('storage/photocards/', $imagePath);
        Storage::disk('public')->assertExists(Str::after($imagePath, 'storage/'));

        $imageUrl = asset($imagePath);
        $this->get(route('home'))->assertSee($imageUrl);
        $this->get(route('listings.index'))->assertSee($imageUrl);
        $this->get(route('listings.show', $listing))->assertSee($imageUrl);
    }

    public function test_exactly_one_image_source_is_required(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post(route('listings.store'), $this->withPhoto(null))->assertSessionHasErrors('image_url');
        $this->post(route('listings.store'), $this->listingData() + ['image' => $this->png()])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('photocards', 0);
        $this->assertDatabaseCount('listings', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_an_existing_photo_can_be_replaced_by_an_upload_or_a_url(): void
    {
        Storage::fake('public');
        $this->withoutVite()->actingAs(User::factory()->create());
        $this->post(route('listings.store'), $this->listingData())->assertRedirect(route('home'));
        $listing = Listing::sole();

        $this->post(route('listings.update', $listing), [
            '_method' => 'PATCH',
            'image' => $this->png(),
            'price' => '12.50',
        ])->assertRedirect(route('listings.mine'));
        $uploadedPath = $listing->photocard->image_url;
        $this->assertStringStartsWith('storage/photocards/', $uploadedPath);
        Storage::disk('public')->assertExists(Str::after($uploadedPath, 'storage/'));

        $newUrl = 'https://example.test/new-photo.jpg';
        $this->patch(route('listings.update', $listing), ['price' => '12.50', 'image_url' => $newUrl])
            ->assertRedirect(route('listings.mine'));
        $this->get(route('listings.show', $listing))->assertOk()->assertSee($newUrl)->assertDontSee(asset($uploadedPath));
        $this->assertDatabaseCount('photocards', 1);
    }

    public function test_invalid_image_files_and_urls_are_rejected(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        // Un UploadedFile real detecta el MIME del contenido, no el del nombre ficticio.
        $text = UploadedFile::fake()->createWithContent('foto.png', 'No es una imagen');
        $notAnImage = new UploadedFile($text->getPathname(), 'foto.png', 'image/png', null, true);

        $this->post(route('listings.store'), $this->withPhoto($notAnImage))
            ->assertSessionHasErrors('image');
        $this->post(route('listings.store'), $this->withPhoto($this->png()->size(5121)))
            ->assertSessionHasErrors('image');
        $this->post(route('listings.store'), array_replace($this->listingData(), ['image_url' => 'imagenes/logo.png']))
            ->assertSessionHasErrors('image_url');

        $this->assertDatabaseCount('listings', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    private function withPhoto(?UploadedFile $file): array
    {
        return array_replace($this->listingData(), ['image_url' => null, 'image' => $file]);
    }

    private function png(): UploadedFile
    {
        // PNG de un pixel para ejecutar la prueba incluso sin la extension GD.
        return UploadedFile::fake()->createWithContent(
            'foto.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jKp0AAAAASUVORK5CYII='),
        );
    }

    private function listingData(): array
    {
        return [
            'group_name' => 'Twice',
            'idol_name' => 'Nayeon',
            'rarity' => 'POB',
            'album_era' => 'With YOU-th',
            'image_url' => 'https://example.test/nayeon.jpg',
            'price' => '12.50',
        ];
    }
}
