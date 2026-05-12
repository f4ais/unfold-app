<x-app-layout>
    <div class="min-h-screen bg-zinc-950 text-zinc-100 py-8">
        <div class="max-w-xl mx-auto px-4">

            <div class="mb-8">
                <a href="{{ route('posts.index') }}" class="text-zinc-400 hover:text-white text-sm">
                    ← Kembali ke feed
                </a>

                <h1 class="text-3xl font-bold mt-4">Edit Cerita</h1>
                <p class="text-zinc-400 mt-2">Kamu bisa mengubah cerita yang sudah kamu tulis.</p>
            </div>

            <form action="{{ route('posts.update', $post->id) }}" method="POST"
                  class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm text-zinc-400 mb-2">Judul</label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}"
                           class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-100 focus:ring-2 focus:ring-zinc-600">
                    @error('title')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-zinc-400 mb-2">Isi Cerita</label>
                    <textarea name="content" rows="6"
                              class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-100 focus:ring-2 focus:ring-zinc-600">{{ old('content', $post->content) }}</textarea>
                    @error('content')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-zinc-400 mb-2">Mood</label>
                    <select name="mood"
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-zinc-100 focus:ring-2 focus:ring-zinc-600">
                        @foreach(['Burnout', 'Overthinking', 'Anxiety', 'Stress Akademik', 'Lonely', 'Better Today'] as $mood)
                            <option value="{{ $mood }}" {{ old('mood', $post->mood) == $mood ? 'selected' : '' }}>
                                {{ $mood }}
                            </option>
                        @endforeach
                    </select>
                    @error('mood')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-3 text-sm text-zinc-300">
                    <input type="checkbox" name="is_anonymous"
                           {{ $post->is_anonymous ? 'checked' : '' }}
                           class="rounded bg-zinc-950 border-zinc-700 text-zinc-100">
                    Posting sebagai anonim
                </label>

                <button type="submit"
                        class="w-full bg-white text-zinc-950 py-3 rounded-full font-semibold hover:bg-zinc-200 transition">
                    Simpan Perubahan
                </button>
            </form>

        </div>
    </div>
</x-app-layout>