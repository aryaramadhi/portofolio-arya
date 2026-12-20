<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotificationJob;
use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;


class PortfolioFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createProject(string $title, ?Category $category = null, string $status = 'published'): Project
    {
        $category ??= Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

        return Project::create([
            'category_id' => $category->id,
            'title' => $title,
            'slug' => str()->slug($title),
            'summary' => "Ringkasan {$title}",
            'description' => "Deskripsi lengkap {$title}",
            'status' => $status,
        ]);
    }

    public function test_home_page_loads_successfully(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_projects_page_displays_paginated_published_projects(): void
    {
        $category = Category::create(['name' => 'Web', 'slug' => 'web']);
        for ($i = 1; $i <= 8; $i++) {
            $this->createProject("Project {$i}", $category);
        }

        $response = $this->get('/projects');
        $response->assertStatus(200);
        $response->assertViewHas('projects', fn ($p) => $p->count() === 6 && $p->total() === 8);
    }

    public function test_projects_search_and_category_filter_work(): void
    {
        $web = Category::create(['name' => 'Web', 'slug' => 'web']);
        $mobile = Category::create(['name' => 'Mobile', 'slug' => 'mobile']);

        $this->createProject('Laravel CMS', $web);
        $this->createProject('Kotlin App', $mobile);

        $response = $this->get('/projects?search=Laravel&category=web');
        $response->assertStatus(200);
        $response->assertSee('Laravel CMS');
        $response->assertDontSee('Kotlin App');
    }

    public function test_guest_cannot_access_admin_projects(): void
    {
        $this->get('/admin/projects')->assertRedirect('/admin/login');
    }

    public function test_authenticated_admin_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertStatus(200);
    }

    public function test_contact_form_stores_message_and_dispatches_job(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => 'Arya Tester',
            'email' => 'arya@example.com',
            'subject' => 'Halo',
            'message' => 'Ini pesan pengujian otomatis.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('messages', ['email' => 'arya@example.com']);
        Queue::assertPushed(SendContactNotificationJob::class);
    }

    public function test_api_items_returns_json_structure(): void
    {
        $this->createProject('API Sample Project');

        $this->getJson('/api/items')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    ['id', 'title', 'slug', 'summary', 'category', 'technologies'],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_api_categories_returns_json(): void
    {
        Category::create(['name' => 'Data Analysis', 'slug' => 'data-analysis']);

        $this->getJson('/api/categories')
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'Data Analysis']);
    }
}