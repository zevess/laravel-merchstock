@extends('layout.app')

@section('title', 'Артист')

@section('content')
    <main class="mx-auto max-w-6xl px-4 py-10 flex flex-col gap-12">
        <div class="flex flex-col gap-4 bg-gray-900/40 p-6 rounded-2xl">
            <a href="{{ route('artists.index') }}"
                class="inline-flex items-center gap-2 rounded-xl w-fit border border-white/10 px-3 py-2 text-sm text-gray-300 hover:text-white ">
                ← Ко всем артистам
            </a>

            <article class="prose prose-invert max-w-none">
                @if ($artist->image)
                    <div class="w-full">
                        <img src="{{ asset('storage/' . $artist->image) }}" alt="{{ $artist->name }}" class="w-full rounded">
                    </div>
                @endif
                <h1 class="mb-4 text-3xl font-bold">{{ $artist->name }}</h1>

                <div class="mt-6">
                    {!! $artist->description !!}
                </div>
            </article>
        </div>
        <div>
            <h1 class="mb-4 text-3xl font-bold">Товары</h1>
            <div class="grid grid-cols-2 gap-4">
                @foreach ($artist->products as $product)
                    <article
                        class="group overflow-hidden rounded-2xl border border-white/10 bg-gray-900/40 p-5 shadow transition hover:-translate-y-1 hover:shadow-lg hover:shadow-fuchsia-500/10">
                        <a aria-label="Открыть"
                            href="{{ route('products.show', ['slug' => $product->slug, 'id' => $product->id]) }}">
                            <div class="flex flex-col gap-3">

                                @if ($product->image)
                                    <div class="w-full">
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}">
                                    </div>
                                @endif

                                <h3 class="text-2xl font-semibold leading-tight text-white">
                                    {{ $product->title }}
                                </h3>

                                <p class="text-xl font-semibold text-fuchsia-400">
                                    {{ $product->price }}
                                </p>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>

    </main>


@endsection