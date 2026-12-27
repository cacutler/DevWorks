<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import RequestsController from '@/actions/App/Http/Controllers/RequestsController';
import { Button } from '@/components/ui/button';

type Person = {
    id: number;
    first_name: string;
    last_name: string;
    username: string;
};

type ProjectRequest = {
    id: number;
    project_title: string;
    project_description: string | null;
    lower_bound: string | null;
    upper_bound: string | null;
    pay_rate: string | null;
    developer_id: number | null;
    created_at: string;
    client: Person;
    developer: Person | null;
};

defineProps<{ requests: ProjectRequest[] }>();

const user = computed(() => usePage().props.auth.user);
const isClient = computed(() => user.value?.role === 'client');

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

function formatAmount(amount: string): string {
    return new Intl.NumberFormat(undefined, {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 2,
    }).format(Number(amount));
}

function budgetLabel(request: ProjectRequest): string {
    if (request.lower_bound && request.upper_bound) {
        return `${formatAmount(request.lower_bound)}–${formatAmount(request.upper_bound)}`;
    }

    if (request.pay_rate) {
        return `${formatAmount(request.pay_rate)} target rate`;
    }

    return 'Budget not specified';
}
</script>

<template>
    <Head title="Project requests" />

    <main class="mx-auto flex w-full max-w-5xl flex-col gap-8 p-4 md:p-8">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-2">
                <p class="text-sm font-medium text-muted-foreground">Projects</p>
                <h1 class="text-3xl font-semibold tracking-tight">Project requests</h1>
                <p class="max-w-2xl text-muted-foreground">
                    {{ isClient ? 'Manage your project requests and developer assignments.' : 'Browse open requests and the projects assigned to you.' }}
                </p>
            </div>
            <Button v-if="isClient" as-child>
                <Link :href="RequestsController.create().url">New request</Link>
            </Button>
        </header>

        <section v-if="requests.length" class="grid gap-4">
            <article
                v-for="projectRequest in requests"
                :key="projectRequest.id"
                class="rounded-xl border bg-card p-5 shadow-sm"
            >
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0 space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg font-semibold">{{ projectRequest.project_title }}</h2>
                            <span
                                class="rounded-full px-2.5 py-1 text-xs font-medium"
                                :class="projectRequest.developer ? 'bg-primary/10 text-primary' : 'bg-muted text-muted-foreground'"
                            >
                                {{ projectRequest.developer ? 'Assigned' : 'Open' }}
                            </span>
                        </div>
                        <p v-if="projectRequest.project_description" class="line-clamp-3 whitespace-pre-wrap text-sm leading-6 text-muted-foreground">
                            {{ projectRequest.project_description }}
                        </p>
                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-muted-foreground">
                            <span>{{ budgetLabel(projectRequest) }}</span>
                            <span>{{ isClient ? `Created ${formattedDate(projectRequest.created_at)}` : `Client: ${displayName(projectRequest.client)}` }}</span>
                            <span v-if="projectRequest.developer">Developer: {{ displayName(projectRequest.developer) }}</span>
                        </div>
                    </div>
                    <Button variant="outline" size="sm" as-child>
                        <Link :href="RequestsController.show(projectRequest.id).url">View request</Link>
                    </Button>
                </div>
            </article>
        </section>

        <section v-else class="rounded-xl border border-dashed p-10 text-center">
            <h2 class="font-semibold">No project requests yet</h2>
            <p class="mt-2 text-sm text-muted-foreground">
                {{ isClient ? 'Create a request to share the project you need help with.' : 'New requests from clients will appear here.' }}
            </p>
            <Button v-if="isClient" class="mt-5" as-child>
                <Link :href="RequestsController.create().url">Create a request</Link>
            </Button>
        </section>
    </main>
</template>
