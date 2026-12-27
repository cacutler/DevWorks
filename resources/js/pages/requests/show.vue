<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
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
    client_id: number;
    project_title: string;
    project_description: string | null;
    lower_bound: string | null;
    upper_bound: string | null;
    pay_rate: string | null;
    developer_id: number | null;
    created_at: string;
    updated_at: string;
    client: Person;
    developer: Person | null;
};

const props = defineProps<{ request: ProjectRequest }>();
const user = computed(() => usePage().props.auth.user);
const isClientOwner = computed(
    () => user.value?.role === 'client' && user.value.id === props.request.client_id,
);
const canClaim = computed(
    () => user.value?.role === 'software developer' && props.request.developer_id === null,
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

function formatAmount(amount: string): string {
    return new Intl.NumberFormat(undefined, {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 2,
    }).format(Number(amount));
}

function claimRequest(): void {
    router.post(RequestsController.claim(props.request.id).url);
}

function deleteRequest(): void {
    if (!window.confirm('Delete this project request? This action cannot be undone.')) {
        return;
    }

    router.delete(RequestsController.destroy(props.request.id).url);
}
</script>

<template>
    <Head :title="request.project_title" />

    <main class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-8">
        <div class="space-y-2">
            <Button variant="ghost" size="sm" class="-ml-3" as-child>
                <Link :href="RequestsController.index().url">← All requests</Link>
            </Button>
            <p class="text-sm font-medium text-muted-foreground">Project request</p>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-3xl font-semibold tracking-tight">{{ request.project_title }}</h1>
                <span
                    class="rounded-full px-2.5 py-1 text-xs font-medium"
                    :class="request.developer ? 'bg-primary/10 text-primary' : 'bg-muted text-muted-foreground'"
                >
                    {{ request.developer ? 'Assigned' : 'Open' }}
                </span>
            </div>
        </div>

        <article class="space-y-6 rounded-xl border bg-card p-5 shadow-sm md:p-8">
            <div class="grid gap-4 border-b pb-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Client</p>
                    <p class="mt-1 font-medium">{{ displayName(request.client) }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Developer</p>
                    <p class="mt-1 font-medium">{{ request.developer ? displayName(request.developer) : 'Open to developers' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Budget range</p>
                    <p class="mt-1 font-medium">
                        {{ request.lower_bound && request.upper_bound ? `${formatAmount(request.lower_bound)}–${formatAmount(request.upper_bound)}` : 'Not specified' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Target rate</p>
                    <p class="mt-1 font-medium">{{ request.pay_rate ? formatAmount(request.pay_rate) : 'Not specified' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Posted</p>
                    <p class="mt-1 font-medium">{{ formattedDate(request.created_at) }}</p>
                </div>
            </div>

            <section>
                <h2 class="font-semibold">Project details</h2>
                <p v-if="request.project_description" class="mt-3 whitespace-pre-wrap text-sm leading-7 text-muted-foreground">
                    {{ request.project_description }}
                </p>
                <p v-else class="mt-3 text-sm text-muted-foreground">No additional details were provided.</p>
            </section>

            <div v-if="isClientOwner" class="flex flex-wrap gap-3 border-t pt-5">
                <Button as-child>
                    <Link :href="RequestsController.edit(request.id).url">Edit request</Link>
                </Button>
                <Button variant="destructive" @click="deleteRequest">Delete request</Button>
            </div>
            <div v-else-if="canClaim" class="border-t pt-5">
                <Button @click="claimRequest">Claim this request</Button>
            </div>
        </article>
    </main>
</template>
