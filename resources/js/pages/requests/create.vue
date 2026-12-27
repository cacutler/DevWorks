<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import RequestsController from '@/actions/App/Http/Controllers/RequestsController';
import RequestForm from '@/components/RequestForm.vue';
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
    <Head title="Create project request" />

    <main class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-8">
        <div class="space-y-2">
            <Button variant="ghost" size="sm" class="-ml-3" as-child>
                <Link :href="RequestsController.index().url">← All requests</Link>
            </Button>
            <p class="text-sm font-medium text-muted-foreground">Projects</p>
            <h1 class="text-3xl font-semibold tracking-tight">Create a project request</h1>
            <p class="text-muted-foreground">Give developers the details they need to understand your project.</p>
        </div>

        <section class="rounded-xl border bg-card p-5 shadow-sm md:p-7">
            <RequestForm
                :action="RequestsController.store().url"
                method="post"
                :developers="developers"
            />
        </section>
    </main>
</template>
