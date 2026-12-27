<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import TestimonialController from '@/actions/App/Http/Controllers/TestimonialController';
import { Button } from '@/components/ui/button';

type Person = {
    id: number;
    first_name: string;
    last_name: string;
    username: string;
};

type Testimonial = {
    id: number;
    message: string;
    created_at: string;
    client: Person;
    developer: Person;
};

defineProps<{ testimonials: Testimonial[] }>();

const user = computed(() => usePage().props.auth.user);
const canCreateTestimonial = computed(() => user.value?.role === 'client');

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
    <Head title="Testimonials" />

    <main class="mx-auto flex w-full max-w-5xl flex-col gap-8 p-4 md:p-8">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-2">
                <p class="text-sm font-medium text-muted-foreground">Client stories</p>
                <h1 class="text-3xl font-semibold tracking-tight">Testimonials</h1>
                <p class="max-w-2xl text-muted-foreground">
                    Read the experiences clients have shared about working with developers.
                </p>
            </div>
            <Button v-if="canCreateTestimonial" as-child>
                <Link :href="TestimonialController.create().url">Share a testimonial</Link>
            </Button>
        </header>

        <section v-if="testimonials.length" class="grid gap-4 md:grid-cols-2">
            <article
                v-for="testimonial in testimonials"
                :key="testimonial.id"
                class="flex flex-col gap-5 rounded-xl border bg-card p-5 shadow-sm"
            >
                <p class="flex-1 whitespace-pre-wrap text-sm leading-7">“{{ testimonial.message }}”</p>
                <div class="flex items-end justify-between gap-3 border-t pt-4">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold">{{ displayName(testimonial.client) }}</p>
                        <p class="truncate text-xs text-muted-foreground">
                            Client of {{ displayName(testimonial.developer) }} · {{ formattedDate(testimonial.created_at) }}
                        </p>
                    </div>
                    <Button variant="outline" size="sm" as-child>
                        <Link :href="TestimonialController.show(testimonial.id).url">Read</Link>
                    </Button>
                </div>
            </article>
        </section>

        <section v-else class="rounded-xl border border-dashed p-10 text-center">
            <h2 class="font-semibold">No testimonials yet</h2>
            <p class="mt-2 text-sm text-muted-foreground">
                Client testimonials will appear here when they share their experience.
            </p>
            <Button v-if="canCreateTestimonial" class="mt-5" as-child>
                <Link :href="TestimonialController.create().url">Share the first testimonial</Link>
            </Button>
        </section>
    </main>
</template>
