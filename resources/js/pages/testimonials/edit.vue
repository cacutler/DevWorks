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

type Testimonial = {
    id: number;
    developer_id: number;
    message: string;
};

defineProps<{ testimonial: Testimonial; developers: Developer[] }>();
</script>

<template>
    <Head title="Edit testimonial" />

    <main class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-8">
        <div class="space-y-2">
            <Button variant="ghost" size="sm" class="-ml-3" as-child>
                <Link :href="TestimonialController.show(testimonial.id).url">← Back to testimonial</Link>
            </Button>
            <p class="text-sm font-medium text-muted-foreground">Client stories</p>
            <h1 class="text-3xl font-semibold tracking-tight">Edit testimonial</h1>
            <p class="text-muted-foreground">Update your testimonial or select a different developer.</p>
        </div>

        <section class="rounded-xl border bg-card p-5 shadow-sm md:p-7">
            <TestimonialForm
                :action="TestimonialController.update(testimonial.id).url"
                method="put"
                :developers="developers"
                :testimonial="testimonial"
            />
        </section>
    </main>
</template>
