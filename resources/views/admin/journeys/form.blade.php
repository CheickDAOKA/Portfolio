@extends('admin.layout')

@section('title', $journey->exists ? 'Modifier l\'étape' : 'Nouvelle étape de parcours')
@section('header', $journey->exists ? 'Modifier l\'étape' : 'Nouvelle étape de parcours')

@section('header_actions')
    <a href="{{ route('admin.journeys.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Retour
    </a>
@endsection

@section('content')
    @php
        $input = 'w-full px-3.5 py-2.5 rounded-xl bg-gray-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 text-sm text-gray-900 dark:text-white placeholder:text-gray-400 focus:bg-white dark:focus:bg-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition-all';
    @endphp

    <form method="POST"
          action="{{ $journey->exists ? route('admin.journeys.update', $journey) : route('admin.journeys.store') }}"
          class="max-w-3xl bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-6 sm:p-8 space-y-6">
        @csrf
        @if($journey->exists)
            @method('PUT')
        @endif

        <div>
            <h2 class="text-base font-bold text-gray-900 dark:text-white">Détails de l'étape</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Ces informations apparaîtront dans la grille de cartes de la section Parcours.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Titre *</label>
                <input id="title" name="title" value="{{ old('title', $journey->title) }}" placeholder="Ex. Data Engineering, IA & 10000 Codeurs" class="{{ $input }}" required>
                @error('title')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="period" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Période / Statut (badge) *</label>
                <input id="period" name="period" value="{{ old('period', $journey->period) }}" placeholder="Ex. En cours (2026), 2025, Diplômé" class="{{ $input }}" required>
                @error('period')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="organization" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Organisation / École</label>
                <input id="organization" name="organization" value="{{ old('organization', $journey->organization) }}" placeholder="Ex. FORCE-N / 10000 Codeurs" class="{{ $input }}">
                @error('organization')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="color" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Couleur du thème *</label>
                <select id="color" name="color" class="{{ $input }}">
                    @foreach($colors as $color)
                        <option value="{{ $color }}" @selected(old('color', $journey->color) === $color)>{{ ucfirst($color) }}</option>
                    @endforeach
                </select>
                @error('color')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="icon" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Icône *</label>
                <select id="icon" name="icon" class="{{ $input }}">
                    <option value="briefcase" @selected(old('icon', $journey->icon) === 'briefcase')>Mallette (Pro / Stage)</option>
                    <option value="bolt" @selected(old('icon', $journey->icon) === 'bolt')>Éclair (Formation / Spécialisation)</option>
                    <option value="academic" @selected(old('icon', $journey->icon) === 'academic')>Chapeau (Diplôme / Université)</option>
                </select>
                @error('icon')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="sort_order" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Ordre d'affichage</label>
            <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $journey->sort_order ?? 0) }}" class="w-32 {{ $input }}">
            <p class="text-[11px] text-gray-400 mt-1">Les chiffres les plus petits s'affichent en premier (1, 2, 3...).</p>
            @error('sort_order')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Description *</label>
            <textarea id="description" name="description" rows="5" placeholder="Décrivez votre expérience ou formation..." class="{{ $input }} resize-y" required>{{ old('description', $journey->description) }}</textarea>
            @error('description')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
        </div>

        <div class="pt-4 border-t border-gray-100 dark:border-gray-800 flex items-center gap-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm shadow-blue-600/20 transition-colors">
                Enregistrer
            </button>
            <a href="{{ route('admin.journeys.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                Annuler
            </a>
        </div>
    </form>
@endsection
