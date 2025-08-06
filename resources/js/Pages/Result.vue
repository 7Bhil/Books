<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, usePage, useForm } from "@inertiajs/vue3";
import { computed, ref } from "vue";

const page = usePage();
const livres = computed(() => page.props.livres || []);
const searchTerm = computed(() => page.props.searchTerm || '');

// Formulaire pour une nouvelle recherche
const form = useForm({
  titre: searchTerm.value,
});

const masq = ref("inline");

const search = () => {
  if (form.titre == "" && masq.value == "hidden") {
    masq.value = "inline";
  } else if (form.titre == "" && masq.value == "inline") {
    masq.value = "hidden";
  }
  form.post(route("Result"));
};

// Variables pour le tri mobile
const trie = ref(false);
const aff = ref('<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"> <path fill="currentColor" fill-rule="evenodd" d="M16.53 8.97a.75.75 0 0 1 0 1.06l-4 4a.75.75 0 0 1-1.06 0l-4-4a.75.75 0 1 1 1.06-1.06L12 12.44l3.47-3.47a.75.75 0 0 1 1.06 0" clip-rule="evenodd"/> </svg>');
const notaff = ref('<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M16.53 14.03a.75.75 0 0 1-1.06 0L12 10.56l-3.47 3.47a.75.75 0 0 1-1.06-1.06l4-4a.75.75 0 0 1 1.06 0l4 4a.75.75 0 0 1 0 1.06" clip-rule="evenodd"/></svg>');
const affiche = ref(aff);
const bleu = ref("bg-blue-600");

function Tri() {
  trie.value = !trie.value;
  affiche.value = affiche.value == aff.value ? notaff.value : aff.value;
}
</script>

<template>
  <Head title="Résultats de recherche" />
  
  <AuthenticatedLayout>
    <template class="fixed" #header>
      <!-- Bouton tri mobile -->
      <button @click="Tri()" class="block md:hidden" v-html="affiche.value">
      </button>
      
      <!-- Menu de tri -->
      <Transition name="fade" v-if="trie">
        <div class="flex md:inline-flex flex-col w-min justify-start gap-2">
          <button
            :class="`${bleu} block hover:bg-white hover:text-blue-600 text-white px-4 py-2 rounded`"
          >
            Titres
          </button>
          <button
            class="bg-red-600 hover:bg-white hover:text-red-600 text-white px-4 py-2 rounded"
          >
            J'aime
          </button>
          <button
            class="bg-yellow-400 hover:bg-white hover:text-yellow-400 text-white px-4 py-2 rounded"
          >
            Auteur
          </button>
        </div>
      </Transition>

      <!-- Formulaire de recherche -->
      <form
        class="inline-flex fixed right-2 justify-end top-24"
        action=""
        @submit.prevent="search"
      >
        <input
          type="text"
          :class="`${masq} md:inline rounded-full px-3 py-1 border`"
          v-model="form.titre"
          placeholder="Rechercher un livre..."
        />
        <button type="submit" class="hover:text-blue-600 transition-colors">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="mx-2"
            width="30"
            height="30"
            viewBox="0 0 24 24"
          >
            <path
              fill="currentColor"
              fill-rule="evenodd"
              d="M14.385 15.446a6.751 6.751 0 1 1 1.06-1.06l5.156 5.155a.75.75 0 1 1-1.06 1.06zM6.46 13.884a5.25 5.25 0 1 1 7.43-.005l-.005.005l-.005.004a5.25 5.25 0 0 1-7.42-.004"
              clip-rule="evenodd"
            />
          </svg>
        </button>
        <div class="text-red-600 text-sm mt-1" v-if="form.errors.titre">
          {{ form.errors.titre }}
        </div>
      </form>
    </template>

    <!-- Contenu principal -->
    <div class="p-6">
      <!-- En-tête des résultats -->
      <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Résultats de recherche</h1>
        
        <div class="flex items-center justify-between flex-wrap gap-4">
          <div>
            <p v-if="searchTerm" class="text-lg text-gray-600">
              Recherche pour : <span class="font-semibold text-blue-600">"{{ searchTerm }}"</span>
            </p>
            <p class="text-sm text-gray-500">
              {{ livres.length }} livre(s) trouvé(s)
            </p>
          </div>
          
          <!-- Bouton retour -->
          <a 
            href="/" 
            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors inline-flex items-center gap-2"
          >
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="m12 19-7-7 7-7"/>
              <path d="M19 12H5"/>
            </svg>
            Retour au dashboard
          </a>
        </div>
      </div>

      <!-- Résultats -->
      <div v-if="livres.length === 0" class="text-center py-12">
        <div class="max-w-md mx-auto">
          <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.139 0-4.126.721-5.707 1.933l-3.586-1.794a.5.5 0 01-.146-.702C4.105 11.382 7.883 8 12 8s7.895 3.382 9.439 6.437a.5.5 0 01-.146.702l-3.586 1.794A7.962 7.962 0 0112 15z" />
          </svg>
          <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucun livre trouvé</h3>
          <p class="text-gray-500 mb-6">
            Aucun livre ne correspond à votre recherche. Essayez avec d'autres mots-clés.
          </p>
          <div class="space-y-3">
            <button 
              @click="form.titre = ''; search()" 
              class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors"
            >
              Voir tous les livres
            </button>
            <a 
              href="/" 
              class="block w-full bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition-colors text-center"
            >
              Retour à l'accueil
            </a>
          </div>
        </div>
      </div>

      <!-- Grille des livres -->
      <div v-else class="livre grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div 
          v-for="livre in livres" 
          :key="livre.id" 
          class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden"
        >
          <!-- Image du livre -->
          <div class="relative h-48 bg-gray-100">
            <img
              v-if="livre.image"
              :src="`/storage/${livre.image}`"
              :alt="`Couverture de ${livre.titre}`"
              class="w-full h-full object-cover"
            />
            <div v-else class="w-full h-full flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
            </div>
          </div>

          <!-- Contenu du livre -->
          <div class="p-4">
            <h2 class="font-bold text-lg text-gray-800 mb-1 line-clamp-2">
              {{ livre.titre }}
            </h2>
            <p class="text-sm text-blue-600 font-medium mb-2">
              {{ livre.auteur }}
            </p>
            <p class="text-sm text-gray-600 mb-3 line-clamp-3">
              {{ livre.description }}
            </p>
            
            <!-- Type de livre -->
            <div class="mb-3">
              <span class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">
                {{ livre.type }}
              </span>
            </div>

            <!-- Bouton de téléchargement -->
            <a
              v-if="livre.fichier"
              :href="`/storage/${livre.fichier}`"
              download
              class="w-full bg-blue-500 hover:bg-blue-600 text-white text-sm px-4 py-2 rounded-lg transition-colors inline-flex items-center justify-center gap-2"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Télécharger
            </a>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style>
/* Responsive adjustments */
@media screen and (max-width: 768px) {
  .livre {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }
}

/* Transition pour le menu de tri */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

/* Classes utilitaires pour limiter les lignes */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>