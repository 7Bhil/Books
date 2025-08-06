<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, usePage, useForm, router, Link } from "@inertiajs/vue3";
import { onMounted, ref } from "vue";

defineProps({
  livres: Array,
});

const page = usePage();
let form = useForm({
  titre: "",
});

const masq = ref("hidden");
const search = () => {
  if (form.titre == "" && masq.value == "hidden") {
    masq.value = "inline";
  } else if (form.titre == "" && masq.value == "inline") {
    masq.value = "hidden";
  } else {
    form.post(route("Result"));
  }
};

onMounted(() => {
  if (page.props.flash?.success) {
    alert(page.props.flash.success);
  }
});

// Gestion des réactions
const notlike = '<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26"><g fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path d="M8.618 7.618C7.185 7.966 6 9.07 6 10.996c0 2.564 2.169 5.073 7 7.448c4.831-2.375 7-4.884 7-7.448c0-1.925-1.185-3.03-2.618-3.378c-1.471-.358-3.122.103-3.979 1.27a.5.5 0 0 1-.806 0c-.857-1.167-2.508-1.628-3.979-1.27m4.382.21C11.81 6.635 9.968 6.26 8.382 6.645C6.565 7.088 5 8.546 5 10.996c0 3.24 2.766 6.032 7.783 8.454a.5.5 0 0 0 .434 0C18.234 17.028 21 14.237 21 10.996c0-2.45-1.565-3.908-3.382-4.35c-1.586-.385-3.427-.01-4.618 1.181"/><path d="M13 24.5c6.351 0 11.5-5.149 11.5-11.5S19.351 1.5 13 1.5S1.5 6.649 1.5 13S6.649 24.5 13 24.5m0 1c6.904 0 12.5-5.596 12.5-12.5S19.904.5 13 .5S.5 6.096.5 13S6.096 25.5 13 25.5"/></g></svg>';
const like = '<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26"><g fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path d="M13 7.543c-1.25-.98-2.965-1.245-4.432-.895C6.678 7.1 5 8.621 5 11.163c0 3.326 2.88 6.016 7.571 8.24a1 1 0 0 0 .857 0C18.12 17.18 21 14.49 21 11.164c0-2.542-1.678-4.064-3.568-4.515c-1.467-.35-3.183-.084-4.432.895"/><path d="M13 24.5c6.351 0 11.5-5.149 11.5-11.5S19.351 1.5 13 1.5S1.5 6.649 1.5 13S6.649 24.5 13 24.5m0 1c6.904 0 12.5-5.596 12.5-12.5S19.904.5 13 .5S.5 6.096.5 13S6.096 25.5 13 25.5"/></g></svg>';
const dislike = '<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26"><g fill="currentColor"><path fill-rule="evenodd" d="M13 7.543c-1.25-.98-2.965-1.245-4.432-.895C6.678 7.1 5 8.621 5 11.163c0 3.326 2.88 6.016 7.571 8.24a1 1 0 0 0 .857 0C18.12 17.18 21 14.49 21 11.164c0-2.542-1.678-4.064-3.568-4.515c-1.467-.35-3.183-.084-4.432.895" clip-rule="evenodd"/><path d="M4.15 4.878a.514.514 0 0 1 .728-.727l16.971 16.971a.514.514 0 0 1-.727.727z"/><path fill-rule="evenodd" d="M13 24.5c6.351 0 11.5-5.149 11.5-11.5S19.351 1.5 13 1.5S1.5 6.649 1.5 13S6.649 24.5 13 24.5m0 1c6.904 0 12.5-5.596 12.5-12.5S19.904.5 13 .5S.5 6.096.5 13S6.096 25.5 13 25.5" clip-rule="evenodd"/></g></svg>';

const reactions = ref({});

function getReaction(livreId) {
  return reactions.value[livreId] || notlike;
}

function envoyerReaction(livreId, reaction) {
  router.post('/reaction', {
    id: livreId,
    reaction: reaction,
  }, {
    preserveScroll: true
  });
}

function REACTION(livreId) {
  const currentReaction = reactions.value[livreId] || notlike;
  
  if (currentReaction === notlike) {
    reactions.value[livreId] = like;
    envoyerReaction(livreId, 1);
  } else if (currentReaction === like) {
    reactions.value[livreId] = dislike;
    envoyerReaction(livreId, -2);
  } else {
    reactions.value[livreId] = notlike;
    envoyerReaction(livreId, 1);
  }
}
</script>

<template>
  <Head title="Dashboard" />
  <AuthenticatedLayout>
    <!-- Barre de recherche pour desktop -->
    <template #search>
      <form @submit.prevent="search" class="flex items-center">
        <input
          type="text"
          v-model="form.titre"
          placeholder="Rechercher un livre..."
          class="rounded-full px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        />
        <button type="submit" class="ml-2 p-2 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.35-4.35"></path>
          </svg>
        </button>
      </form>
      <div class="text-red-600 text-sm mt-1" v-if="form.errors.titre">{{ form.errors.titre }}</div>
    </template>

    <!-- Barre de recherche pour mobile -->
    <template #search-mobile>
      <form @submit.prevent="search" class="flex items-center">
        <input
          type="text"
          v-model="form.titre"
          placeholder="Rechercher un livre..."
          class="flex-1 rounded-full px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
        />
        <button type="submit" class="ml-2 p-2 text-gray-500 dark:text-gray-400">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.35-4.35"></path>
          </svg>
        </button>
      </form>
      <div class="text-red-600 text-sm mt-1" v-if="form.errors.titre">{{ form.errors.titre }}</div>
    </template>

    <!-- Filtres -->
    <template #filters>
      <div class="flex flex-wrap gap-4">
        <Link
          :href="route('Title')"
          class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors"
        >
          Titres
        </Link>
        <button class="bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-colors">
          J'aime
        </button>
        <Link
          :href="route('Auteur')"
          class="bg-yellow-500 hover:bg-yellow-600 dark:bg-yellow-400 dark:hover:bg-yellow-500 text-white px-4 py-2 rounded-lg transition-colors"
        >
          Auteur
        </Link>
      </div>
    </template>

    <!-- Contenu principal -->
    <div class="p-6">
      <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-gray-100">Liste des livres</h1>

      <div v-if="livres.length === 0" class="text-center py-8 text-gray-500 dark:text-gray-400">
        Aucun livre trouvé.
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div 
          v-for="livre in livres" 
          :key="livre.id" 
          class="bg-white dark:bg-gray-800 rounded-lg shadow-md hover:shadow-lg dark:shadow-gray-900/20 transition-all duration-200 overflow-hidden"
        >
          <Link :href="route('Book', livre.id)" class="block">
            <div class="relative">
              <img
                v-if="livre.image"
                :src="`/storage/${livre.image}`"
                :alt="livre.titre"
                class="w-full h-48 object-cover hover:opacity-90 transition-opacity"
              />
              <div v-else class="w-full h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
              </div>
            </div>
          </Link>
          
          <div class="p-4">
            <h2 class="font-semibold text-lg text-gray-900 dark:text-gray-100 mb-1 line-clamp-2">
              {{ livre.titre }}
            </h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
              {{ livre.auteur }}
            </p>
            
            <div class="flex items-center justify-between">
              <Link
                v-if="livre.fichier"
                :href="`/storage/${livre.fichier}`"
                download
                class="inline-flex items-center text-blue-600 dark:text-blue-400 text-sm hover:text-blue-800 dark:hover:text-blue-300 transition-colors"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Télécharger
              </Link>
              
              <button 
                @click="REACTION(livre.id)" 
                class="text-red-500 dark:text-red-400 hover:text-red-600 dark:hover:text-red-300 transition-colors p-1 rounded" 
                v-html="getReaction(livre.id)"
                title="Réaction"
              >
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>