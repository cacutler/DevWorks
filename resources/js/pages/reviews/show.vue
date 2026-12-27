<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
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
    client_id: number;
    developer_id: number;
    message: string;
    rating: number | null;
    created_at: string;
    updated_at: string;
    client: Person;
    developer: Person;
};

const props = defineProps<{ review: Review }>();
const user = computed(() => usePage().props.auth.user);
const canEdit = computed(
    () => user.value?.role === 'client' && user.value.id === props.review.client_id,
);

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

function deleteReview(): void {
    if (!window.confirm('Delete this review? This action cannot be undone.')) {
        return;
    }

    router.delete(ReviewController.destroy(props.review.id).url);
}
</script>

<template>
    <Head :title="`Review for ${displayName(review.developer)}`" />

    <main class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-8">
        <div class="space-y-2">
            <Button variant="ghost" size="sm" class="-ml-3" as-child>
                <Link :href="ReviewController.index().url">← All reviews</Link>
            </Button>
            <p class="text-sm font-medium text-muted-foreground">Client feedback</p>
            <h1 class="text-3xl font-semibold tracking-tight">Review for {{ displayName(review.developer) }}</h1>
        </div>

        <article class="space-y-6 rounded-xl border bg-card p-5 shadow-sm md:p-8">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b pb-5">
                <div>
                    <p class="font-medium">{{ displayName(review.client) }}</p>
                    <p class="text-sm text-muted-foreground">{{ formattedDate(review.created_at) }}</p>
                </div>
                <div v-if="review.rating" class="text-lg font-semibold text-amber-600" :aria-label="`${review.rating} out of 5 stars`">
                    {{ '★'.repeat(review.rating) }}<span class="text-muted-foreground">{{ '☆'.repeat(5 - review.rating) }}</span>
                    <span class="ml-2 text-sm text-muted-foreground">{{ review.rating }}/5</span>
                </div>
                <span v-else class="text-sm text-muted-foreground">No rating provided</span>
            </div>

            <p class="whitespace-pre-wrap text-base leading-7">{{ review.message }}</p>

            <div v-if="canEdit" class="flex flex-wrap gap-3 border-t pt-5">
                <Button as-child>
                    <Link :href="ReviewController.edit(review.id).url">Edit review</Link>
                </Button>
                <Button variant="destructive" @click="deleteReview">Delete review</Button>
            </div>
        </article>
    </main>
</template>
