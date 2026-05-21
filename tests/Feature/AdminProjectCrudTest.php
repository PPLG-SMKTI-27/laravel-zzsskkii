<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_read_update_and_delete_own_project(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $createPayload = [
            'name' => 'Project Alpha',
            'description' => 'Deskripsi project alpha',
            'category' => 'Web App',
            'technologies' => 'Laravel, Tailwind, MySQL',
            'status' => 'Active',
        ];

        $this->post(route('admin.projects.store'), $createPayload)
            ->assertRedirect('/dashboard')
            ->assertSessionHas('success');

        $createdProject = Project::query()->where('user_id', $user->id)->first();

        $this->assertNotNull($createdProject);
        $this->assertSame('Project Alpha', $createdProject->name);
        $this->assertSame('Project Alpha', $createdProject->title);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Project Alpha');

        $updatePayload = [
            'name' => 'Project Alpha Revised',
            'description' => 'Deskripsi project alpha revisi',
            'category' => 'Web Platform',
            'technologies' => 'Laravel, Tailwind, Redis',
            'status' => 'In Development',
        ];

        $this->put(route('admin.projects.update', $createdProject), $updatePayload)
            ->assertRedirect('/dashboard')
            ->assertSessionHas('success');

        $createdProject->refresh();
        $this->assertSame('Project Alpha Revised', $createdProject->name);
        $this->assertSame('Project Alpha Revised', $createdProject->title);
        $this->assertSame('In Development', $createdProject->status);

        $this->delete(route('admin.projects.destroy', $createdProject))
            ->assertRedirect('/dashboard')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('projects', [
            'id' => $createdProject->id,
        ]);
    }

    public function test_create_and_edit_pages_are_accessible_for_owner(): void
    {
        $user = User::factory()->create();
        $project = Project::query()->create([
            'title' => 'Project Owner',
            'name' => 'Project Owner',
            'description' => 'Deskripsi owner project',
            'category' => 'Web',
            'technologies' => ['Laravel'],
            'status' => 'Active',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $this->get(route('admin.projects.create'))
            ->assertOk()
            ->assertSee('Tambah Proyek Baru');

        $this->get(route('admin.projects.edit', $project))
            ->assertOk()
            ->assertSee('Edit Proyek');
    }
}
