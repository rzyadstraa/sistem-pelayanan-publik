<x-app-layout>
    <div class="p-6 bg-gray-50">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Ulasan Warga</h1>
            <p class="text-gray-600">Lihat feedback dan penilaian warga terhadap layanan</p>
        </div>

        {{-- Statistik --}}
        @if($stats && $stats['totalReviews'] > 0)
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <p class="text-3xl font-bold text-[#1565C0]">{{ $stats['totalReviews'] }}</p>
                    <p class="text-sm font-medium text-gray-600">Total Ulasan</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <p class="text-3xl font-bold text-[#009688]">{{ number_format($stats['averageRating'],1) }}</p>
                    <p class="text-sm font-medium text-gray-600">Rating Rata-rata</p>
                    <div class="flex justify-center mt-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="text-lg {{ $i <= round($stats['averageRating']) ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                        @endfor
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <p class="text-3xl font-bold text-green-600">{{ $stats['ratingCount'][5] + $stats['ratingCount'][4] }}</p>
                    <p class="text-sm font-medium text-gray-600">Review Positif</p>
                    <p class="text-xs text-gray-500">(Rating 4-5)</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <p class="text-3xl font-bold text-red-600">{{ $stats['ratingCount'][1] + $stats['ratingCount'][2] }}</p>
                    <p class="text-sm font-medium text-gray-600">Review Negatif</p>
                    <p class="text-xs text-gray-500">(Rating 1-2)</p>
                </div>
            </div>

            {{-- Distribusi Rating --}}
            <div class="bg-white rounded-lg shadow mb-8 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Distribusi Rating</h3>
                <div class="space-y-3">
                    @foreach([5,4,3,2,1] as $rating)
                        @php
                            $count = $stats['ratingCount'][$rating];
                            $percentage = $stats['totalReviews'] > 0 ? ($count / $stats['totalReviews']) * 100 : 0;
                        @endphp
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center space-x-1 w-16">
                                <span class="text-sm font-medium">{{ $rating }}</span>
                                <span class="text-yellow-400">★</span>
                            </div>
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="text-sm text-gray-600 w-12 text-right">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Filter & Sort --}}
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <form action="{{ route('admin.reviews.index') }}" method="GET" class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
                    <h2 class="text-lg font-semibold text-gray-900">Daftar Ulasan</h2>
                    <div class="flex space-x-4">
                        <select name="rating" class="form-input text-sm">
                            <option value="">Semua Rating</option>
                            <option value="5" @selected(request('rating') == 5)>5 Bintang</option>
                            <option value="4" @selected(request('rating') == 4)>4 Bintang</option>
                            <option value="3" @selected(request('rating') == 3)>3 Bintang</option>
                            <option value="2" @selected(request('rating') == 2)>2 Bintang</option>
                            <option value="1" @selected(request('rating') == 1)>1 Bintang</option>
                        </select>
                        <select name="sort_by" class="form-input text-sm">
                            <option value="newest" @selected(request('sort_by') == 'newest')>Terbaru</option>
                            <option value="oldest" @selected(request('sort_by') == 'oldest')>Terlama</option>
                            <option value="highest" @selected(request('sort_by') == 'highest')>Rating Tertinggi</option>
                            <option value="lowest" @selected(request('sort_by') == 'lowest')>Rating Terendah</option>
                        </select>
                        <button type="submit" class="bg-[#1565C0] text-white px-4 py-2 rounded text-sm">Terapkan</button>
                    </div>
                </form>
            </div>

            {{-- List Ulasan --}}
            <div class="p-6 space-y-6">
                @forelse ($reviews as $review)
                    <div class="border border-gray-200 rounded-lg p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-[#1565C0] rounded-full flex items-center justify-center">
                                    <span class="text-white font-semibold">
                                        {{ strtoupper(substr($review->user->profile->nama,0,1)) }}
                                    </span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $review->user->profile->nama }}</h4>
                                    <p class="text-sm text-gray-600">
                                        {{ $review->application->service->nama }} • {{ \Carbon\Carbon::parse($review->tanggal)->isoFormat('D MMM YYYY') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center space-x-2 mb-1">
                                    <div class="flex">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="text-lg {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                                        @endfor
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">({{ $review->rating }}/5)</span>
                                </div>
                                <p class="text-sm text-gray-600">
                                    @switch($review->rating)
                                        @case(1) Sangat Tidak Puas @break
                                        @case(2) Tidak Puas @break
                                        @case(3) Cukup @break
                                        @case(4) Puas @break
                                        @case(5) Sangat Puas @break
                                    @endswitch
                                </p>
                            </div>
                        </div>

                        @if($review->komentar)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <p class="text-gray-700 leading-relaxed">"{{ $review->komentar }}"</p>
                            </div>
                        @endif

                        <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between text-xs text-gray-500">
                            <span>ID Permohonan: #{{ $review->application_id }}</span>
                            <span>NIK: {{ $review->user->profile->nik }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <p class="text-lg">Tidak ada ulasan ditemukan.</p>
                        <p class="text-sm">Ulasan akan muncul setelah warga memberikan feedback</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
