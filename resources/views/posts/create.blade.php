<x-app-layout>
    <div class="min-h-screen bg-zinc-950 text-zinc-100 py-8">
        <div class="max-w-xl mx-auto px-4">

            <div class="mb-8">
                <a href="{{ route('posts.index') }}" class="text-zinc-400 hover:text-white text-sm">
                    ← Kembali ke feed
                </a>

                <h1 class="text-3xl font-bold mt-4">Tulis Cerita</h1>
                <p class="text-zinc-400 mt-2">Tulis pelan-pelan. Tidak semua hal harus dipendam sendiri.</p>
            </div>

            <form action="{{ route('posts.store') }}" method="POST"
                  class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm text-zinc-400 mb-2">Judul</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-100 focus:ring-2 focus:ring-zinc-600"
                           placeholder="contoh: Aku capek banget hari ini">
                    @error('title')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-zinc-400 mb-2">Isi Cerita</label>
                    <textarea name="content" rows="6"
                              class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-100 focus:ring-2 focus:ring-zinc-600"
                              placeholder="Tulis isi pikiranmu di sini...">{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-zinc-400 mb-2">Mood</label>
                    <select name="mood"
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-100 focus:ring-2 focus:ring-zinc-600">
                        <option value="">Pilih mood</option>
                        <option value="Burnout">Burnout</option>
                        <option value="Overthinking">Overthinking</option>
                        <option value="Anxiety">Anxiety</option>
                        <option value="Stress Akademik">Stress Akademik</option>
                        <option value="Lonely">Lonely</option>
                        <option value="Better Today">Better Today</option>
                    </select>
                    @error('mood')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-3 text-sm text-zinc-300">
                    <input type="checkbox" name="is_anonymous" checked
                           class="rounded bg-zinc-950 border-zinc-700 text-zinc-100">
                    Posting sebagai anonim
                </label>

                <button type="submit"
                        class="w-full bg-white text-zinc-950 py-3 rounded-full font-semibold hover:bg-zinc-200 transition">
                    Bagikan Cerita
                </button>
            </form>

        </div>
    </div>
</x-app-layout>