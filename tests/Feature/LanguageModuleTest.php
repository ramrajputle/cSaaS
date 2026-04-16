<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class LanguageModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_locale()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('language.update'), [
                'locale' => 'hi'
            ])
            ->assertSessionHas('locale', 'hi')
            ->assertRedirect();

        $this->assertEquals('hi', $user->fresh()->locale);

        // Access a route wrapped in web middleware to verify SetLocale
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertOk();
        $this->assertEquals('hi', app()->getLocale());
    }

    public function test_admin_can_upload_dictionary()
    {
        $user = User::factory()->create();

        $file = UploadedFile::fake()->createWithContent('gu.json', json_encode(['Key' => 'Value']));

        $this->actingAs($user)
            ->post(route('language.upload'), [
                'locale' => 'gu',
                'dictionary' => $file
            ])
            ->assertSessionHas('success')
            ->assertRedirect();

        $this->assertTrue(File::exists(base_path('lang/gu.json')));

        // Clean up
        File::delete(base_path('lang/gu.json'));
    }
}
