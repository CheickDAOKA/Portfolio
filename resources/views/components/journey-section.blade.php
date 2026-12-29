@php
    $journeys = \App\Models\Journey::orderBy('sort_order', 'asc')->orderBy('created_at', 'asc')->get();

    $colorStyles = [
        'blue' => [
            'icon_bg' => 'bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white dark:bg-blue-950/60 dark:text-blue-400 dark:group-hover:bg-blue-600 dark:group-hover:text-white',
            'badge' => 'bg-blue-100 text-blue-700 dark:bg-blue-950/80 dark:text-blue-300',
        ],
        'indigo' => [
            'icon_bg' => 'bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white dark:bg-indigo-950/60 dark:text-indigo-400 dark:group-hover:bg-indigo-600 dark:group-hover:text-white',
            'badge' => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950/80 dark:text-indigo-300',
        ],
        'teal' => [
            'icon_bg' => 'bg-teal-50 text-teal-600 group-hover:bg-teal-600 group-hover:text-white dark:bg-teal-950/60 dark:text-teal-400 dark:group-hover:bg-teal-600 dark:group-hover:text-white',
            'badge' => 'bg-teal-100 text-teal-700 dark:bg-teal-950/80 dark:text-teal-300',
        ],
        'gray' => [
            'icon_bg' => 'bg-gray-100 text-gray-700 group-hover:bg-gray-800 group-hover:text-white dark:bg-gray-800 dark:text-gray-300 dark:group-hover:bg-gray-700 dark:group-hover:text-white',
            'badge' => 'bg-gray-200 text-gray-800 dark:bg-gray-800 dark:text-gray-200',
        ],
    ];
@endphp

<section id="parcours" class="relative py-24 bg-gray-50 dark:bg-[#141413] border-t border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-100 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-900 text-blue-700 dark:text-blue-400 text-xs font-semibold uppercase tracking-widest mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                Évolution
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-gray-900 dark:text-white tracking-tight mb-4">
                Mon Parcours
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Un aperçu de mon évolution académique et professionnelle, guidée par la passion pour la Data et l'innovation.
            </p>
        </div>

        {{-- Grille de Cartes --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($journeys as $journey)
                @php
                    $style = $colorStyles[$journey->color] ?? $colorStyles['blue'];
                @endphp
                <div class="relative bg-white dark:bg-gray-900 p-8 rounded-2xl shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] dark:hover:shadow-[0_8px_30px_rgb(0,0,0,0.3)] transition-all duration-300 border border-gray-100 dark:border-gray-800 group flex flex-col">
                    <div class="w-14 h-14 {{ $style['icon_bg'] }} rounded-xl flex items-center justify-center mb-6 transition-colors duration-300">
                        @if($journey->icon === 'bolt')
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        @elseif($journey->icon === 'academic')
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z" /><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" /></svg>
                        @else
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        @endif
                    </div>
                    <span class="inline-block px-3 py-1 {{ $style['badge'] }} rounded-full text-xs font-bold mb-4 tracking-wide uppercase self-start">{{ $journey->period }}</span>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">{{ $journey->title }}</h3>
                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-4 flex-1">
                        {{ $journey->description }}
                    </p>
                    @if($journey->organization)
                        <div class="mt-auto pt-4 border-t border-gray-100 dark:border-gray-800">
                            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ $journey->organization }}</span>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500 dark:text-gray-400">
                    Aucune étape de parcours enregistrée pour le moment.
                </div>
            @endforelse
        </div>
    </div>
</section>
