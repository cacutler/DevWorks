<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ReviewController from '@/actions/App/Http/Controllers/ReviewController';
import { Button } from '@/components/ui/button';

type Person = {
    id: number;
    first_name: string;
    last_name: string;
    username: string;
};

type Review = {
    id: number;
    message: string;
    rating: number | null;
    created_at: string;
    client: Person;
    developer: Person;
};

defineProps<{ reviews: Review[] }>();

const user = computed(() => usePage().props.auth.user);
const canCreateReview = computed(() => user.value?.role === 'client');

function displayName(person: Person): string {
    return `${person.first_name} ${person.last_name}`.trim() || person.username;
}

function formattedDate(date: string): string {
    return new Date(date).toLocaleDateString(undefined, {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
}
</script>

<template>
    <Head title="Reviews" />

    <main class="mx-auto flex w-full max-w-5xl flex-col gap-8 p-4 md:p-8">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-2">
                <p class="text-sm font-medium text-muted-foreground">Feedback</p>
                <h1 class="text-3xl font-semibold tracking-tight">Reviews</h1>
                <p class="max-w-2xl text-muted-foreground">
                    See the feedback clients have shared with their developers.
                </p>
            </div>
            <Button v-if="canCreateReview" as-child>
                <Link :href="ReviewController.create().url">Write a review</Link>
            </Button>
        </header>

        <section v-if="reviews.length" class="grid gap-4">
            <article
                v-for="review in reviews"
                :key="review.id"
                class="rounded-xl border bg-card p-5 shadow-sm"
            >
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0 space-y-3">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <h2 class="font-semibold">{{ displayName(review.developer) }}</h2>
                            <span v-if="review.rating" class="text-sm font-medium text-amber-600" :aria-label="`${review.rating} out of 5 stars`">
                                {{ '★'.repeat(review.rating) }}<span class="text-muted-foreground">{{ '☆'.repeat(5 - review.rating) }}</span>
                            </span>
                            <span v-else class="text-sm text-muted-foreground">No rating</span>
                        </div>
                        <p class="whitespace-pre-wrap text-sm leading-6 text-muted-foreground">{{ review.message }}</p>
                        <p class="text-xs text-muted-foreground">
                            From {{ displayName(review.client) }} · {{ formattedDate(review.created_at) }}
                        </p>
                    </div>
                    <Button variant="outline" size="sm" as-child>
                        <Link :href="ReviewController.show(review.id).url">View review</Link>
                    </Button>
                </div>
            </article>
        </section>

        <section v-else class="rounded-xl border border-dashed p-10 text-center">
            <h2 class="font-semibold">No reviews yet</h2>
            <p class="mt-2 text-sm text-muted-foreground">
                Reviews will appear here after a client shares feedback.
            </p>
            <Button v-if="canCreateReview" class="mt-5" as-child>
                <Link :href="ReviewController.create().url">Write the first review</Link>
            </Button>
        </section>
    </main>
</template>
