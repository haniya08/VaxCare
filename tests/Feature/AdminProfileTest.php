<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('users');
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('role')->default('parent');
            $table->timestamps();
        });

        $profileImageMigration = require database_path(
            'migrations/2026_12_14_120000_add_profile_image_to_users_table.php'
        );
        $profileImageMigration->up();
    }

    public function test_admin_can_view_profile_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('Admin Profile')
            ->assertSee('Change Password');
    }

    public function test_non_admin_cannot_access_admin_profile(): void
    {
        $user = User::factory()->create(['role' => 'parent']);

        $this->actingAs($user)
            ->get(route('admin.profile.edit'))
            ->assertForbidden();
    }

    public function test_admin_can_update_profile_and_upload_a_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Alex Admin',
                'email' => 'alex.admin@example.test',
                'profile_image' => UploadedFile::fake()->createWithContent(
                    'admin.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
                ),
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $admin->refresh();

        $this->assertSame('Alex Admin', $admin->name);
        $this->assertSame('alex.admin@example.test', $admin->email);
        $this->assertNotNull($admin->profile_image);
        Storage::disk('public')->assertExists($admin->profile_image);
    }

    public function test_password_change_requires_the_correct_current_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('old-password'),
        ]);

        $this->actingAs($admin)
            ->put(route('admin.profile.password'), [
                'current_password' => 'incorrect-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('old-password', $admin->refresh()->password));

        $this->put(route('admin.profile.password'), [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('password_success');

        $this->assertTrue(Hash::check('new-password', $admin->refresh()->password));
    }
}