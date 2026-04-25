@props(['chirp'])

<div class="card bg-base-100 shadow mb-4">
    <div class="card-body">
        <div class="flex gap-4 items-start">

            {{-- Bagian Avatar --}}
            <div class="avatar">
                <div class="size-10 rounded-full">
                    @if($chirp->user)
                        <img 
                            src="https://avatars.laravel.cloud/{{ urlencode($chirp->user->email) }}" 
                            alt="{{ $chirp->user->name }}'s avatar" 
                        />
                    @else
                        {{-- Avatar default jika user tidak ditemukan --}}
                        <img 
                            src="https://avatars.laravel.cloud/f61123d5-0b27-434c-a4ae-c653c7fc9ed6?vibe=stealth" 
                            alt="Anonymous User" 
                        />
                    @endif
                </div>
            </div>

            <div class="min-w-0 flex-1">
                {{-- Header: Nama, Waktu, dan Tombol Aksi --}}
                <div class="flex justify-between items-start flex-wrap gap-2">
                    <div class="flex items-center gap-1 flex-wrap">
                        <span class="text-sm font-semibold">
                            {{ $chirp->user?->name ?? 'Anonymous' }}
                        </span>

                        <span class="text-base-content/60">·</span>

                        <span class="text-sm text-base-content/60">
                            {{ $chirp->created_at->diffForHumans() }}
                        </span>

                        {{-- Label "edited" jika chirp pernah diperbarui --}}
                        @if ($chirp->updated_at->gt($chirp->created_at->addSeconds(5)))
                            <span class="text-base-content/60">·</span>
                            <span class="text-sm text-base-content/60 italic">edited</span>
                        @endif
                    </div>

                    {{-- Tombol Edit & Delete (Hanya muncul jika user adalah pemilik) --}}
                    @can('update', $chirp)
                        <div class="flex gap-1">
                            <a href="/chirps/{{ $chirp->id }}/edit" class="btn btn-ghost btn-xs">
                                Edit
                            </a>

                            <form method="POST" action="/chirps/{{ $chirp->id }}">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    onclick="return confirm('Are you sure you want to delete this chirp?')"
                                    class="btn btn-ghost btn-xs text-error"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endcan
                </div>

                {{-- Isi Pesan Chirp --}}
                <p class="mt-2 break-words text-base-content leading-relaxed">
                    {{ $chirp->message }}
                </p>
            </div>

        </div>
    </div>
</div>