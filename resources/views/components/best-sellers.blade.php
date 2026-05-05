<!-- Best Sellers Section -->
<section class="section-container">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="section-title flex items-center gap-3">
                <span class="text-4xl">🏆</span>
                Top Sản Phẩm Bán Chạy
            </h2>
            <p class="section-subtitle">Được khách hàng tin tưởng và lựa chọn nhiều nhất</p>
        </div>
        <a href="{{ route('products.index') }}" class="hidden md:flex items-center gap-2 text-blue-600 hover:text-blue-700 font-semibold group">
            Xem tất cả
            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        @forelse($bestSellers ?? [] as $index => $product)
            <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-2xl hover:border-blue-200 transition-all duration-300 group relative">
                <!-- Ranking Badge -->
                @if($index < 3)
                    <div class="absolute top-3 left-3 z-10">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full {{ $index === 0 ? 'bg-gradient-to-br from-yellow-400 to-yellow-600' : ($index === 1 ? 'bg-gradient-to-br from-gray-300 to-gray-500' : 'bg-gradient-to-br from-orange-400 to-orange-600') }} shadow-lg">
                            <span class="text-white font-black text-lg">#{{ $index + 1 }}</span>
                        </div>
                    </div>
                @else
                    <div class="absolute top-3 left-3 z-10">
                        <div class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            #{{ $index + 1 }}
                        </div>
                    </div>
                @endif

                <!-- Hot Badge -->
                <div class="absolute top-3 right-3 z-10">
                    <div class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1 animate-pulse">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
                        </svg>
                        HOT
                    </div>
                </div>

                <a href="{{ route('products.show', $product->slug) }}" class="block">
                    <!-- Product Image -->
                    <div class="relative bg-gray-50 aspect-square overflow-hidden">
                        <img src="{{ asset('storage/' . $product->main_image) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-contain p-4 group-hover:scale-110 transition-transform duration-500">
                    </div>

                    <!-- Product Info -->
                    <div class="p-4">
                        <!-- Brand -->
                        <p class="text-xs text-blue-600 font-semibold mb-1">{{ $product->brand->name ?? 'NextTech' }}</p>
                        
                        <!-- Name -->
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 min-h-[2.5rem] group-hover:text-blue-600 transition-colors">
                            {{ $product->name }}
                        </h3>

                        <!-- Sales Stats -->
                        <div class="flex items-center gap-2 mb-3">
                            <div class="flex items-center gap-1 text-orange-500">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-500">({{ rand(100, 500) }})</span>
                        </div>

                        <!-- Sold Count -->
                        <div class="bg-blue-50 rounded-lg px-3 py-2 mb-3">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">Đã bán:</span>
                                <span class="font-bold text-blue-600">{{ number_format(rand(50, 200)) }}+</span>
                            </div>
                            <!-- Progress Bar -->
                            <div class="mt-2 h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full" style="width: {{ rand(60, 95) }}%"></div>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="border-t border-gray-100 pt-3">
                            @if($product->sale_price)
                                <div class="flex items-baseline gap-2 mb-1">
                                    <span class="text-xl font-bold text-red-600">
                                        {{ number_format($product->sale_price, 0, ',', '.') }}₫
                                    </span>
                                    <span class="text-sm text-gray-400 line-through">
                                        {{ number_format($product->price, 0, ',', '.') }}₫
                                    </span>
                                </div>
                                <span class="inline-block bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded">
                                    -{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                                </span>
                            @else
                                <span class="text-xl font-bold text-gray-900">
                                    {{ number_format($product->price, 0, ',', '.') }}₫
                                </span>
                            @endif
                        </div>

                        <!-- Stock Warning -->
                        @if($product->stock < 10)
                            <div class="mt-3 flex items-center gap-1 text-xs text-orange-600">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                Chỉ còn {{ $product->stock }} sản phẩm
                            </div>
                        @endif
                    </div>
                </a>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">Chưa có dữ liệu sản phẩm bán chạy</p>
            </div>
        @endforelse
    </div>

    <!-- View All Button (Mobile) -->
    <div class="mt-6 text-center md:hidden">
        <a href="{{ route('products.index') }}" class="btn-primary inline-block">
            Xem tất cả sản phẩm
        </a>
    </div>
</section>
