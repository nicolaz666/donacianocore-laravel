<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\NormalizesBooleanInput;
use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\BannerResource;
use App\Models\Banner;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BannerController extends Controller
{
    use PaginatesLikeDrf, NormalizesBooleanInput;

    public function __construct(protected CloudinaryService $cloudinary)
    {
    }

    public function index(Request $request)
    {
        return $this->paginated(Banner::with('imagenes')->orderByDesc('actualizado'), BannerResource::class, $request);
    }

    public function store(Request $request)
    {
        $this->normalizeBooleanInput($request, 'activo');

        $data = $request->validate([
            'tipo' => ['required', Rule::in(['video', 'imagenes'])],
            'video' => ['nullable', 'file'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $this->validateTipoVideo($data['tipo'], $request->hasFile('video'));

        $videoUrl = null;
        if ($request->hasFile('video')) {
            $videoUrl = $this->cloudinary->upload($request->file('video'), 'banner');
        }

        $banner = Banner::create([
            'tipo' => $data['tipo'],
            'video' => $videoUrl,
            'activo' => $data['activo'] ?? false,
        ]);

        return new BannerResource($banner->refresh()->load('imagenes'));
    }

    public function show(Banner $banner)
    {
        return new BannerResource($banner->refresh()->load('imagenes'));
    }

    public function update(Request $request, Banner $banner)
    {
        $this->normalizeBooleanInput($request, 'activo');

        $data = $request->validate([
            'tipo' => ['sometimes', 'required', Rule::in(['video', 'imagenes'])],
            'video' => ['nullable', 'file'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $tipo = $data['tipo'] ?? $banner->tipo;
        $this->validateTipoVideo($tipo, $request->hasFile('video') || (! empty($banner->video) && $tipo === 'video'));

        if ($request->hasFile('video')) {
            $data['video'] = $this->cloudinary->upload($request->file('video'), 'banner');
        }

        if (($data['tipo'] ?? null) === 'imagenes') {
            $data['video'] = null;
        }

        $banner->update($data);

        return new BannerResource($banner->refresh()->load('imagenes'));
    }

    public function activo()
    {
        $banner = Banner::with('imagenes')->where('activo', true)->first();

        if (! $banner) {
            return response()->json(null);
        }

        return new BannerResource($banner);
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();

        return response()->noContent();
    }

    protected function validateTipoVideo(string $tipo, bool $tieneVideo): void
    {
        if ($tipo === 'video' && ! $tieneVideo) {
            throw ValidationException::withMessages([
                'video' => 'Un banner de tipo video requiere un archivo de video.',
            ]);
        }

        if ($tipo === 'imagenes' && $tieneVideo) {
            throw ValidationException::withMessages([
                'video' => 'Un banner de tipo "imágenes" no debe tener video.',
            ]);
        }
    }
}
