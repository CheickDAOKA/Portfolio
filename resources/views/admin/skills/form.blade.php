@extends('admin.layout')

@section('title', $skill->exists ? 'Modifier la compétence' : 'Nouvelle compétence')
@section('header', $skill->exists ? 'Modifier la compétence' : 'Nouvelle compétence')

@section('header_actions')
    <a href="{{ route('admin.skills.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Retour
    </a>
@endsection

@section('content')
    @php
        $input = 'w-full px-3.5 py-2.5 rounded-xl bg-gray-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 text-sm text-gray-900 dark:text-white placeholder:text-gray-400 focus:bg-white dark:focus:bg-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none transition-all';
        $proficiency = old('proficiency', $skill->proficiency ?? 70);
    @endphp

    <form method="POST"
          action="{{ $skill->exists ? route('admin.skills.update', $skill) : route('admin.skills.store') }}"
          class="max-w-2xl bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-6 sm:p-8 space-y-6">
        @csrf
        @if($skill->exists)
            @method('PUT')
        @endif

        <div>
            <h2 class="text-base font-bold text-gray-900 dark:text-white">Détails de la compétence</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Elle sera classée dans sa catégorie sur la section Compétences.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Nom *</label>
                <input id="name" name="name" value="{{ old('name', $skill->name) }}" placeholder="Ex. Laravel, Flutter, Docker" class="{{ $input }}" required>
                @error('name')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Catégorie *</label>
                <select id="category" name="category" class="{{ $input }}">
                    @foreach($categories as $c)
                        <option value="{{ $c }}" @selected(old('category', $skill->category) === $c)>{{ $c }}</option>
                    @endforeach
                </select>
                @error('category')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="proficiency" class="text-sm font-semibold text-gray-700 dark:text-gray-300">Niveau de maîtrise</label>
                <span id="proficiency-label" class="text-xs font-bold text-blue-600 dark:text-blue-400">{{ $proficiency }}%</span>
            </div>
            <div class="flex items-center gap-4">
                <input id="proficiency-range" type="range" min="0" max="100" value="{{ $proficiency }}"
                       class="flex-1 accent-blue-600 cursor-pointer">
                <input id="proficiency" type="number" name="proficiency" min="0" max="100" value="{{ $proficiency }}"
                       class="w-20 px-3 py-2 rounded-xl bg-gray-50 dark:bg-gray-950 border border-gray-200 dark:border-gray-800 text-sm text-center font-semibold text-gray-900 dark:text-white focus:border-blue-500 focus:outline-none">
            </div>
            @error('proficiency')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="icon" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Icône (classes Font Awesome)</label>
            <input id="icon" name="icon" value="{{ old('icon', $skill->icon) }}" placeholder="fa-brands fa-docker" class="{{ $input }}">
            <p class="text-[11px] text-gray-400 mt-1">Optionnel — ex. <code class="text-gray-500 dark:text-gray-300">fa-brands fa-laravel</code>, <code class="text-gray-500 dark:text-gray-300">fa-solid fa-database</code>.</p>
            @error('icon')<p class="text-red-600 dark:text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
        </div>

        <div class="pt-4 border-t border-gray-100 dark:border-gray-800 flex items-center gap-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm shadow-blue-600/20 transition-colors">
                Enregistrer
            </button>
            <a href="{{ route('admin.skills.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                Annuler
            </a>
        </div>
    </form>

    <script>
        (function () {
            const range = document.getElementById('proficiency-range');
            const number = document.getElementById('proficiency');
            const label = document.getElementById('proficiency-label');

            range.addEventListener('input', function () {
                number.value = range.value;
                label.textContent = range.value + '%';
            });

            number.addEventListener('input', function () {
                const v = Math.min(100, Math.max(0, Number(number.value) || 0));
                range.value = v;
                label.textContent = v + '%';
            });
        })();
    </script>
@endsection
