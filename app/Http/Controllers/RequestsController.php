<?php

namespace App\Http\Controllers;

use App\Models\Requests as ProjectRequest;
use App\Models\User;
use App\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class RequestsController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        abort_unless($user !== null, 403);
        abort_unless(
            in_array($user->role, [UserRole::CLIENT, UserRole::SOFTWARE_DEVELOPER], true),
            403,
        );

        $requests = ProjectRequest::query()
            ->when(
                $user->role === UserRole::CLIENT,
                fn (Builder $query) => $query->whereBelongsTo($user, 'client'),
                fn (Builder $query) => $query->where(function (Builder $query) use ($user): void {
                    $query->whereNull('developer_id')->orWhereBelongsTo($user, 'developer');
                }),
            )
            ->with(['client:id,first_name,last_name,username', 'developer:id,first_name,last_name,username'])
            ->latest()
            ->get();

        return Inertia::render('requests/index', ['requests' => $requests]);
    }

    public function create(Request $request): Response
    {
        $this->authorizeClient($request);

        return Inertia::render('requests/create', [
            'developers' => $this->developers(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeClient($request);

        $validated = $request->validate([
            'project_title' => ['required', 'string', 'max:255'],
            'project_description' => ['nullable', 'string'],
            'lower_bound' => ['nullable', 'numeric', 'min:0'],
            'upper_bound' => ['nullable', 'numeric', 'min:0', 'gte:lower_bound'],
            'pay_rate' => ['nullable', 'numeric', 'min:0'],
            'developer_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', UserRole::SOFTWARE_DEVELOPER->value),
            ],
        ]);

        $request->user()->requests()->create($validated);

        return to_route('requests.index');
    }

    public function show(Request $request, ProjectRequest $requestRecord): Response
    {
        $this->authorizeCanView($request, $requestRecord);

        return Inertia::render('requests/show', [
            'request' => $requestRecord->load([
                'client:id,first_name,last_name,username',
                'developer:id,first_name,last_name,username',
            ]),
        ]);
    }

    public function edit(Request $request, ProjectRequest $requestRecord): Response
    {
        $this->authorizeClientOwns($request, $requestRecord);

        return Inertia::render('requests/edit', [
            'request' => $requestRecord,
            'developers' => $this->developers(),
        ]);
    }

    public function update(Request $request, ProjectRequest $requestRecord): RedirectResponse
    {
        $this->authorizeClientOwns($request, $requestRecord);

        $validated = $request->validate([
            'project_title' => ['required', 'string', 'max:255'],
            'project_description' => ['nullable', 'string'],
            'lower_bound' => ['nullable', 'numeric', 'min:0'],
            'upper_bound' => ['nullable', 'numeric', 'min:0', 'gte:lower_bound'],
            'pay_rate' => ['nullable', 'numeric', 'min:0'],
            'developer_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', UserRole::SOFTWARE_DEVELOPER->value),
            ],
        ]);

        $requestRecord->update($validated);

        return to_route('requests.show', $requestRecord);
    }

    public function destroy(Request $request, ProjectRequest $requestRecord): RedirectResponse
    {
        $this->authorizeClientOwns($request, $requestRecord);

        $requestRecord->delete();

        return to_route('requests.index');
    }

    public function claim(Request $request, ProjectRequest $requestRecord): RedirectResponse
    {
        $this->authorizeDeveloper($request);

        $claimed = ProjectRequest::query()
            ->whereKey($requestRecord->getKey())
            ->whereNull('developer_id')
            ->update(['developer_id' => $request->user()->id]);

        abort_unless($claimed > 0, 409, 'This request has already been assigned.');

        return to_route('requests.show', $requestRecord);
    }

    private function authorizeClient(Request $request): void
    {
        abort_unless($request->user()?->role === UserRole::CLIENT, 403);
    }

    private function authorizeDeveloper(Request $request): void
    {
        abort_unless($request->user()?->role === UserRole::SOFTWARE_DEVELOPER, 403);
    }

    private function authorizeClientOwns(Request $request, ProjectRequest $requestRecord): void
    {
        $this->authorizeClient($request);

        abort_unless((int) $requestRecord->client_id === $request->user()->id, 403);
    }

    private function authorizeCanView(Request $request, ProjectRequest $requestRecord): void
    {
        $user = $request->user();

        abort_unless($user !== null, 403);

        $isClientOwner = $user->role === UserRole::CLIENT && (int) $requestRecord->client_id === $user->id;
        $isDeveloperViewer = $user->role === UserRole::SOFTWARE_DEVELOPER
            && ($requestRecord->developer_id === null || (int) $requestRecord->developer_id === $user->id);

        abort_unless($isClientOwner || $isDeveloperViewer, 403);
    }

    private function developers(): array
    {
        return User::query()
            ->where('role', UserRole::SOFTWARE_DEVELOPER->value)
            ->orderBy('username')
            ->get(['id', 'first_name', 'last_name', 'username'])
            ->all();
    }
}
