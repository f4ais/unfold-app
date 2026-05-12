<x-app-layout>
    <div class="min-h-screen bg-zinc-950 text-zinc-100 py-8">
        <div class="max-w-lg mx-auto px-4">

            <div class="mb-8">
                <h1 class="text-4xl font-bold tracking-tight">
                    UNFOLD
                </h1>

                <p class="text-zinc-400 mt-2">
                    Ruang aman untuk cerita yang sulit diucapkan.
                </p>

                <p class="text-zinc-500 italic mt-3">
                    “not everyone is okay today.”
                </p>

                <a href="{{ route('posts.create') }}"
                   class="inline-block mt-6 bg-white text-zinc-950 px-5 py-3 rounded-full font-semibold hover:bg-zinc-200 transition">
                    + Tulis Cerita
                </a>
            </div>

            @if($posts->count() > 0)

                <div class="space-y-4">

                    @foreach($posts as $post)

                        <div class="bg-zinc-900/80 border border-zinc-800 rounded-2xl p-5 shadow-lg shadow-black/20 hover:border-zinc-700 hover:-translate-y-1 transition duration-300">

                            <div class="flex items-center justify-between mb-3">

                                <span class="text-xs px-3 py-1 rounded-full bg-zinc-800 text-zinc-300">
                                    {{ $post->mood }}
                                </span>

                                <span class="text-xs text-zinc-500">
                                    {{ $post->created_at->diffForHumans() }}
                                </span>

                            </div>

                            <h2 class="text-lg font-semibold text-zinc-100">
                                {{ $post->title }}
                            </h2>

                            <p class="text-zinc-300 mt-3 leading-relaxed">
                                {{ $post->content }}
                            </p>

                            <div class="mt-5 flex items-center justify-between">

                                <div class="text-sm text-zinc-500">
                                    @if($post->is_anonymous)
                                        Anon#{{ $post->user_id }}
                                    @else
                                        {{ '@'.$post->user->name }}
                                    @endif
                                </div>

                                <div class="flex items-center gap-3">

                                    <form action="{{ route('posts.support', $post->id) }}" method="POST">
                                        @csrf

                                        <button type="submit"
                                            class="text-sm text-zinc-300 bg-zinc-800 hover:bg-zinc-700 px-3 py-1.5 rounded-full transition">
                                            You're not alone 🤍 {{ $post->support_count ?? 0 }}
                                        </button>
                                    </form>

                                    @if(auth()->id() === $post->user_id)

                                        <a href="{{ route('posts.edit', $post->id) }}"
                                           class="text-sm text-blue-400 hover:text-blue-300">
                                            Edit
                                        </a>

                                        <form action="{{ route('posts.destroy', $post->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin mau hapus cerita ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="text-sm text-red-400 hover:text-red-300">
                                                Hapus
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8 text-center">

                    <p class="text-zinc-300 text-lg">
                        Belum ada cerita.
                    </p>

                    <p class="text-zinc-500 text-sm mt-2">
                        “Kadang hal yang paling berat adalah memulai cerita pertama.”
                    </p>

                </div>

            @endif

        </div>
    </div>
</x-app-layout>