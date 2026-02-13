<x-app-layout>
    <div class="relative bg-slate-900 pt-16 pb-20 lg:pt-24 lg:pb-28 overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 32px 32px;"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl">
                <span class="block">Find your next</span>
                <span class="block text-indigo-400">Laravel Masterpiece</span>
            </h1>
            <p class="mt-3 max-w-md mx-auto text-base text-slate-300 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                The curated job board for artisans. Connect with top companies looking for Laravel, Livewire, and Filament experts.
            </p>

            <div class="mt-10 max-w-3xl mx-auto">
                <div class="bg-white p-2 rounded-lg shadow-lg flex flex-col sm:flex-row gap-2">
                    <div class="flex-grow relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" class="block w-full pl-10 pr-3 py-3 border-none rounded-md leading-5 bg-transparent placeholder-slate-400 focus:outline-none focus:ring-0 sm:text-sm" placeholder="Job title, keywords, or company">
                    </div>
                    
                    <div class="h-px bg-slate-200 sm:h-auto sm:w-px my-1"></div> <div class="flex-grow relative sm:w-1/3">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <input type="text" class="block w-full pl-10 pr-3 py-3 border-none rounded-md leading-5 bg-transparent placeholder-slate-400 focus:outline-none focus:ring-0 sm:text-sm" placeholder="Remote or City">
                    </div>

                    <button class="flex-shrink-0 bg-indigo-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-indigo-700 transition duration-150 ease-in-out">
                        Search Jobs
                    </button>
                </div>
                <p class="mt-3 text-sm text-slate-400">Popular: <span class="text-indigo-400 cursor-pointer hover:underline">Backend</span>, <span class="text-indigo-400 cursor-pointer hover:underline">Full Stack</span>, <span class="text-indigo-400 cursor-pointer hover:underline">Filament</span></p>
            </div>
        </div>
    </div>

    <div class="bg-slate-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-slate-900">Latest Opportunities</h2>
                <a href="#" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm flex items-center">
                    View all jobs 
                    <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>

            <div class="space-y-4">
                
                <a href="#" class="group block bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md hover:border-indigo-300 transition-all duration-200">
                    <div class="p-6 sm:flex sm:items-center sm:justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-16 w-16 bg-indigo-50 rounded-lg flex items-center justify-center border border-indigo-100 text-indigo-600 font-bold text-xl">
                                L
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">
                                    Senior Laravel Developer
                                </h3>
                                <div class="mt-1 flex items-center text-sm text-slate-500">
                                    <span class="font-medium text-slate-900">Laracasts</span>
                                    <span class="mx-2 text-slate-300">&bullet;</span>
                                    <span>Remote (US)</span>
                                </div>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        $120k - $150k
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                        Full-time
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 sm:mt-0 flex flex-col items-end gap-2">
                            <span class="text-sm text-slate-400">Posted 2h ago</span>
                            <span class="hidden group-hover:inline-flex items-center text-sm font-medium text-indigo-600">
                                Apply Now 
                                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </span>
                        </div>
                    </div>
                </a>
                <a href="#" class="group block bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md hover:border-indigo-300 transition-all duration-200">
                    <div class="p-6 sm:flex sm:items-center sm:justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-16 w-16 bg-orange-50 rounded-lg flex items-center justify-center border border-orange-100 text-orange-600 font-bold text-xl">
                                S
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">
                                    Full Stack Engineer (TALL Stack)
                                </h3>
                                <div class="mt-1 flex items-center text-sm text-slate-500">
                                    <span class="font-medium text-slate-900">Spatie</span>
                                    <span class="mx-2 text-slate-300">&bullet;</span>
                                    <span>Antwerp, Belgium (Hybrid)</span>
                                </div>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">
                                        €60k - €80k
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                        Mid-Level
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 sm:mt-0 flex flex-col items-end gap-2">
                            <span class="text-sm text-slate-400">Posted 1d ago</span>
                            <span class="hidden group-hover:inline-flex items-center text-sm font-medium text-indigo-600">
                                Apply Now 
                                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </span>
                        </div>
                    </div>
                </a>
                </div>
            
            <div class="mt-10 text-center">
                <button type="button" class="inline-flex items-center px-6 py-3 border border-slate-300 shadow-sm text-sm font-medium rounded-md text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Load More Jobs
                </button>
            </div>
        </div>
    </div>
</x-app-layout>