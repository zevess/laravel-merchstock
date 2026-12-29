@extends('layout.app')

@section('title', 'Артисты')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold">Товары</h1>
        </div>
        <a href="{{ route('artists.store') }}" class="btn btn-primary cursor-pointer p-1 rounded-xl">Новый пост</a>
    </div>
    <form action="{{ route('artists.index') }}" method="GET" class="my-4 flex max-w-md items-center gap-2 ">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Поиск"
            class="flex-1 rounded-lg border border-white/10 bg-gray-900/40 px-3 py-2 text-sm text-gray-200 placeholder-gray-500 focus:border-fuchsia-500/50 focus:outline-none">
        <button
            class="rounded border border-white/10 bg-gray-900/40 px-3 py-2 text-sm text-gray-200 placeholder-gray-500 focus:border-fuchsia-500/50 hover:text-white">Найти</button>
    </form>
    <div class="grid grid-cols-2 gap-4">

        @foreach ($artists as $artist)
            <article
                class="group overflow-hidden rounded-2xl border border-white/10 bg-gray-900/40 p-5 shadow transition hover:-translate-y-1 hover:shadow-lg hover:shadow-fuchsia-500/10">
                <a aria-label="Открыть" href="{{ route('artists.show', ['slug' => $artist->slug, 'id' => $artist->id]) }}"
                    class="absolute inset-0 z-10"></a>

                <div class="flex flex-col gap-3">
                    <div class="text-xs uppercase tracking-wide text-gray-400">
                        {{ $artist->published_at?->format('d.m.Y')}}
                    </div>

                    @if ($artist->image)
                        <div class="w-full">
                            <img src="{{ $artist->image_url }}" alt="{{ $artist->title }}" class="w-full rounded">
                        </div>
                    @endif

                    <h3 class="text-xl font-semibold leading-tight text-white">
                        {{ $artist->title }}
                    </h3>

                    <p class="text-gray-300">
                        {{ $artist->excerpt }}
                    </p>

                    <div class="pt-2">
                        
                    </div>
                </div>
            </article>
        @endforeach
    </div>


    @if ($artists->hasPages())
        {{ $artists->onEachSide(1)->links('components.pagination') }}
    @endif

@endsection