<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_superadmins_can_access_the_logs_page(): void
    {
        foreach ([User::ROLE_NORMAL, User::ROLE_ADMIN] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get(route('admin.logs'))
                ->assertForbidden();

            $this->assertAuthenticatedAs($user);

            if ($role === User::ROLE_ADMIN) {
                $this->get(route('admin.dashboard'))
                    ->assertOk()
                    ->assertDontSee(route('admin.logs'));
            }
        }

        $superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);

        $this->actingAs($superadmin)
            ->get(route('admin.logs'))
            ->assertOk()
            ->assertSee('Application logs')
            ->assertSee('Superadmin only')
            ->assertSee(route('admin.logs'));
    }

    public function test_log_entries_are_paged_and_escaped_for_display(): void
    {
        $superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);
        $fileName = 'application-test-'.bin2hex(random_bytes(6)).'.log';
        $path = storage_path('logs'.DIRECTORY_SEPARATOR.$fileName);
        $lines = [];

        for ($index = 0; $index < 51; $index++) {
            $message = $index === 50
                ? '<script>alert(1)</script>'
                : 'Test log entry '.$index;
            $lines[] = '[2026-12-12 12:00:00] testing.INFO: '.$message;
        }

        File::put($path, implode(PHP_EOL, $lines));

        try {
            $this->actingAs($superadmin)
                ->get(route('admin.logs', ['file' => $fileName]))
                ->assertOk()
                ->assertSee('Page 1 of 2')
                ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
                ->assertDontSee('<script>alert(1)</script>', false);

            $this->get(route('admin.logs', ['file' => $fileName, 'page' => 2]))
                ->assertOk()
                ->assertSee('Page 2 of 2')
                ->assertSee('Test log entry 0')
                ->assertDontSee('Test log entry 50');
        } finally {
            File::delete($path);
        }
    }

    public function test_log_selection_cannot_escape_the_application_log_directory(): void
    {
        $superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);

        $this->actingAs($superadmin)
            ->get(route('admin.logs', ['file' => '../../.env']))
            ->assertNotFound();
    }
}
