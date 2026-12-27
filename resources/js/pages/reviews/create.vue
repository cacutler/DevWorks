<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import ReviewController from '@/actions/App/Http/Controllers/ReviewController';
import ReviewForm from '@/components/ReviewForm.vue';
import { Button } from '@/components/ui/button';

type Developer = {
    id: number;
    first_name: string;
    last_name: string;
    username: string;
};

defineProps<{ developers: Developer[] }>();
</script>

<template>
    <Head title="Write a review" />

    <main class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-8">
        <div class="space-y-2">
            <Button variant="ghost" size="sm" class="-ml-3" as-child>
                <Link :href="ReviewController.index().url">← All reviews</Link>
            </Button>
            <p class="text-sm font-medium text-muted-foreground">Feedback</p>
            <h1 class="text-3xl font-semibold tracking-tight">Write a review</h1>
            <p class="text-muted-foreground">
                Share your experience working with a developer. Your review will be visible to them.
            </p>
        </div>

        <section class="rounded-xl border bg-card p-5 shadow-sm md:p-7">
            <ReviewForm
                :action="ReviewController.store().url"
                method="post"
                :developers="developers"
            />
        </section>
    </main>
</template>
