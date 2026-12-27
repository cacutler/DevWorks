<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

type Developer = {
    id: number;
    first_name: string;
    last_name: string;
    username: string;
};

type ExistingRequest = {
    project_title: string;
    project_description: string | null;
    lower_bound: string | number | null;
    upper_bound: string | number | null;
    pay_rate: string | number | null;
    developer_id: number | null;
};

defineProps<{
    action: string;
    method: 'post' | 'put';
    developers: Developer[];
    requestRecord?: ExistingRequest;
}>();
</script>

<template>
    <Form :action="action" :method="method" class="space-y-6" v-slot="{ errors, processing }">
        <div class="grid gap-2">
            <Label for="project_title">Project title</Label>
            <input
                id="project_title"
                name="project_title"
                required
                maxlength="255"
                :value="requestRecord?.project_title ?? ''"
                placeholder="What do you need built?"
                class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring"
            />
            <InputError :message="errors.project_title" />
        </div>

        <div class="grid gap-2">
            <Label for="project_description">Project details</Label>
            <textarea
                id="project_description"
                name="project_description"
                rows="7"
                :value="requestRecord?.project_description ?? ''"
                placeholder="Describe the goals, requirements, and any useful context."
                class="w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring"
            />
            <InputError :message="errors.project_description" />
        </div>

        <fieldset class="grid gap-3">
            <legend class="text-sm font-medium">Budget range (optional)</legend>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="lower_bound">Minimum</Label>
                    <input
                        id="lower_bound"
                        name="lower_bound"
                        type="number"
                        min="0"
                        step="0.01"
                        :value="requestRecord?.lower_bound ?? ''"
                        placeholder="0.00"
                        class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring"
                    />
                    <InputError :message="errors.lower_bound" />
                </div>
                <div class="grid gap-2">
                    <Label for="upper_bound">Maximum</Label>
                    <input
                        id="upper_bound"
                        name="upper_bound"
                        type="number"
                        min="0"
                        step="0.01"
                        :value="requestRecord?.upper_bound ?? ''"
                        placeholder="0.00"
                        class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring"
                    />
                    <InputError :message="errors.upper_bound" />
                </div>
            </div>
        </fieldset>

        <div class="grid gap-2">
            <Label for="pay_rate">Target rate (optional)</Label>
            <input
                id="pay_rate"
                name="pay_rate"
                type="number"
                min="0"
                step="0.01"
                :value="requestRecord?.pay_rate ?? ''"
                placeholder="0.00"
                class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring"
            />
            <InputError :message="errors.pay_rate" />
        </div>

        <div class="grid gap-2">
            <Label for="developer_id">Developer (optional)</Label>
            <select
                id="developer_id"
                name="developer_id"
                :value="requestRecord?.developer_id ?? ''"
                class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
                <option value="">Open to developers</option>
                <option v-for="developer in developers" :key="developer.id" :value="developer.id">
                    {{ `${developer.first_name} ${developer.last_name}`.trim() || developer.username }}
                    <template v-if="developer.username">(@{{ developer.username }})</template>
                </option>
            </select>
            <InputError :message="errors.developer_id" />
            <p class="text-xs text-muted-foreground">You can assign a developer now or leave this open for a developer to claim.</p>
        </div>

        <Button type="submit" :disabled="processing">
            <Spinner v-if="processing" />
            {{ requestRecord ? 'Save changes' : 'Publish request' }}
        </Button>
    </Form>
</template>
