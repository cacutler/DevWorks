<?php

namespace App\Http\Controllers;

use App\Models\Testimonials;
use App\Models\User;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TestimonialController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        $testimonials = Testimonials::query()
            ->when($user->role === UserRole::CLIENT, fn ($query) => $query->where('client_id', $user->id))
            ->when($user->role === UserRole::SOFTWARE_DEVELOPER, fn ($query) => $query->where('developer_id', $user->id))
            ->with(['client:id,first_name,last_name,username', 'developer:id,first_name,last_name,username'])
            ->latest()
            ->get();

        return Inertia::render('testimonials/index', ['testimonials' => $testimonials]);
    }

    public function create(Request $request): Response
    {
        $this->authorizeClient($request);

        return Inertia::render('testimonials/create', ['developers' => $this->developers()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeClient($request);
        $validated = $request->validate([
            'developer_id' => ['required', Rule::exists('users', 'id')->where('role', UserRole::SOFTWARE_DEVELOPER->value)],
            'message' => ['required', 'string'],
        ]);

        $testimonial = $request->user()->testimonials()->create($validated);

        return to_route('testimonials.show', $testimonial);
    }

    public function show(Request $request, Testimonials $testimonial): Response
    {
        $this->authorizeCanView($request, $testimonial);

        return Inertia::render('testimonials/show', [
            'testimonial' => $testimonial->load(['client:id,first_name,last_name,username', 'developer:id,first_name,last_name,username']),
        ]);
    }

    public function edit(Request $request, Testimonials $testimonial): Response
    {
        $this->authorizeClientOwns($request, $testimonial);

        return Inertia::render('testimonials/edit', [
            'testimonial' => $testimonial,
            'developers' => $this->developers(),
        ]);
    }

    public function update(Request $request, Testimonials $testimonial): RedirectResponse
    {
        $this->authorizeClientOwns($request, $testimonial);
        $validated = $request->validate([
            'developer_id' => ['required', Rule::exists('users', 'id')->where('role', UserRole::SOFTWARE_DEVELOPER->value)],
            'message' => ['required', 'string'],
        ]);

        $testimonial->update($validated);

        return to_route('testimonials.show', $testimonial);
    }

    public function destroy(Request $request, Testimonials $testimonial): RedirectResponse
    {
        $this->authorizeClientOwns($request, $testimonial);
        $testimonial->delete();

        return to_route('testimonials.index');
    }

    private function authorizeClient(Request $request): void
    {
        abort_unless($request->user()?->role === UserRole::CLIENT, 403);
    }

    private function authorizeClientOwns(Request $request, Testimonials $testimonial): void
    {
        $this->authorizeClient($request);
        abort_unless((int) $testimonial->client_id === $request->user()->id, 403);
    }

    private function authorizeCanView(Request $request, Testimonials $testimonial): void
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        $isClientOwner = $user->role === UserRole::CLIENT && (int) $testimonial->client_id === $user->id;
        $isDeveloperRecipient = $user->role === UserRole::SOFTWARE_DEVELOPER && (int) $testimonial->developer_id === $user->id;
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
