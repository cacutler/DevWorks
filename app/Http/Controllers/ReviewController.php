<?php

namespace App\Http\Controllers;

use App\Models\Reviews;
use App\Models\User;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ReviewController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        $reviews = Reviews::query()
            ->when($user->role === UserRole::CLIENT, fn ($query) => $query->where('client_id', $user->id))
            ->when($user->role === UserRole::SOFTWARE_DEVELOPER, fn ($query) => $query->where('developer_id', $user->id))
            ->with(['client:id,first_name,last_name,username', 'developer:id,first_name,last_name,username'])
            ->latest()
            ->get();

        return Inertia::render('reviews/index', ['reviews' => $reviews]);
    }

    public function create(Request $request): Response
    {
        $this->authorizeClient($request);

        return Inertia::render('reviews/create', ['developers' => $this->developers()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeClient($request);
        $validated = $request->validate([
            'developer_id' => ['required', Rule::exists('users', 'id')->where('role', UserRole::SOFTWARE_DEVELOPER->value)],
            'message' => ['required', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
        ]);

        $review = $request->user()->reviews()->create($validated);

        return to_route('reviews.show', $review);
    }

    public function show(Request $request, Reviews $review): Response
    {
        $this->authorizeCanView($request, $review);

        return Inertia::render('reviews/show', [
            'review' => $review->load(['client:id,first_name,last_name,username', 'developer:id,first_name,last_name,username']),
        ]);
    }

    public function edit(Request $request, Reviews $review): Response
    {
        $this->authorizeClientOwns($request, $review);

        return Inertia::render('reviews/edit', [
            'review' => $review,
            'developers' => $this->developers(),
        ]);
    }

    public function update(Request $request, Reviews $review): RedirectResponse
    {
        $this->authorizeClientOwns($request, $review);
        $validated = $request->validate([
            'developer_id' => ['required', Rule::exists('users', 'id')->where('role', UserRole::SOFTWARE_DEVELOPER->value)],
            'message' => ['required', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
        ]);

        $review->update($validated);

        return to_route('reviews.show', $review);
    }

    public function destroy(Request $request, Reviews $review): RedirectResponse
    {
        $this->authorizeClientOwns($request, $review);
        $review->delete();

        return to_route('reviews.index');
    }

    private function authorizeClient(Request $request): void
    {
        abort_unless($request->user()?->role === UserRole::CLIENT, 403);
    }

    private function authorizeClientOwns(Request $request, Reviews $review): void
    {
        $this->authorizeClient($request);
        abort_unless((int) $review->client_id === $request->user()->id, 403);
    }

    private function authorizeCanView(Request $request, Reviews $review): void
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        $isClientOwner = $user->role === UserRole::CLIENT && (int) $review->client_id === $user->id;
        $isDeveloperRecipient = $user->role === UserRole::SOFTWARE_DEVELOPER && (int) $review->developer_id === $user->id;
        abort_unless($isClientOwner || $isDeveloperRecipient || $user->role === UserRole::ADMIN, 403);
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
