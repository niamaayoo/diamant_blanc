<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';

const page = usePage();
const currentPath = computed(() => page.url.split('?')[0]);

const settingsLinks = [
    { label: 'Profile', href: '/settings/profile' },
    { label: 'Security', href: '/settings/security' },
    { label: 'Appearance', href: '/settings/appearance' },
];
</script>

<template>
    <div class="px-4 py-6">
        <Heading
            title="Settings"
            description="Manage your application settings"
        />

        <nav
            class="mt-6 gap-2 border-border flex flex-wrap border-b"
            aria-label="Settings"
        >
            <Link
                v-for="item in settingsLinks"
                :key="item.href"
                :href="item.href"
                :aria-current="currentPath === item.href ? 'page' : undefined"
                class="rounded-t-md px-4 py-2 text-sm font-medium border-b-2 transition-colors"
                :class="
                    currentPath === item.href
                        ? 'border-primary text-foreground'
                        : 'text-muted-foreground hover:border-border hover:text-foreground border-transparent'
                "
            >
                {{ item.label }}
            </Link>
        </nav>

        <div class="mt-6">
            <slot />
        </div>
    </div>
</template>
