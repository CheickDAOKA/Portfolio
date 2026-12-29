@extends('admin.layout')

@section('title', $project->exists ? 'Modifier le projet' : 'Nouveau projet')
@section('header', $project->exists ? 'Modifier le projet' : 'Nouveau projet')

@section('header_actions')
    <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Retour
    </a>
@endsection

@section('content')
    @php
        $input = 'w-full px-3.5 py-2.5 rounded-xl bg-gray-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 text-sm text-gray-900 dark:text-white placeholder:text-gray-400 focus:bg-white dark:focus:bg-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition-all';
    @endphp

    <form method="POST" enctype="multipart/form-data"
          action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
        @csrf
        @if($project->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Colonne principale --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-6 space-y-5">
                    <div>
                        <h2 class="text-base font-bold text-gray-900 dark:text-white">Informations générales</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Ces informations s'affichent sur la carte du projet.</p>
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Titre *</label>
                        <input id="title" name="title" value="{{ old('title', $project->title) }}" placeholder="Ex. Faso Tourisme" class="{{ $input }}" required>
                        @error('title')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Catégorie *</label>
                        <select id="category" name="category" class="{{ $input }}">
                            @foreach($categories as $c)
                                <option value="{{ $c }}" @selected(old('category', $project->category) === $c)>{{ $c }}</option>
                            @endforeach
                        </select>
                        @error('category')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Description</label>
                        <textarea id="description" name="description" rows="4" placeholder="Décris brièvement le problème résolu et les technologies utilisées…" class="{{ $input }} resize-y">{{ old('description', $project->description) }}</textarea>
                        @error('description')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-6 space-y-5">
                    <div>
                        <h2 class="text-base font-bold text-gray-900 dark:text-white">Liens du projet</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Au moins un lien permet au bouton « Explorer le projet » d'ouvrir la page.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="github_url" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Dépôt GitHub</label>
                            <input id="github_url" name="github_url" value="{{ old('github_url', $project->github_url) }}" placeholder="https://github.com/…" class="{{ $input }}">
                            @error('github_url')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="project_url" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Site / Démo en ligne</label>
                            <input id="project_url" name="project_url" value="{{ old('project_url', $project->project_url) }}" placeholder="https://…" class="{{ $input }}">
                            @error('project_url')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Colonne latérale --}}
            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-6 space-y-4">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">Aperçu visuel</h2>

                    <div class="aspect-video rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-800 border border-dashed border-gray-300 dark:border-gray-700 flex items-center justify-center">
                        <img id="image-preview"
                             src="{{ old('image_url', $project->image_url) }}"
                             alt=""
                             class="w-full h-full object-cover {{ old('image_url', $project->image_url) ? '' : 'hidden' }}">
                        <span id="image-placeholder" class="text-xs text-gray-400 {{ old('image_url', $project->image_url) ? 'hidden' : '' }}">Aucune image</span>
                    </div>

                    <div>
                        <label for="image_file" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Importer un fichier</label>
                        <input id="image_file" type="file" name="image_file" accept="image/*" class="block w-full text-xs text-gray-500 dark:text-gray-400 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 dark:file:bg-blue-950/60 dark:file:text-blue-300 hover:file:bg-blue-100 cursor-pointer">
                        <p class="text-[11px] text-gray-400 mt-1">JPG, PNG, WebP ou GIF — 4 Mo max.</p>
                        @error('image_file')<p class="text-red-600 dark:text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="image_url" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">… ou URL de l'image</label>
                        <input id="image_url" name="image_url" value="{{ old('image_url', $project->image_url) }}" placeholder="https://… ou /images/…" class="{{ $input }}">
                        @error('image_url')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-6 space-y-5">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))
                               class="mt-0.5 w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <div>
                            <span class="block text-sm font-semibold text-gray-900 dark:text-white">Mettre en avant</span>
                            <span class="block text-xs text-gray-500 dark:text-gray-400">Marque ce projet comme réalisation principale.</span>
                        </div>
                    </label>

                    <div class="pt-4 border-t border-gray-100 dark:border-gray-800 flex items-center gap-3">
                        <button type="submit" class="flex-1 py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm shadow-blue-600/20 transition-colors">
                            Enregistrer
                        </button>
                        <a href="{{ route('admin.projects.index') }}" class="py-2.5 px-4 rounded-xl border border-gray-200 dark:border-gray-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                            Annuler
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        (function () {
            const fileInput = document.getElementById('image_file');
            const urlInput = document.getElementById('image_url');
            const preview = document.getElementById('image-preview');
            const placeholder = document.getElementById('image-placeholder');

            function showPreview(src) {
                if (src) {
                    preview.src = src;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                } else {
                    preview.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                }
            }

            fileInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) showPreview(URL.createObjectURL(file));
            });

            urlInput.addEventListener('input', function () {
                if (!fileInput.files.length) showPreview(urlInput.value.trim());
            });
        })();
    </script>
@endsection
