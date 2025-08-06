<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import { ref, computed } from "vue";

const props = defineProps({
    livre: Object,
});

// État pour les interactions
const isLoading = ref(false);
const showFullDescription = ref(false);

// Computed pour la description tronquée
const truncatedDescription = computed(() => {
    if (!props.livre?.description) return '';
    return props.livre.description.length > 300 
        ? props.livre.description.substring(0, 300) + '...' 
        : props.livre.description;
});

// Fonction pour partager
const partager = async () => {
    if (navigator.share && navigator.canShare) {
        try {
            await navigator.share({
                title: `${props.livre?.titre} - ${props.livre?.auteur}`,
                text: `Découvrez ce livre : ${props.livre?.titre} par ${props.livre?.auteur}`,
                url: window.location.href
            });
        } catch (err) {
            console.log('Partage annulé');
        }
    } else {
        // Fallback : copier l'URL
        try {
            await navigator.clipboard.writeText(window.location.href);
            // Toast notification
            showToast('Lien copié dans le presse-papiers !');
        } catch (err) {
            console.error('Erreur lors de la copie:', err);
        }
    }
};

// Fonction pour télécharger avec feedback
const telecharger = () => {
    isLoading.value = true;
    // Simulation d'un délai pour l'UX
    setTimeout(() => {
        isLoading.value = false;
        showToast('Téléchargement démarré !');
    }, 1000);
};

// Toast notification simple
const showToast = (message) => {
    // Créer un toast simple
    const toast = document.createElement('div');
    toast.className = 'fixed bottom-4 right-4 bg-gray-900 dark:bg-gray-100 text-white dark:text-gray-900 px-4 py-2 rounded-lg shadow-lg z-50 transform translate-y-0 transition-all duration-300';
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.transform = 'translateY(100px)';
        toast.style.opacity = '0';
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
};

// Formatage des dates
const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

// Génération de couleurs d'avatar basées sur le nom
const getAvatarColor = (name) => {
    const colors = [
        'bg-blue-500', 'bg-green-500', 'bg-yellow-500', 'bg-red-500', 
        'bg-purple-500', 'bg-pink-500', 'bg-indigo-500', 'bg-teal-500'
    ];
    const index = name.charCodeAt(0) % colors.length;
    return colors[index];
};
</script>

<template>
    <Head :title="livre?.titre || 'Livre'" />
    <AuthenticatedLayout>
        <div class="py-6 sm:py-8 lg:py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Message d'erreur élégant -->
                <div v-if="!livre" class="text-center py-12">
                    <div class="mx-auto max-w-md">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Livre introuvable</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Ce livre n'existe pas ou a été supprimé.</p>
                        <Link 
                            :href="route('dashboard')" 
                            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white rounded-lg font-medium transition-colors"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Retour à la bibliothèque
                        </Link>
                    </div>
                </div>

                <!-- Contenu principal -->
                <div v-else class="livre-detail">
                    <!-- Fil d'Ariane -->
                    <nav class="flex mb-8" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                                <Link 
                                    :href="route('dashboard')" 
                                    class="inline-flex items-center text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors"
                                >
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                    </svg>
                                    Bibliothèque
                                </Link>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-400 dark:text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="ml-1 text-sm font-medium text-gray-500 dark:text-gray-400 md:ml-2 truncate max-w-xs">
                                        {{ livre.titre }}
                                    </span>
                                </div>
                            </li>
                        </ol>
                    </nav>

                    <!-- Carte principale -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl dark:shadow-2xl overflow-hidden transition-all duration-200">
                        <div class="lg:grid lg:grid-cols-2">
                            <!-- Section Image -->
                            <div class="relative lg:order-1 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
                                <div class="aspect-w-4 aspect-h-5 lg:aspect-w-3 lg:aspect-h-4">
                                    <div class="w-full h-full p-6 lg:p-8 flex items-center justify-center">
                                        <img
                                            v-if="livre.image"
                                            :src="`/storage/${livre.image}`"
                                            :alt="livre.titre"
                                            class="max-w-full max-h-full object-contain rounded-lg shadow-lg"
                                        />
                                        <div 
                                            v-else 
                                            class="flex items-center justify-center bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-600 rounded-xl w-64 h-80 mx-auto"
                                        >
                                            <div class="text-center">
                                                <svg class="mx-auto h-16 w-16 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                                </svg>
                                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Aucune image disponible</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section Informations -->
                            <div class="lg:order-2 p-6 lg:p-8 xl:p-10">
                                <div class="max-w-xl mx-auto lg:max-w-none">
                                    <!-- En-tête -->
                                    <div class="space-y-6 mb-8">
                                        <div>
                                            <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-gray-100 leading-tight mb-4">
                                                {{ livre.titre }}
                                            </h1>
                                            
                                            <div class="flex items-center space-x-3">
                                                <div class="flex-shrink-0">
                                                    <div :class="[
                                                        'w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold text-sm',
                                                        getAvatarColor(livre.auteur)
                                                    ]">
                                                        {{ livre.auteur.charAt(0).toUpperCase() }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ livre.auteur }}</p>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400">Auteur</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Badge de genre -->
                                        <div v-if="livre.type" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ livre.type }}
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div v-if="livre.description" class="mb-8">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">À propos de ce livre</h3>
                                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-4 border border-gray-200 dark:border-gray-600">
                                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-wrap">
                                                {{ showFullDescription ? livre.description : truncatedDescription }}
                                            </p>
                                            <button 
                                                v-if="livre.description.length > 300"
                                                @click="showFullDescription = !showFullDescription"
                                                class="mt-3 inline-flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium text-sm transition-colors"
                                            >
                                                {{ showFullDescription ? 'Voir moins' : 'Voir plus' }}
                                                <svg :class="[
                                                    'w-4 h-4 ml-1 transition-transform duration-200',
                                                    showFullDescription ? 'rotate-180' : ''
                                                ]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Actions principales -->
                                    <div class="space-y-4 mb-8">
                                        <div class="flex flex-col sm:flex-row gap-3">
                                            <a
                                                v-if="livre.fichier"
                                                :href="`/storage/${livre.fichier}`"
                                                download
                                                @click="telecharger"
                                                class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 dark:from-blue-500 dark:to-blue-600 dark:hover:from-blue-600 dark:hover:to-blue-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                                                :class="{ 'opacity-75 cursor-not-allowed': isLoading }"
                                            >
                                                <svg v-if="!isLoading" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                <div v-else class="flex items-center">
                                                    <svg class="animate-spin w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    <div class="w-16 h-1 bg-blue-300 dark:bg-blue-600 rounded-full overflow-hidden">
                                                        <div class="w-full h-full bg-white rounded-full animate-pulse"></div>
                                                    </div>
                                                </div>
                                                <span class="ml-2">{{ isLoading ? 'Préparation...' : 'Télécharger le livre' }}</span>
                                            </a>

                                            <button
                                                @click="partager"
                                                class="flex-1 sm:flex-none inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl border border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500 transition-all duration-200"
                                            >
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                                                </svg>
                                                Partager
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Métadonnées -->
                                    <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                                        <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-4 uppercase tracking-wide">Informations du livre</h4>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div v-if="livre.created_at" class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/30 p-4 rounded-xl border border-blue-200 dark:border-blue-700/50">
                                                <dt class="text-xs font-medium text-blue-700 dark:text-blue-400 uppercase tracking-wide mb-1 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1 1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Date d'ajout
                                                </dt>
                                                <dd class="text-sm font-semibold text-blue-900 dark:text-blue-200">
                                                    {{ formatDate(livre.created_at) }}
                                                </dd>
                                            </div>
                                            
                                            <div v-if="livre.updated_at && livre.updated_at !== livre.created_at" class="bg-gradient-to-r from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/30 p-4 rounded-xl border border-green-200 dark:border-green-700/50">
                                                <dt class="text-xs font-medium text-green-700 dark:text-green-400 uppercase tracking-wide mb-1 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Dernière modification
                                                </dt>
                                                <dd class="text-sm font-semibold text-green-900 dark:text-green-200">
                                                    {{ formatDate(livre.updated_at) }}
                                                </dd>
                                            </div>

                                            <div class="bg-gradient-to-r from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/30 p-4 rounded-xl border border-purple-200 dark:border-purple-700/50">
                                                <dt class="text-xs font-medium text-purple-700 dark:text-purple-400 uppercase tracking-wide mb-1 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                                                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2v1a2 2 0 002 2h4a2 2 0 002-2V3a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 3a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Format
                                                </dt>
                                                <dd class="text-sm font-semibold text-purple-900 dark:text-purple-200">
                                                    {{ livre.fichier ? 'PDF disponible' : 'Numérique' }}
                                                </dd>
                                            </div>

                                            <div class="bg-gradient-to-r from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-800/30 p-4 rounded-xl border border-indigo-200 dark:border-indigo-700/50">
                                                <dt class="text-xs font-medium text-indigo-700 dark:text-indigo-400 uppercase tracking-wide mb-1 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Statut
                                                </dt>
                                                <dd class="inline-flex items-center text-sm font-semibold text-indigo-900 dark:text-indigo-200">
                                                    <div class="w-2 h-2 bg-green-400 dark:bg-green-500 rounded-full mr-2 animate-pulse"></div>
                                                    Disponible
                                                </dd>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bouton de retour -->
                                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                                        <Link 
                                            :href="route('dashboard')" 
                                            class="inline-flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium transition-colors group"
                                        >
                                            <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                            </svg>
                                            Retour à la bibliothèque
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section recommandations (optionnelle) -->
                    <div class="mt-12 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-600">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                            Vous pourriez aussi aimer
                        </h3>
                        <div class="text-center py-8">
                            <div class="w-16 h-16 mx-auto mb-4 bg-yellow-100 dark:bg-yellow-900/30 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">Fonctionnalité de recommandations bientôt disponible</p>
                            <Link 
                                :href="route('dashboard')" 
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/40 rounded-lg transition-all duration-200"
                            >
                                Explorer la bibliothèque 
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Animations personnalisées */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.livre-detail {
    animation: fadeInUp 0.6s ease-out;
}

/* Aspect ratio personnalisé */
.aspect-w-4 {
    position: relative;
    padding-bottom: 125%; /* 4:5 ratio */
}

.aspect-w-3 {
    position: relative;
    padding-bottom: 133.33%; /* 3:4 ratio */
}

.aspect-w-4 > *,
.aspect-w-3 > * {
    position: absolute;
    height: 100%;
    width: 100%;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
}

/* Transitions fluides */
* {
    transition-property: background-color, border-color, color, fill, stroke, opacity, box-shadow, transform, filter;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}

/* Scrollbar personnalisée */
::-webkit-scrollbar {
    width: 6px;
}

::-webkit-scrollbar-track {
    @apply bg-gray-100 dark:bg-gray-800;
}

::-webkit-scrollbar-thumb {
    @apply bg-gray-400 dark:bg-gray-600 rounded-full;
}

::-webkit-scrollbar-thumb:hover {
    @apply bg-gray-500 dark:bg-gray-500;
}

/* Animation pour les boutons */
.btn-hover {
    position: relative;
    overflow: hidden;
}

.btn-hover::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-hover:hover::before {
    left: 100%;
}

/* Print styles */
@media print {
    .no-print {
        display: none !important;
    }
    
    .print-only {
        display: block !important;
    }
}
</style>