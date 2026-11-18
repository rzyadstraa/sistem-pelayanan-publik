<x-app-layout>
    <div class="p-6 bg-gray-50">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Beri Ulasan</h1>
            <p class="text-gray-600">Berikan penilaian untuk layanan yang telah Anda terima</p>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                <p class="font-medium">Ulasan berhasil dikirim!</p>
                <p class="text-sm">Terima kasih atas feedback Anda.</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Form Ulasan Baru --}}
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-lg font-semibold text-gray-900">Tulis Ulasan Baru</h2>
                </div>

                <form action="{{ route('warga.reviews.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    {{-- Pilih Permohonan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Permohonan <span class="text-red-500">*</span></label>
                        <select name="application_id" required class="form-select w-full">
                            <option value="">Pilih permohonan yang ingin diulas</option>
                            @foreach($reviewableApplications as $app)
                                <option value="{{ $app->id }}">
                                    {{ $app->service->nama }} - {{ \Carbon\Carbon::parse($app->tanggal)->isoFormat('D MMM YYYY') }}
                                </option>
                            @endforeach
                        </select>
                        @if($reviewableApplications->isEmpty())
                            <p class="text-sm text-gray-500 mt-2">
                                Tidak ada permohonan yang bisa diulas. Semua permohonan sudah diulas atau belum selesai.
                            </p>
                        @endif
                    </div>

                    {{-- Rating pakai bintang --}}
                    <div x-data="{ rating: 0 }">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rating <span class="text-red-500">*</span></label>
                        <div class="flex items-center space-x-2">
                            <div class="flex space-x-1">
                                <template x-for="i in 5">
                                    <button type="button"
                                        @click="rating = i; $refs.input.value = i"
                                        :class="i <= rating ? 'text-yellow-400' : 'text-gray-300'"
                                        class="text-2xl hover:text-yellow-300">
                                        ★
                                    </button>
                                </template>
                            </div>
                            <span class="text-sm text-gray-600" x-text="rating === 1 ? '(Sangat Tidak Puas)' : rating === 2 ? '(Tidak Puas)' : rating === 3 ? '(Cukup)' : rating === 4 ? '(Puas)' : rating === 5 ? '(Sangat Puas)' : ''"></span>
                        </div>
                        <input type="hidden" name="rating" x-ref="input" required>
                    </div>

                    {{-- Komentar --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Komentar</label>
                        <textarea name="komentar" rows="4" class="form-input w-full" placeholder="Bagikan pengalaman Anda..."></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-[#1565C0] hover:bg-[#0D47A1] text-white px-6 py-3 rounded-lg font-medium">Kirim Ulasan</button>
                    </div>
                </form>
            </div>

            {{-- Ulasan Saya --}}
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-lg font-semibold text-gray-900">Ulasan Saya</h2>
                </div>
                <div class="p-6 space-y-6">
                    @forelse($existingReviews as $review)
                        <div class="border-b pb-6 last:border-b-0">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h4 class="font-medium text-gray-900">{{ $review->application->service->nama }}</h4>
                                    <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($review->tanggal)->isoFormat('D MMM YYYY') }}</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <div class="flex">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="text-lg {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                                        @endfor
                                    </div>
                                    <span class="text-sm text-gray-600">
                                        ({{ $review->rating == 5 ? 'Sangat Puas' : ($review->rating == 4 ? 'Puas' : ($review->rating == 3 ? 'Cukup' : ($review->rating == 2 ? 'Tidak Puas' : 'Sangat Tidak Puas'))) }})
                                    </span>
                                </div>
                            </div>
                            @if($review->komentar)
                                <p class="text-gray-700 text-sm leading-relaxed">"{{ $review->komentar }}"</p>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500">
                            <div class="w-16 h-16 mx-auto mb-4 text-gray-300">
                                <span class="text-4xl">⭐</span>
                            </div>
                            <p class="text-lg font-medium text-gray-900 mb-2">Belum ada ulasan</p>
                            <p class="text-gray-600">Ulasan Anda akan muncul di sini setelah mengirimkan feedback</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Panduan --}}
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="font-medium text-blue-900 mb-2">Panduan Memberikan Ulasan:</h3>
            <ul class="text-sm text-blue-700 space-y-1">
                <li>• Berikan penilaian yang jujur berdasarkan pengalaman Anda</li>
                <li>• Ulasan membantu kami meningkatkan kualitas layanan</li>
                <li>• Setiap permohonan hanya bisa diulas satu kali</li>
                <li>• Gunakan bahasa yang sopan dan konstruktif</li>
            </ul>
        </div>
    </div>
</x-app-layout>
