<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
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
    client_id: number;
    developer_id: number;
    message: string;
    created_at: string;
    client: Person;
    developer: Person;
};

const props = defineProps<{ testimonial: Testimonial }>();
const user = computed(() => usePage().props.auth.user);
const canEdit = computed(
    () => user.value?.role === 'client' && user.value.id === props.testimonial.client_id,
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

function deleteTestimonial(): void {
    if (!window.confirm('Delete this testimonial? This action cannot be undone.')) {
        return;
    }

    router.delete(TestimonialController.destroy(props.testimonial.id).url);
}
</script>

<template>
    <Head :title="`Testimonial for ${displayName(testimonial.developer)}`" />

    <main class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-8">
        <div class="space-y-2">
            <Button variant="ghost" size="sm" class="-ml-3" as-child>
                <Link :href="TestimonialController.index().url">← All testimonials</Link>
            </Button>
            <p class="text-sm font-medium text-muted-foreground">Client story</p>
            <h1 class="text-3xl font-semibold tracking-tight">Testimonial for {{ displayName(testimonial.developer) }}</h1>
        </div>

        <article class="space-y-6 rounded-xl border bg-card p-5 shadow-sm md:p-8">
            <blockquote class="whitespace-pre-wrap text-lg leading-8">
                “{{ testimonial.message }}”
            </blockquote>

            <div class="flex flex-wrap items-end justify-between gap-3 border-t pt-5">
                <div>
                    <p class="font-semibold">{{ displayName(testimonial.client) }}</p>
                    <p class="text-sm text-muted-foreground">Client · {{ formattedDate(testimonial.created_at) }}</p>
                </div>
                <div v-if="canEdit" class="flex flex-wrap gap-3">
                    <Button variant="outline" as-child>
                        <Link :href="TestimonialController.edit(testimonial.id).url">Edit</Link>
                    </Button>
                    <Button variant="destructive" @click="deleteTestimonial">Delete</Button>
                </div>
            </div>
        </article>
    </main>
</template>
