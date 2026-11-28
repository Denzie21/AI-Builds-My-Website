<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WebsiteInquiryTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();

    $this->withoutMiddleware(
      \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class
    );
  }
  private function project(User $owner, bool $published = true): int
  {
    $sections = ['hero' => ['heading' => 'Welcome', 'values' => ['name' => 'Sample business', 'city' => 'Sample city']]];
    return DB::table('website_projects')->insertGetId(['user_id' => $owner->id, 'slug' => 'sample-business', 'name' => 'Sample business', 'links' => '[]', 'files' => '[]', 'draft' => json_encode($sections), 'published' => $published ? json_encode(['sections' => $sections, 'photos' => []]) : null, 'published_at' => $published ? now() : null, 'created_at' => now(), 'updated_at' => now()]);
  }
  public function test_visitor_can_send_inquiry_and_owner_can_read_it(): void
  {
    $owner = User::factory()->create();
    $id = $this->project($owner);
    $this->get('/sites/sample-business')->assertOk()->assertSee('Send an inquiry');
    $this->post('/sites/sample-business/inquiries', ['name' => 'Test Visitor', 'email' => 'visitor@example.test', 'message' => 'Sample message', 'consent' => '1'])->assertRedirect(route('public.site', 'sample-business') . '#inquiry');
    $this->assertDatabaseHas('website_inquiries', ['website_project_id' => $id, 'message' => 'Sample message']);
    $this->actingAs(User::factory()->create())->get('/projects/' . $id . '/inquiries')->assertNotFound();
    $this->actingAs($owner)->get('/projects/' . $id . '/inquiries')->assertOk()->assertSee('Sample message');
  }
  public function test_unpublished_site_cannot_receive_inquiries(): void
  {
    $this->project(User::factory()->create(), false);
    $this->post('/sites/sample-business/inquiries', ['name' => 'Test Visitor', 'email' => 'visitor@example.test', 'message' => 'Sample message', 'consent' => '1'])->assertNotFound();
    $this->assertDatabaseCount('website_inquiries', 0);
  }
  public function test_invalid_inquiry_is_not_saved(): void
  {
    $this->project(User::factory()->create());
    $this->from('/sites/sample-business')->post('/sites/sample-business/inquiries', ['name' => '', 'email' => 'bad', 'message' => '', 'consent' => '0'])->assertSessionHasErrors(['name', 'email', 'message', 'consent']);
    $this->assertDatabaseCount('website_inquiries', 0);
  }
}
