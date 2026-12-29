@extends('admin.layout.app')

@section('title', 'Создание артиста')

@section('content')
    <h1 class="font-bold text-xl">Создание артиста</h1>
    <form class="glass rounded-2xl p-6 border border-white/10 space-y-5 flex flex-col gap-3" action="{{ route('artists.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="flex flex-col">
            <label class="label">Изображение</label>
            <input type="file" name="image" accept="image/*" class="mt-1 block w-full border rounded border-white/10 bg-gray-900/40 p-2 cursor-pointer">
            @error('image') <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>


        <div class="flex flex-col">
            <label class="label">Заголовок</label>
            <input class="input border px-3 py-1 rounded-xl" placeholder="Название артиста" name="name">
            @error('name') <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col">
            <label class="label">Описание</label>
            <textarea class="input border px-3 py-1 rounded-xl" rows="10" placeholder="Основной контент..."
                name="description"></textarea>
            @error('description') <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('artists.index') }}" class="btn btn-outline cursor-pointer">Отмена</a>
            <button class="btn btn-primary px-2 py-1 cursor-pointer rounded-xl" type="submit">Создать</button>
        </div>
    </form>
@endsection