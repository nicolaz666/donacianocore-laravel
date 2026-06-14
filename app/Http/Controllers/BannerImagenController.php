<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\BannerImagenResource;
use App\Models\Banner;
use App\Models\BannerImagen;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BannerImagenController extends Controller
{
    use PaginatesLikeDrf;

    public function __construct(protected CloudinaryService $cloudinary)
    {
    }

    public function index(Request $request)
    {
        $query = BannerImagen::query();

        if ($bannerId = $request->query('banner_id')) {
            $query->where('banner_id', $bannerId);
        }

        return $this->paginated($query, BannerImagenResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'banner' => ['required', 'integer', 'exists:banners,id'],
            'imagen' => ['required', 'file', 'image'],
            'orden' => ['sometimes', 'integer', 'min:0'],
        ]);

        $banner = Banner::findOrFail($data['banner']);

        if ($banner->tipo !== 'imagenes') {
            throw ValidationException::withMessages([
                'banner' => 'Solo los banners de tipo "imágenes" admiten imágenes.',
            ]);
        }

        if ($banner->imagenes()->count() >= 3) {
            throw ValidationException::withMessages([
                'banner' => 'Un banner admite máximo 3 imágenes.',
            ]);
        }

        $imagenUrl = $this->cloudinary->upload($request->file('imagen'), 'banner');

        $bannerImagen = BannerImagen::create([
            'banner_id' => $banner->id,
            'imagen' => $imagenUrl,
            'orden' => $data['orden'] ?? 0,
        ]);

        return new BannerImagenResource($bannerImagen);
    }

    public function show(BannerImagen $bannerImagen)
    {
        return new BannerImagenResource($bannerImagen);
    }

    public function update(Request $request, BannerImagen $bannerImagen)
    {
        $data = $request->validate([
            'banner' => ['sometimes', 'required', 'integer', 'exists:banners,id'],
            'imagen' => ['sometimes', 'file', 'image'],
            'orden' => ['sometimes', 'integer', 'min:0'],
        ]);

        $banner = array_key_exists('banner', $data)
            ? Banner::findOrFail($data['banner'])
            : $bannerImagen->banner;

        if ($banner->tipo !== 'imagenes') {
            throw ValidationException::withMessages([
                'banner' => 'Solo los banners de tipo "imágenes" admiten imágenes.',
            ]);
        }

        if (array_key_exists('banner', $data)) {
            $bannerImagen->banner_id = $data['banner'];
            unset($data['banner']);
        }

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $this->cloudinary->upload($request->file('imagen'), 'banner');
        }

        $bannerImagen->fill($data);
        $bannerImagen->save();

        return new BannerImagenResource($bannerImagen);
    }

    public function destroy(BannerImagen $bannerImagen)
    {
        $bannerImagen->delete();

        return response()->noContent();
    }
}
