<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import TestimonialController from '@/actions/App/Http/Controllers/TestimonialController';
import TestimonialForm from '@/components/TestimonialForm.vue';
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
    <Head title="Share a testimonial" />

    <main class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-8">
        <div class="space-y-2">
            <Button variant="ghost" size="sm" class="-ml-3" as-child>
                <Link :href="TestimonialController.index().url">← All testimonials</Link>
            </Button>
            <p class="text-sm font-medium text-muted-foreground">Client stories</p>
            <h1 class="text-3xl font-semibold tracking-tight">Share a testimonial</h1>
            <p class="text-muted-foreground">Tell others what it was like to work with a developer.</p>
        </div>

        <section class="rounded-xl border bg-card p-5 shadow-sm md:p-7">
            <TestimonialForm
                :action="TestimonialController.store().url"
                method="post"
                :developers="developers"
            />
        </section>
    </main>
</template>
