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

type ExistingReview = {
    developer_id: number;
    message: string;
    rating: number | null;
};

defineProps<{
    action: string;
    method: 'post' | 'put';
    developers: Developer[];
    review?: ExistingReview;
}>();
</script>

<template>
    <Form
        :action="action"
        :method="method"
        class="space-y-6"
        v-slot="{ errors, processing }"
    >
        <div class="grid gap-2">
            <Label for="developer_id">Developer</Label>
            <select
                id="developer_id"
                name="developer_id"
                required
                :value="review?.developer_id ?? ''"
                class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
                <option value="" disabled>Select a developer</option>
                <option v-for="developer in developers" :key="developer.id" :value="developer.id">
                    {{ `${developer.first_name} ${developer.last_name}`.trim() || developer.username }}
                    <template v-if="developer.username">(@{{ developer.username }})</template>
                </option>
            </select>
            <InputError :message="errors.developer_id" />
        </div>

        <div class="grid gap-2">
            <Label for="rating">Rating</Label>
            <select
                id="rating"
                name="rating"
                :value="review?.rating ?? ''"
                class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
                <option value="">No rating</option>
                <option v-for="rating in 5" :key="rating" :value="rating">
                    {{ rating }} {{ rating === 1 ? 'star' : 'stars' }}
                </option>
            </select>
            <InputError :message="errors.rating" />
        </div>

        <div class="grid gap-2">
            <Label for="message">Your review</Label>
            <textarea
                id="message"
                name="message"
                required
                rows="7"
                :value="review?.message ?? ''"
                placeholder="Share what went well and what stood out about working together."
                class="w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring"
            />
            <InputError :message="errors.message" />
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <Button type="submit" :disabled="processing || developers.length === 0">
                <Spinner v-if="processing" />
                {{ review ? 'Save changes' : 'Publish review' }}
            </Button>
            <span v-if="developers.length === 0" class="text-sm text-muted-foreground">
                No developers are available yet.
            </span>
        </div>
    </Form>
</template>
