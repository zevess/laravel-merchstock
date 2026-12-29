@extends('layout.app')

@section('title', 'Создание категории')

@section('content')
    <h1 class="font-bold text-xl">Создание категории</h1>
    <form class="glass rounded-2xl p-6 border border-white/10 space-y-5 flex flex-col gap-3" action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="flex flex-col">
            <label class="label">Название</label>
            <input class="input border px-3 py-1 rounded-xl" placeholder="Название категории" name="name">
            @error('name') <p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('categories.index') }}" class="btn btn-outline cursor-pointer">Отмена</a>
            <button class="btn btn-primary px-2 py-1 cursor-pointer rounded-xl" type="submit">Создать</button>
        </div>
    </form>
@endsection