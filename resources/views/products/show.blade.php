@extends('layout.app')

@section('title', $product->title . ' — MERCHSTOCK')

@section('content')
    <main class="mx-auto max-w-6xl px-4 py-10">
        <a href="{{ route('products.index') }}"
            class="inline-flex w-fit items-center gap-2 rounded-xl border border-white/10 px-3 py-2 text-sm text-gray-300 hover:text-white">
            ← Ко всем товарам
        </a>

        <div class="mt-4 grid gap-8 lg:grid-cols-2">
            {{-- Изображение --}}
            <div class="rounded-2xl border border-white/10 bg-gray-900/40 p-4">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}"
                        class="aspect-square w-full rounded-xl object-cover">
                @else
                    <div class="flex aspect-square w-full items-center justify-center rounded-xl bg-gray-800/60 text-gray-500">
                        Нет изображения
                    </div>
                @endif
            </div>

            {{-- Инфо --}}
            <div class="flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <span class="rounded-full border border-white/10 bg-gray-900/60 px-3 py-1 text-gray-300">
                        @if ($product->category?->parent)
                            {{ $product->category->parent->name }} /
                        @endif
                        {{ $product->category?->name ?? 'Без категории' }}
                    </span>

                    <a href="{{ route('artists.show', ['slug' => $product->artist->slug, 'id' => $product->artist->id]) }}" class="rounded-full border border-fuchsia-500/30 bg-fuchsia-500/10 px-3 py-1 text-fuchsia-300">
                        {{ $product->artist?->name ?? 'Без артиста' }}
                    </a>

                    @unless ($product->is_active)
                        <span class="rounded-full border border-red-500/30 bg-red-500/10 px-3 py-1 text-red-300">
                            Скрыт из каталога
                        </span>
                    @endunless
                </div>

                <h1 class="text-3xl font-bold">{{ $product->title }}</h1>

                <div class="flex items-end gap-4">
                    <p class="text-3xl font-semibold text-fuchsia-400">
                        {{ number_format((float) $product->price, 2, ',', ' ') }} ₽
                    </p>
                    @if ($product->stock > 0)
                        <span class="text-sm text-emerald-400">В наличии: {{ $product->stock }} шт.</span>
                    @else
                        <span class="text-sm text-red-400">Нет в наличии</span>
                    @endif
                </div>
                <button type="button" @disabled($product->stock < 1)
                    class="btn btn-primary w-fit cursor-pointer rounded-xl px-5 py-2 disabled:cursor-not-allowed disabled:opacity-50">
                    В корзину
                </button>
            </div>
        </div>
        @if ($product->description)
            <section class="mt-8 rounded-2xl border border-white/10 bg-gray-900/40 p-6">
                <h2 class="mb-3 text-lg font-semibold">Описание</h2>
                <div class="leading-relaxed text-gray-300">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </section>
        @endif
    </main>
@endsection