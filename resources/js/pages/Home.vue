<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import RequestsController from '@/actions/App/Http/Controllers/RequestsController';
import ReviewController from '@/actions/App/Http/Controllers/ReviewController';
import TestimonialController from '@/actions/App/Http/Controllers/TestimonialController';
import { Button } from '@/components/ui/button';
import { dashboard, login, register } from '@/routes';

const user = computed(() => usePage().props.auth.user);
const isSignedIn = computed(() => user.value !== null);
const canUseRequests = computed(
    () => user.value?.role === 'client' || user.value?.role === 'software developer',
);

const features = [
    {
        title: 'Project requests',
        description:
            'Post a project, find open opportunities, and keep the request details in one place.',
        href: RequestsController.index().url,
        label: 'Explore requests',
    },
    {
        title: 'Reviews',
        description:
            'Share clear, useful feedback about the developers you have worked with.',
        href: ReviewController.index().url,
        label: 'See reviews',
    },
    {
        title: 'Testimonials',
        description:
            'Highlight great collaboration with a client story others can read.',
        href: TestimonialController.index().url,
        label: 'Read testimonials',
    },
    {
        title: 'Dashboard',
        description:
            'Open your workspace and get to the tools available for your account.',
        href: dashboard().url,
        label: 'Go to dashboard',
    },
];
const visibleFeatures = computed(() =>
    features.filter(
        (feature) =>
            feature.title !== 'Project requests' || !isSignedIn.value || canUseRequests.value,
    ),
);
</script>

<template>
    <Head title="Home" />

    <div class="min-h-screen bg-background text-foreground">
        <header class="border-b">
            <nav
                aria-label="Main navigation"
                class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-4 py-4 md:px-8"
            >
                <Link href="/" class="text-lg font-bold tracking-tight">DevWorks</Link>
                <div class="flex items-center gap-2">
                    <template v-if="isSignedIn">
                        <Button v-if="canUseRequests" variant="ghost" size="sm" as-child>
                            <Link :href="RequestsController.index().url">Requests</Link>
                        </Button>
                        <Button variant="ghost" size="sm" as-child>
                            <Link :href="ReviewController.index().url">Reviews</Link>
                        </Button>
                        <Button variant="ghost" size="sm" as-child>
                            <Link :href="TestimonialController.index().url">Testimonials</Link>
                        </Button>
                        <Button size="sm" as-child>
                            <Link :href="dashboard().url">Dashboard</Link>
                        </Button>
                    </template>
                    <template v-else>
                        <Button variant="ghost" size="sm" as-child>
                            <Link :href="login().url">Log in</Link>
                        </Button>
                        <Button size="sm" as-child>
                            <Link :href="register().url">Create account</Link>
                        </Button>
                    </template>
                </div>
            </nav>
        </header>

        <main>
            <section class="mx-auto grid w-full max-w-6xl gap-10 px-4 py-16 md:px-8 md:py-24 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div class="space-y-7">
                    <p class="inline-flex rounded-full border px-3 py-1 text-sm font-medium text-muted-foreground">
                        A workspace for clients and developers
                    </p>
                    <div class="space-y-4">
                        <h1 class="max-w-3xl text-4xl font-semibold tracking-tight sm:text-5xl lg:text-6xl">
                            Move good projects forward, together.
                        </h1>
                        <p class="max-w-2xl text-lg leading-8 text-muted-foreground">
                            DevWorks brings project requests, developer feedback, and client stories into one place.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <template v-if="isSignedIn">
                            <Button size="lg" as-child>
                                <Link :href="dashboard().url">Open your dashboard</Link>
                            </Button>
                            <Button v-if="canUseRequests" variant="outline" size="lg" as-child>
                                <Link :href="RequestsController.index().url">Browse project requests</Link>
                            </Button>
                        </template>
                        <template v-else>
                            <Button size="lg" as-child>
                                <Link :href="register().url">Get started</Link>
                            </Button>
                            <Button variant="outline" size="lg" as-child>
                                <Link :href="login().url">Log in</Link>
                            </Button>
                        </template>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <article class="rounded-2xl border bg-card p-6 shadow-sm sm:translate-y-5">
                        <p class="text-sm font-medium text-muted-foreground">01 · Connect</p>
                        <h2 class="mt-5 text-xl font-semibold">Find the next right project</h2>
                        <p class="mt-2 text-sm leading-6 text-muted-foreground">
                            Clients can share what they need. Developers can find open requests that fit.
                        </p>
                    </article>
                    <article class="rounded-2xl border bg-card p-6 shadow-sm">
                        <p class="text-sm font-medium text-muted-foreground">02 · Collaborate</p>
                        <h2 class="mt-5 text-xl font-semibold">Keep the details close</h2>
                        <p class="mt-2 text-sm leading-6 text-muted-foreground">
                            Review the scope, budget, and assignment from a single project request.
                        </p>
                    </article>
                    <article class="rounded-2xl border bg-card p-6 shadow-sm sm:translate-y-5">
                        <p class="text-sm font-medium text-muted-foreground">03 · Share</p>
                        <h2 class="mt-5 text-xl font-semibold">Recognize good work</h2>
                        <p class="mt-2 text-sm leading-6 text-muted-foreground">
                            Add a review or testimonial to help strong working relationships stand out.
                        </p>
                    </article>
                    <article class="rounded-2xl border bg-primary p-6 text-primary-foreground shadow-sm">
                        <p class="text-sm font-medium text-primary-foreground/75">Your workspace</p>
                        <h2 class="mt-5 text-xl font-semibold">Start from your dashboard</h2>
                        <p class="mt-2 text-sm leading-6 text-primary-foreground/80">
                            Bring your account’s project and feedback tools together.
                        </p>
                        <Link
                            :href="isSignedIn ? dashboard().url : login().url"
                            class="mt-5 inline-flex text-sm font-semibold underline underline-offset-4"
                        >
                            {{ isSignedIn ? 'Open dashboard' : 'Log in to continue' }}
                        </Link>
                    </article>
                </div>
            </section>

            <section class="border-t bg-muted/30">
                <div class="mx-auto w-full max-w-6xl px-4 py-14 md:px-8 md:py-20">
                    <div class="mb-8 max-w-2xl space-y-3">
                        <p class="text-sm font-medium text-muted-foreground">Explore DevWorks</p>
                        <h2 class="text-3xl font-semibold tracking-tight">The tools for each part of the work</h2>
                        <p class="text-muted-foreground">
                            Choose a space to continue. Sign in or create an account to use the workspace tools.
                        </p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <article
                            v-for="feature in visibleFeatures"
                            :key="feature.title"
                            class="flex flex-col rounded-xl border bg-card p-5"
                        >
                            <h3 class="font-semibold">{{ feature.title }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-6 text-muted-foreground">
                                {{ feature.description }}
                            </p>
                            <Link
                                :href="feature.href"
                                class="mt-5 text-sm font-medium underline decoration-border underline-offset-4 hover:decoration-foreground"
                            >
                                {{ feature.label }}
                            </Link>
                        </article>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-6 text-sm text-muted-foreground sm:flex-row sm:items-center sm:justify-between md:px-8">
                <p>DevWorks · A place for good work to happen.</p>
                <div class="flex gap-4">
                    <Link :href="login().url" class="hover:text-foreground">Log in</Link>
                    <Link :href="register().url" class="hover:text-foreground">Register</Link>
                </div>
            </div>
        </footer>
    </div>
</template>
