@extends('layout.app')

@section('title', 'Магазин мерча MERCHSTOCK')

@section('content')

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold">Товары</h1>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary cursor-pointer p-1 rounded-xl">Новый товар</a>
    </div>

    <form action="{{ route('products.index') }}" method="GET" class="my-4 flex max-w-md items-center gap-2 ">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Поиск"
            class="flex-1 rounded-lg border border-white/10 bg-gray-900/40 px-3 py-2 text-sm text-gray-200 placeholder-gray-500 focus:border-fuchsia-500/50 focus:outline-none">
        <button
            class="rounded border border-white/10 bg-gray-900/40 px-3 py-2 text-sm text-gray-200 placeholder-gray-500 focus:border-fuchsia-500/50 hover:text-white">Найти</button>
    </form>
    <div class="grid grid-cols-2 gap-4">

        @foreach ($products as $product)
            <article
                class="group overflow-hidden rounded-2xl border border-white/10 bg-gray-900/40 p-5 shadow transition hover:-translate-y-1 hover:shadow-lg hover:shadow-fuchsia-500/10">
                <a aria-label="Открыть" href="{{ route('products.show', ['slug' => $product->slug, 'id' => $product->id]) }}">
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
                            {{ number_format((float) $product->price, 2, ',', ' ') }} ₽
                        </p>
                    </div>
                </a>
            </article>
        @endforeach
    </div>


    @if ($products->hasPages())
        {{ $products->onEachSide(1)->links('components.pagination') }}
    @endif

@endsection