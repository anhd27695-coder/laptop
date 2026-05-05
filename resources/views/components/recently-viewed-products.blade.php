@props(['products'])

@if($products->isNotEmpty())
<div class="mt-16">
    <div class="flex items-center gap-3 mb-8">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Sản phẩm đã xem gần đây</h2>
            <p class="text-sm text-gray-500 dark:text-slate-400">Tối đa 5 sản phẩm, mới nhất trước</p>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
        @foreach($products as $rv)
            <a href="{{ route('products.show', $rv->slug) }}" class="group flex flex-col h-full bg-white dark:bg-slate-900 rounded-2xl overflow-hidden border border-gray-100 dark:border-slate-800 hover:shadow-xl dark:hover:shadow-slate-900/50 transition-all duration-300 hover:-translate-y-1">
                <div class="relative aspect-square bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-800 dark:to-slate-900 overflow-hidden">
                    @if($rv->main_image)
                        <img src="{{ asset('storage/' . $rv->main_image) }}"
                             alt="{{ $rv->name }}"
                             class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="p-4 flex flex-col flex-grow">
                    @if($rv->brand)
                        <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider mb-1">{{ $rv->brand->name }}</span>
                    @endif
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-3 line-clamp-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors min-h-[2.5rem]">
                        {{ $rv->name }}
                    </h3>
                    <div class="mt-auto pt-3 border-t border-gray-100 dark:border-slate-800">
                        @if($rv->sale_price && $rv->sale_price < $rv->price)
                            <div class="flex flex-col">
                                <span class="text-lg font-bold text-red-600 dark:text-red-400">
                                    {{ number_format($rv->sale_price, 0, ',', '.') }}₫
                                </span>
                                <span class="text-xs text-gray-400 line-through">
                                    {{ number_format($rv->price, 0, ',', '.') }}₫
                                </span>
                            </div>
                        @else
                            <span class="text-lg font-bold text-gray-900 dark:text-white">
                                {{ number_format($rv->price, 0, ',', '.') }}₫
                            </span>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endif
