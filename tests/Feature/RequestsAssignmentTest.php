<?php

use App\Models\Requests as ProjectRequest;
use App\Models\User;
use App\UserRole;

beforeEach(function () {
    $this->withSession(['_token' => 'assignment-test-token']);
    $this->withHeader('X-CSRF-TOKEN', 'assignment-test-token');
});

function createAssignmentUser(UserRole $role): User
{
    static $sequence = 0;
    $sequence++;

    return User::create([
        'first_name' => 'Test',
        'middle_name' => '',
        'last_name' => 'User',
        'email' => "assignment-{$sequence}@example.test",
        'username' => "assignment-{$sequence}",
        'password' => 'password',
        'role' => $role,
    ]);
}

function createProjectRequest(User $client, ?int $developerId = null): ProjectRequest
{
    return $client->requests()->create([
        'developer_id' => $developerId,
        'project_title' => 'Example project',
        'project_description' => 'Project details',
    ]);
}

test('a developer can claim an unassigned request', function () {
    $client = createAssignmentUser(UserRole::CLIENT);
    $developer = createAssignmentUser(UserRole::SOFTWARE_DEVELOPER);
    $projectRequest = createProjectRequest($client);

    $this->actingAs($developer)
        ->post(route('requests.claim', $projectRequest))
        ->assertRedirect(route('requests.show', $projectRequest));

    expect($projectRequest->fresh()->developer_id)->toBe($developer->id);
});

test('a developer cannot claim a request already assigned to another developer', function () {
    $client = createAssignmentUser(UserRole::CLIENT);
    $assignedDeveloper = createAssignmentUser(UserRole::SOFTWARE_DEVELOPER);
    $otherDeveloper = createAssignmentUser(UserRole::SOFTWARE_DEVELOPER);
    $projectRequest = createProjectRequest($client, $assignedDeveloper->id);

    $this->actingAs($otherDeveloper)
        ->post(route('requests.claim', $projectRequest))
        ->assertConflict();

    expect($projectRequest->fresh()->developer_id)->toBe($assignedDeveloper->id);
});

test('a client cannot use the developer claim action', function () {
    $client = createAssignmentUser(UserRole::CLIENT);
    $owner = createAssignmentUser(UserRole::CLIENT);
    $projectRequest = createProjectRequest($owner);

    $this->actingAs($client)
        ->post(route('requests.claim', $projectRequest))
        ->assertForbidden();

    expect($projectRequest->fresh()->developer_id)->toBeNull();
});

test('a client can assign their request to a developer', function () {
    $client = createAssignmentUser(UserRole::CLIENT);
    $developer = createAssignmentUser(UserRole::SOFTWARE_DEVELOPER);
    $projectRequest = createProjectRequest($client);

    $this->actingAs($client)
        ->put(route('requests.update', $projectRequest), [
            'project_title' => $projectRequest->project_title,
            'project_description' => $projectRequest->project_description,
            'lower_bound' => null,
            'upper_bound' => null,
            'pay_rate' => null,
            'developer_id' => $developer->id,
        ])
        ->assertRedirect(route('requests.show', $projectRequest));

    expect($projectRequest->fresh()->developer_id)->toBe($developer->id);
});

test('clients cannot assign requests to users who are not developers', function () {
    $client = createAssignmentUser(UserRole::CLIENT);
    $otherClient = createAssignmentUser(UserRole::CLIENT);
    $projectRequest = createProjectRequest($client);

    $this->actingAs($client)
        ->put(route('requests.update', $projectRequest), [
            'project_title' => $projectRequest->project_title,
            'project_description' => $projectRequest->project_description,
            'lower_bound' => null,
            'upper_bound' => null,
            'pay_rate' => null,
            'developer_id' => $otherClient->id,
        ])
        ->assertSessionHasErrors('developer_id');

    expect($projectRequest->fresh()->developer_id)->toBeNull();
});

test('a client cannot change another clients request assignment', function () {
    $owner = createAssignmentUser(UserRole::CLIENT);
    $otherClient = createAssignmentUser(UserRole::CLIENT);
    $developer = createAssignmentUser(UserRole::SOFTWARE_DEVELOPER);
    $projectRequest = createProjectRequest($owner);

    $this->actingAs($otherClient)
        ->put(route('requests.update', $projectRequest), [
            'project_title' => $projectRequest->project_title,
            'project_description' => $projectRequest->project_description,
            'developer_id' => $developer->id,
        ])
        ->assertForbidden();

    expect($projectRequest->fresh()->developer_id)->toBeNull();
});
