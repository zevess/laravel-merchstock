@extends('layout.app')

@section('title', 'Магазин мерча MERCHSTOCK')

@section('content')
    <main class="mx-auto max-w-6xl px-4 py-10">
        <div class="flex flex-col gap-4 bg-gray-900/40 p-6 rounded-2xl">
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 rounded-xl w-fit border border-white/10 px-3 py-2 text-sm text-gray-300 hover:text-white ">
                ← Ко всем товарам
            </a>

            <article class="prose prose-invert max-w-none">
                @if ($product->image)
                    <div class="w-full">
                        <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="w-full rounded">
                    </div>
                @endif
                <h1 class="mb-4 text-3xl font-bold">{{ $product->title }}</h1>

                <div class="mt-6">
                    {!! $product->description !!}
                </div>
            </article>
        </div>
    </main>
@endsection