<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_edit_page_uses_the_user_panel_theme(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Edit Profile')
            ->assertSee('name="name"', false)
            ->assertSee('name="username"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="photo"', false);
    }

    public function test_user_can_update_basic_information_and_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Updated Name',
            'username' => 'updated.user',
            'phone' => '+1-555-555-0199',
            'photo' => UploadedFile::fake()->image('profile.jpg'),
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('profile_status');

        $user = $user->fresh();
        $this->assertSame('Updated Name', $user->name);
        $this->assertSame('updated.user', $user->username);
        $this->assertSame('+1-555-555-0199', $user->phone);

        $photoPath = $user->profile_photo_path;
        $this->assertNotNull($photoPath);
        Storage::disk('public')->assertExists($photoPath);
    }

    public function test_invalid_photo_does_not_update_basic_information(): void
    {
        Storage::fake('public');
        $user = User::factory()->create([
            'name' => 'Original Name',
            'username' => 'original.user',
            'phone' => '+1-555-555-0100',
        ]);

        $response = $this->actingAs($user)->from(route('profile.edit'))->put(route('profile.update'), [
            'name' => 'Changed Name',
            'username' => 'changed.user',
            'phone' => '+1-555-555-0101',
            'photo' => UploadedFile::fake()->create('profile.txt', 10, 'text/plain'),
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHasErrors('photo');
        $user = $user->fresh();
        $this->assertSame('Original Name', $user->name);
        $this->assertSame('original.user', $user->username);
        $this->assertSame('+1-555-555-0100', $user->phone);
        $this->assertNull($user->profile_photo_path);
    }

    public function test_photo_storage_failure_does_not_update_profile_information(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile-photos', 'not a directory');
        $user = User::factory()->create([
            'name' => 'Original Name',
            'username' => 'original.user',
            'phone' => '+1-555-555-0100',
        ]);

        $response = $this->actingAs($user)->from(route('profile.edit'))->put(route('profile.update'), [
            'name' => 'Changed Name',
            'username' => 'changed.user',
            'phone' => '+1-555-555-0101',
            'photo' => UploadedFile::fake()->image('profile.jpg'),
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHasErrors('photo');

        $user = $user->fresh();
        $this->assertSame('Original Name', $user->name);
        $this->assertSame('original.user', $user->username);
        $this->assertSame('+1-555-555-0100', $user->phone);
        $this->assertNull($user->profile_photo_path);
    }

    public function test_username_and_phone_must_be_unique_across_users(): void
    {
        $user = User::factory()->create([
            'username' => 'first.user',
            'phone' => '+1-555-555-0100',
        ]);
        User::factory()->create([
            'username' => 'second.user',
            'phone' => '+1-555-555-0101',
        ]);

        $response = $this->actingAs($user)->from(route('profile.edit'))->put(route('profile.update'), [
            'name' => $user->name,
            'username' => 'second.user',
            'phone' => '+1-555-555-0101',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHasErrors(['username', 'phone']);
    }
}
