@extends('layout.app')

@section('title', 'Создание товара')

@section('content')
    <h1 class="font-bold text-xl">Создание товара</h1>
    <form class="glass rounded-2xl p-6 border border-white/10 space-y-5 flex flex-col gap-3"
        action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="flex flex-col">
            <label class="label">Изображение</label>
            <input type="file" name="image" accept="image/*"
                class="mt-1 block w-full border rounded border-white/10 bg-gray-900/40 p-2 cursor-pointer">
            @error('image')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>


        <div class="flex flex-col">
            <label class="label">Название</label>
            <input class="input border px-3 py-1 rounded-xl" placeholder="Название товара" name="title">
            @error('title')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col">
            <label class="label">Текст</label>
            <textarea class="input border px-3 py-1 rounded-xl" rows="10" placeholder="Основной контент..."
                name="description"></textarea>
            @error('description')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col">
            <label class="label">Цена</label>
            <input type="number" class="input border px-3 py-1 rounded-xl" placeholder="Введите цену..."
                name="price"></input>
            @error('price')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col">
            <label class="label">Количество</label>
            <input type="number" class="input border px-3 py-1 rounded-xl" placeholder="Введите количество..."
                name="stock"></input>
            @error('stock')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col">
            <label class="label">Артист</label>
            <input type="number" class="input border px-3 py-1 rounded-xl" placeholder="Введите id артиста"
                name="artist_id"></input>
            @error('artist_id')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col">
            <label class="label">Категория</label>
            <input type="number" class="input border px-3 py-1 rounded-xl" placeholder="Введите id артиста"
                name="category_id"></input>
            @error('category_id')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                    Товар активен
                </label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-outline cursor-pointer">Отмена</a>
            <button class="btn btn-primary px-2 py-1 cursor-pointer rounded-xl" type="submit">Создать</button>
        </div>
    </form>
@endsection