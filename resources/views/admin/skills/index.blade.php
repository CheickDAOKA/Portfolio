@extends('admin.layout')

@section('title', 'Compétences')
@section('header', 'Compétences')

@section('header_actions')
    <a href="{{ route('admin.skills.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm shadow-blue-600/20 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nouvelle compétence
    </a>
@endsection

@section('content')
    @php
        $avgProficiency = $skills->whereNotNull('proficiency')->avg('proficiency');
        $categoriesCount = $skills->pluck('category')->unique()->count();
        $badgeStyles = [
            'Frontend' => 'bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800/80',
            'Backend' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800/80',
            'Data' => 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-950/60 dark:text-purple-300 dark:border-purple-800/80',
            'Outils & DevOps' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800/80',
        ];
    @endphp

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total compétences</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $skills->count() }}</p>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Niveau moyen</p>
            <p class="mt-2 text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $avgProficiency !== null ? round($avgProficiency).'%' : '—' }}</p>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Catégories couvertes</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $categoriesCount }} / 4</p>
        </div>
    </div>

    {{-- Table des compétences --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 shadow-xs overflow-hidden">
        @if($skills->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="w-12 h-12 rounded-2xl bg-gray-100 dark:bg-gray-800 text-gray-400 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Aucune compétence enregistrée</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ajoute tes langages, frameworks et outils pour la section Compétences.</p>
                <a href="{{ route('admin.skills.create') }}" class="mt-5 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors">
                    Ajouter une compétence
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50/80 dark:bg-gray-800/50 border-b border-gray-200/80 dark:border-gray-800 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="py-3.5 px-5">Compétence</th>
                            <th class="py-3.5 px-4">Catégorie</th>
                            <th class="py-3.5 px-4">Niveau</th>
                            <th class="py-3.5 px-4">Icône</th>
                            <th class="py-3.5 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach($skills as $skill)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-gray-800/40 transition-colors">
                                <td class="py-4 px-5 font-semibold text-gray-900 dark:text-white">{{ $skill->name }}</td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeStyles[$skill->category] ?? 'bg-gray-100 text-gray-700 border-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700' }}">
                                        {{ $skill->category }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 min-w-[160px]">
                                    @if($skill->proficiency !== null)
                                        <div class="flex items-center gap-3">
                                            <div class="flex-1 h-2 rounded-full bg-gray-100 dark:bg-gray-800 overflow-hidden">
                                                <div class="h-full rounded-full bg-blue-600 dark:bg-blue-500" style="width: {{ min(100, max(0, $skill->proficiency)) }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-gray-600 dark:text-gray-400 w-9 text-right">{{ $skill->proficiency }}%</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($skill->icon)
                                        <code class="px-2 py-1 rounded-md bg-gray-100 dark:bg-gray-800 text-xs text-gray-600 dark:text-gray-300">{{ $skill->icon }}</code>
                                    @else
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.skills.edit', $skill) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                                            Modifier
                                        </a>
                                        <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette compétence ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/50 transition-colors">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
