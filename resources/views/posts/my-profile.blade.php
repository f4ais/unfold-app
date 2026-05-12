<x-app-layout>
    <div class="min-h-screen bg-zinc-950 text-zinc-100 py-8">
        <div class="max-w-lg mx-auto px-4">

            <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6 shadow-lg shadow-black/20 mb-6">

                <div class="flex items-center gap-5">

                    <div class="w-20 h-20 min-w-[80px] rounded-full overflow-hidden border-4 border-zinc-800 shadow-lg shadow-black/30">

                        <img 
                            src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=18181b&color=ffffff&size=128"
                            alt="Profile"
                            class="w-full h-full object-cover"
                        >

                    </div>

                    <div>
                        <h1 class="text-2xl font-bold">
                            {{ $user->name }}
                        </h1>

                        <p class="text-zinc-500 text-sm">
                            {{ $user->email }}
                        </p>
                    </div>

                </div>

                <p class="text-zinc-400 mt-6 leading-relaxed italic">
                    “Some feelings are hard to say out loud, but they still deserve a place.”
                </p>

                <div class="grid grid-cols-2 gap-4 mt-6">

                    <div class="bg-zinc-950 border border-zinc-800 rounded-2xl p-5 text-center">
                        <p class="text-3xl font-bold">
                            {{ $totalPosts }}
                        </p>

                        <p class="text-zinc-500 text-sm mt-1">
                            Cerita
                        </p>
                    </div>

                    <div class="bg-zinc-950 border border-zinc-800 rounded-2xl p-5 text-center">
                        <p class="text-3xl font-bold">
                            {{ $totalSupport }}
                        </p>

                        <p class="text-zinc-500 text-sm mt-1">
                            Support
                        </p>
                    </div>

                </div>

                <div class="flex gap-3 mt-6">

                    <a href="{{ route('profile.edit') }}"
                       class="flex-1 text-center bg-zinc-800 hover:bg-zinc-700 text-zinc-200 py-3 rounded-full text-sm font-semibold transition">
                        Account Settings
                    </a>

                    <a href="{{ route('posts.create') }}"
                       class="flex-1 text-center bg-white hover:bg-zinc-200 text-zinc-950 py-3 rounded-full text-sm font-semibold transition">
                        Tulis Cerita
                    </a>

                </div>

            </div>

            <div class="mb-4">
                <h2 class="text-xl font-bold">
                    Cerita Kamu
                </h2>

                <p class="text-zinc-500 text-sm mt-1">
                    Semua cerita yang pernah kamu bagikan.
                </p>
            </div>

            @forelse($posts as $post)

                <div class="bg-zinc-900/80 border border-zinc-800 rounded-2xl p-5 mb-4 hover:border-zinc-700 hover:-translate-y-1 transition duration-300">

                    <div class="flex items-center justify-between mb-3">

                        <span class="text-xs px-3 py-1 rounded-full bg-zinc-800 text-zinc-300">
                            {{ $post->mood }}
                        </span>

                        <span class="text-xs text-zinc-500">
                            {{ $post->created_at->diffForHumans() }}
                        </span>

                    </div>

                    <h3 class="text-lg font-semibold">
                        {{ $post->title }}
                    </h3>

                    <p class="text-zinc-300 mt-3 leading-relaxed">
                        {{ $post->content }}
                    </p>

                    <div class="mt-5 flex items-center justify-between">

                        <span class="text-sm text-zinc-500">
                            🤍 {{ $post->support_count }} support
                        </span>

                        <div class="flex gap-3">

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

                        </div>

                    </div>

                </div>

            @empty

                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8 text-center">

                    <p class="text-zinc-300 text-lg">
                        Kamu belum menulis cerita.
                    </p>

                    <p class="text-zinc-500 text-sm mt-2">
                        “Kadang cerita pertama adalah yang paling sulit ditulis.”
                    </p>

                </div>

            @endforelse

        </div>
    </div>
</x-app-layout>