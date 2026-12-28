<?php

namespace Tests\Feature;

use App\Enums\QuoteStatus;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_slugs_are_unique_and_stay_stable(): void
    {
        [$first, $second] = Service::factory(2)->create(['name' => 'Portes métalliques']);

        $this->assertSame(['portes-metalliques', 'portes-metalliques-2'], [$first->slug, $second->slug]);

        $first->update(['name' => 'Autre nom']);
        $this->assertSame('portes-metalliques', $first->fresh()->slug);
    }

    public function test_a_service_with_projects_cannot_be_deleted(): void
    {
        $project = Project::factory()->create();

        $this->expectException(QueryException::class);
        $project->service->delete();
    }

    public function test_deleting_a_service_keeps_quote_requests(): void
    {
        $service = Service::factory()->create();
        $quote = QuoteRequest::factory()->create(['service_id' => $service->id, 'service_name' => $service->name]);

        $service->delete();

        $this->assertNull($quote->fresh()->service_id);
        $this->assertSame($service->name, $quote->fresh()->service_name);
    }

    public function test_only_published_projects_of_published_services_are_visible(): void
    {
        $visible = Project::factory()->create();
        Project::factory()->draft()->create();
        Project::factory()->for(Service::factory()->draft())->create();

        $this->assertSame([$visible->id], Project::published()->pluck('id')->all());
    }

    public function test_the_cover_is_the_first_image_in_display_order(): void
    {
        $project = Project::factory()->create();
        ProjectImage::factory()->for($project)->create(['sort_order' => 2]);
        $first = ProjectImage::factory()->for($project)->create(['sort_order' => 1]);
        ProjectImage::factory()->create();

        $this->assertTrue($project->cover->is($first));
        $this->assertTrue(Project::with('cover')->find($project->id)->cover->is($first));
        $this->assertTrue($project->images->first()->is($first));
    }

    public function test_a_quote_request_starts_as_new_with_a_unique_reference(): void
    {
        $quotes = QuoteRequest::factory(2)->create();

        $this->assertSame(QuoteStatus::New, $quotes[0]->fresh()->status);
        $this->assertMatchesRegularExpression('/^AM-[A-Z0-9]{8}$/', $quotes[0]->reference);
        $this->assertNotSame($quotes[0]->reference, $quotes[1]->reference);
    }

    public function test_admin_role_cannot_be_mass_assigned(): void
    {
        $this->expectException(MassAssignmentException::class);
        User::factory()->create()->fill(['is_admin' => true]);
    }

    public function test_policies_only_allow_administrators(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create()->fresh();

        foreach ([Service::factory()->create(), Project::factory()->create(), QuoteRequest::factory()->create()] as $model) {
            foreach (['view', 'update', 'delete'] as $ability) {
                $this->assertTrue($admin->can($ability, $model));
                $this->assertFalse($user->can($ability, $model));
            }
            $this->assertTrue($admin->can('viewAny', $model::class));
            $this->assertFalse($user->can('create', $model::class));
        }
    }
}
