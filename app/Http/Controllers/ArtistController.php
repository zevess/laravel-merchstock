<?php

namespace App\Http\Controllers;

use App\Http\Requests\Artist\StoreArtistRequest;
use App\Services\Interfaces\ArtistServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtistController extends Controller
{
    public function __construct(
        private ArtistServiceInterface $artistService
    ) {}

    public function index(Request $request): View
    {
        $artists = $this->artistService->getPaginated(
            $request->only(['q', 'id', 'sort', 'order']),
            4,
        );
        return view('artists.index', compact('artists'));
    }

    public function show(string $slug, int $id): View
    {
        $artist = $this->artistService->getBySlugAndId($slug, $id);
        return view('artists.show', compact('artist'));
    }

    public function create(): View
    {
        return view('artists.create');
    }

    public function store(StoreArtistRequest $request): RedirectResponse
    {
        $this->artistService->create($request->validated());
        return redirect()->route('artists.index')->with('success', 'Артист успешно создан');
    }
}
