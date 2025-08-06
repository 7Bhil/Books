<!-- NavLink.vue -->
<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
  href: String,
  active: Boolean,
});
</script>

<template>
  <Link
    :href="href"
    :class="[
      'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out focus:outline-none',
      active
        ? 'border-indigo-400 dark:border-indigo-300 text-gray-900 dark:text-gray-100 focus:border-indigo-700 dark:focus:border-indigo-400'
        : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600 focus:text-gray-700 dark:focus:text-gray-300 focus:border-gray-300 dark:focus:border-gray-600'
    ]"
  >
    <slot />
  </Link>
</template>

<!-- ResponsiveNavLink.vue -->
<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
  href: String,
  active: Boolean,
  as: {
    type: String,
    default: 'a',
  },
  method: {
    type: String,
    default: 'get',
  },
});
</script>

<template>
  <div>
    <Link
      v-if="as === 'button'"
      :href="href"
      :method="method"
      as="button"
      :class="[
        'block w-full ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium transition duration-150 ease-in-out focus:outline-none',
        active
          ? 'border-indigo-400 dark:border-indigo-300 text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/25 focus:text-indigo-800 dark:focus:text-indigo-200 focus:bg-indigo-100 dark:focus:bg-indigo-900/50 focus:border-indigo-700 dark:focus:border-indigo-400'
          : 'border-transparent text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-300 dark:hover:border-gray-600 focus:text-gray-800 dark:focus:text-gray-200 focus:bg-gray-50 dark:focus:bg-gray-700 focus:border-gray-300 dark:focus:border-gray-600'
      ]"
    >
      <slot />
    </Link>
    
    <Link
      v-else
      :href="href"
      :class="[
        'block w-full ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium transition duration-150 ease-in-out focus:outline-none',
        active
          ? 'border-indigo-400 dark:border-indigo-300 text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/25 focus:text-indigo-800 dark:focus:text-indigo-200 focus:bg-indigo-100 dark:focus:bg-indigo-900/50 focus:border-indigo-700 dark:focus:border-indigo-400'
          : 'border-transparent text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-300 dark:hover:border-gray-600 focus:text-gray-800 dark:focus:text-gray-200 focus:bg-gray-50 dark:focus:bg-gray-700 focus:border-gray-300 dark:focus:border-gray-600'
      ]"
    >
      <slot />
    </Link>
  </div>
</template>