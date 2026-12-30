@extends('layout.app')

@section('title', 'Категории')

@section('content')

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold">Категории</h1>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary cursor-pointer p-1 rounded-xl">Новая категория</a>
    </div>

    <div class="grid grid-cols-2 gap-4">

        @foreach ($categories as $category)
            <article
                class="group overflow-hidden rounded-2xl border border-white/10 bg-gray-900/40 p-5 shadow transition hover:-translate-y-1 hover:shadow-lg hover:shadow-fuchsia-500/10">

                <div class="flex flex-col gap-3">

                    <h3 class="text-xl font-semibold leading-tight text-white">
                        {{ $category->name }}
                    </h3>
                    <h4 class="text-xl font-semibold leading-tight text-white">
                        id: {{ $category->id }}
                    </h4>
                </div>
            </article>
        @endforeach
    </div>

@endsection