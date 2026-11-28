<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebsiteWorkflowTest extends TestCase
{
  use RefreshDatabase;
  protected function setUp(): void
  {
    parent::setUp();

    $this->withoutMiddleware(
      \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class
    );
  }
  public function test_draft_requires_confirmed_facts_and_publishing(): void
  {
    config(['website_ai.key' => 'test-only', 'website_ai.model' => 'test']);
    Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => json_encode(['hero' => 'Welcome', 'contact' => 'Contact us'])]]]]]], 200)]);
    $owner = User::factory()->create();
    $this->actingAs($owner)->post('/projects', ['name' => 'Example Business', 'city' => 'Example City'])->assertRedirect();
    $p = DB::table('website_projects')->first();
    $path = '/projects/' . $p->id;
    $this->post($path . '/generate')
      ->assertRedirect()
      ->assertSessionHasErrors('generation');
    $this->get('/sites/' . $p->slug)->assertNotFound();
    $this->post($path . '/facts', ['name' => 'Example Business', 'phone' => '123', 'confirmed' => 1])->assertRedirect();
    $this->post($path . '/generate')->assertRedirect();
    $this->get('/sites/' . $p->slug)->assertNotFound();
    $this->post($path . '/publish', ['confirmed' => 1])->assertRedirect();
    $this->get('/sites/' . $p->slug)->assertOk()->assertSee('Example Business');
    $this->post($path . '/sections/contact', ['heading' => 'Contact', 'values' => ['phone' => '456'], 'confirmed' => 1])->assertRedirect();
    $this->get('/sites/' . $p->slug)->assertSee('123')->assertDontSee('456');
    $this->post($path . '/publish', ['confirmed' => 1])->assertRedirect();
    $this->get('/sites/' . $p->slug)->assertSee('456');
    $this->post($path . '/unpublish')->assertRedirect();
    $this->get('/sites/' . $p->slug)->assertNotFound();
  }
  public function test_projects_are_private_to_owner(): void
  {
    $this->actingAs(User::factory()->create())->post('/projects', ['name' => 'Private'])->assertRedirect();
    $p = DB::table('website_projects')->first();
    $this->actingAs(User::factory()->create())->get('/projects/' . $p->id)->assertNotFound();
  }
  public function test_unapproved_ai_heading_cannot_be_rendered(): void
  {
    config(['website_ai.key' => 'test-only', 'website_ai.model' => 'test']);
    Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => '{"hero":"Best award-winning business"}']]]]]], 200)]);
    $draft = app(\App\Services\WebsiteAI::class)->generate(['name' => 'Example']);
    $this->assertSame('Welcome', $draft['hero']['heading']);
    $this->assertSame(['name' => 'Example'], $draft['hero']['values']);
  }
}
