@extends('admin.layout')

@section('title', 'Parcours')
@section('header', 'Mon Parcours')

@section('header_actions')
    <a href="{{ route('admin.journeys.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm shadow-blue-600/20 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nouvelle étape
    </a>
@endsection

@section('content')
    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total étapes</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $journeys->count() }}</p>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Dernière mise à jour</p>
            <p class="mt-2 text-xl font-bold text-gray-900 dark:text-white">
                {{ $journeys->max('updated_at') ? $journeys->max('updated_at')->format('d/m/Y') : '—' }}
            </p>
        </div>
    </div>

    {{-- Table des étapes --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200/80 dark:border-gray-800 shadow-xs overflow-hidden">
        @if($journeys->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="w-12 h-12 rounded-2xl bg-gray-100 dark:bg-gray-800 text-gray-400 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Aucune étape pour le moment</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ajoute les formations, diplômes et expériences de ton parcours.</p>
                <a href="{{ route('admin.journeys.create') }}" class="mt-5 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors">
                    Ajouter une étape
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50/80 dark:bg-gray-800/50 border-b border-gray-200/80 dark:border-gray-800 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="py-3.5 px-5">Ordre</th>
                            <th class="py-3.5 px-5">Titre & Organisation</th>
                            <th class="py-3.5 px-4">Période</th>
                            <th class="py-3.5 px-4">Thème / Icône</th>
                            <th class="py-3.5 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach($journeys as $journey)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-gray-800/40 transition-colors">
                                <td class="py-4 px-5 font-semibold text-gray-500 dark:text-gray-400 w-16">
                                    #{{ $journey->sort_order }}
                                </td>
                                <td class="py-4 px-5">
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $journey->title }}</div>
                                    @if($journey->organization)
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $journey->organization }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                                        {{ $journey->period }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2 text-xs">
                                        <span class="w-3 h-3 rounded-full bg-{{ $journey->color }}-500 inline-block"></span>
                                        <span class="capitalize text-gray-700 dark:text-gray-300">{{ $journey->color }} ({{ $journey->icon }})</span>
                                    </div>
                                </td>
                                <td class="py-4 px-5 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.journeys.edit', $journey) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                                            Modifier
                                        </a>
                                        <form action="{{ route('admin.journeys.destroy', $journey) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette étape ?')">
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
