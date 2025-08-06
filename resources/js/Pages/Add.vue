<script setup>
import { ref, computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({
    user: Object 
})

const page = usePage()
const errors = computed(() => page.props.errors)

const titre = ref('')
const auteur = ref(usePage().props.user.name)
const image = ref(null)
const fichier = ref(null)
const description = ref('')
const type = ref('')

// État pour les prévisualisations
const imagePreview = ref(null)
const dragover = ref(false)

const submit = () => {
    const formData = new FormData()
    formData.append('titre', titre.value)
    formData.append('auteur', auteur.value)
    formData.append('image', image.value)
    formData.append('fichier', fichier.value)
    formData.append('description', description.value)
    formData.append('type', type.value)

    router.post('/livres', formData, {
        onError: (err) => {
            console.log('Erreurs Laravel:', err)
        },
        onSuccess: () => {
            // Réinitialiser le formulaire après succès
            resetForm()
        }
    })
}

const resetForm = () => {
    titre.value = ''
    image.value = null
    fichier.value = null
    description.value = ''
    type.value = ''
    imagePreview.value = null
}

const handleImageUpload = (e) => {
    const file = e.target.files[0]
    image.value = file
    
    if (file) {
        const reader = new FileReader()
        reader.onload = (e) => {
            imagePreview.value = e.target.result
        }
        reader.readAsDataURL(file)
    }
}

const handleDrop = (e) => {
    e.preventDefault()
    dragover.value = false
    
    const files = e.dataTransfer.files
    if (files.length > 0) {
        const file = files[0]
        if (file.type.startsWith('image/')) {
            image.value = file
            const reader = new FileReader()
            reader.onload = (e) => {
                imagePreview.value = e.target.result
            }
            reader.readAsDataURL(file)
        }
    }
}

const handleDragOver = (e) => {
    e.preventDefault()
    dragover.value = true
}

const handleDragLeave = () => {
    dragover.value = false
}

const removeImage = () => {
    image.value = null
    imagePreview.value = null
}

const autor = ref('hidden')
function Autor() {
    autor.value = ''
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6 sm:py-8 lg:py-12">
            <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- En-tête -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                        Ajouter un nouveau livre
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        Partagez votre livre avec la communauté
                    </p>
                </div>

                <!-- Formulaire -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
                    <div class="p-6 sm:p-8">
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Titre -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                    Titre du livre *
                                </label>
                                <input 
                                    type="text" 
                                    v-model="titre" 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition-all duration-200"
                                    placeholder="Entrez le titre du livre" 
                                    autofocus
                                />
                                <div v-if="errors.titre" class="mt-1 text-red-500 dark:text-red-400 text-sm">
                                    {{ errors.titre }}
                                </div>
                            </div>

                            <!-- Auteur -->
                            <div @click="Autor()">
                                <label class="block text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                    Auteur
                                    <span :class="`${autor} text-red-500 dark:text-red-400 text-xs font-normal ml-2`">
                                        (vous ne pouvez pas modifier ce champ)
                                    </span>
                                </label>
                                <input 
                                    @click="Autor()"
                                    type="text" 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-300 cursor-not-allowed"
                                    :placeholder="auteur"
                                    :disabled="true"
                                />
                                <div v-if="errors.auteur" class="mt-1 text-red-500 dark:text-red-400 text-sm">
                                    {{ errors.auteur }}
                                </div>
                            </div>

                            <!-- Image avec drag & drop -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                    Image de couverture
                                </label>
                                <div 
                                    @drop="handleDrop" 
                                    @dragover="handleDragOver" 
                                    @dragleave="handleDragLeave"
                                    :class="[
                                        'relative border-2 border-dashed rounded-xl p-6 text-center transition-all duration-200',
                                        dragover 
                                            ? 'border-blue-400 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-500' 
                                            : 'border-gray-300 dark:border-gray-600 hover:border-gray-400 dark:hover:border-gray-500'
                                    ]"
                                >
                                    <div v-if="!imagePreview" class="space-y-3">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <div>
                                            <label class="cursor-pointer">
                                                <span class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                                    </svg>
                                                    Choisir une image
                                                </span>
                                                <input 
                                                    type="file" 
                                                    @change="handleImageUpload" 
                                                    class="sr-only" 
                                                    accept="image/*"
                                                />
                                            </label>
                                        </div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            Glissez-déposez une image ici ou cliquez pour sélectionner
                                        </p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">
                                            PNG, JPG, GIF jusqu'à 10MB
                                        </p>
                                    </div>

                                    <!-- Prévisualisation -->
                                    <div v-else class="space-y-3">
                                        <div class="relative inline-block">
                                            <img :src="imagePreview" alt="Prévisualisation" class="max-w-full h-48 object-contain rounded-lg">
                                            <button 
                                                @click="removeImage"
                                                type="button"
                                                class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center transition-colors"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="errors.image" class="mt-1 text-red-500 dark:text-red-400 text-sm">
                                    {{ errors.image }}
                                </div>
                            </div>

                            <!-- Type avec design amélioré -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 dark:text-gray-100 mb-3">
                                    Genre *
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <label class="relative flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer transition-all duration-200">
                                        <input type="radio" value="action" v-model="type" class="sr-only" />
                                        <div :class="[
                                            'w-4 h-4 rounded-full border-2 mr-3 flex items-center justify-center transition-all duration-200',
                                            type === 'action' 
                                                ? 'border-blue-500 bg-blue-500' 
                                                : 'border-gray-300 dark:border-gray-500'
                                        ]">
                                            <div v-if="type === 'action'" class="w-2 h-2 bg-white rounded-full"></div>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Action</span>
                                    </label>

                                    <label class="relative flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer transition-all duration-200">
                                        <input type="radio" value="aventure" v-model="type" class="sr-only" />
                                        <div :class="[
                                            'w-4 h-4 rounded-full border-2 mr-3 flex items-center justify-center transition-all duration-200',
                                            type === 'aventure' 
                                                ? 'border-blue-500 bg-blue-500' 
                                                : 'border-gray-300 dark:border-gray-500'
                                        ]">
                                            <div v-if="type === 'aventure'" class="w-2 h-2 bg-white rounded-full"></div>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Aventure</span>
                                    </label>

                                    <label class="relative flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer transition-all duration-200">
                                        <input type="radio" value="tranche de vie" v-model="type" class="sr-only" />
                                        <div :class="[
                                            'w-4 h-4 rounded-full border-2 mr-3 flex items-center justify-center transition-all duration-200',
                                            type === 'tranche de vie' 
                                                ? 'border-blue-500 bg-blue-500' 
                                                : 'border-gray-300 dark:border-gray-500'
                                        ]">
                                            <div v-if="type === 'tranche de vie'" class="w-2 h-2 bg-white rounded-full"></div>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Tranche de vie</span>
                                    </label>
                                </div>
                                <div v-if="errors.type" class="mt-1 text-red-500 dark:text-red-400 text-sm">
                                    {{ errors.type }}
                                </div>
                            </div>

                            <!-- Fichier -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                    Fichier du livre (PDF)
                                </label>
                                <div class="relative">
                                    <input 
                                        type="file" 
                                        @change="e => fichier = e.target.files[0]" 
                                        class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900/20 dark:file:text-blue-400 dark:hover:file:bg-blue-900/40 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition-all duration-200"
                                        accept=".pdf"
                                    />
                                </div>
                                <div v-if="errors.fichier" class="mt-1 text-red-500 dark:text-red-400 text-sm">
                                    {{ errors.fichier }}
                                </div>
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                    Description
                                </label>
                                <textarea 
                                    v-model="description" 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent resize-none transition-all duration-200"
                                    rows="4" 
                                    placeholder="Décrivez votre livre, son intrigue, ses personnages..."
                                ></textarea>
                                <div v-if="errors.description" class="mt-1 text-red-500 dark:text-red-400 text-sm">
                                    {{ errors.description }}
                                </div>
                            </div>

                            <!-- Boutons d'action -->
                            <div class="flex flex-col sm:flex-row gap-3 pt-6">
                                <button 
                                    type="submit" 
                                    class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-semibold rounded-xl focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-900/40 transition-all duration-200 shadow-lg hover:shadow-xl"
                                >
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Ajouter le livre
                                </button>
                                
                                <button 
                                    type="button" 
                                    @click="resetForm"
                                    class="sm:flex-none inline-flex items-center justify-center px-6 py-3 bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-300 font-semibold rounded-xl transition-all duration-200"
                                >
                                    Réinitialiser
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>je colle 

<style scoped>
/* Animations personnalisées */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-container {
    animation: slideInUp 0.6s ease-out;
}

/* Effets de focus améliorés */
input:focus, textarea:focus, select:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Style pour le drag & drop */
.drag-active {
    transform: scale(1.02);
}

/* Transitions fluides */
* {
    transition-property: background-color, border-color, color, fill, stroke, opacity, box-shadow, transform;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}
</style>