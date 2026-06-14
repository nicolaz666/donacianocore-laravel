<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\ColorResource;
use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(Color::query()->orderBy('nombre'), ColorResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:colores,nombre'],
        ]);

        $color = Color::create($data);

        return new ColorResource($color);
    }

    public function show(Color $color)
    {
        return new ColorResource($color);
    }
}
