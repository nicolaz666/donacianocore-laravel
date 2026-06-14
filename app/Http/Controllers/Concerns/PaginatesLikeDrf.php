<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Replica el formato de paginación por defecto de Django REST Framework
 * (PageNumberPagination, PAGE_SIZE=20): {count, next, previous, results}.
 * El frontend (donareact) consume listados en este formato.
 */
trait PaginatesLikeDrf
{
    protected function paginated(Builder $query, string $resourceClass, Request $request, int $pageSize = 20)
    {
        $page = max(1, $request->integer('page', 1));

        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        return response()->json([
            'count' => $paginator->total(),
            'next' => $paginator->hasMorePages() ? $this->drfPageUrl($request, $page + 1) : null,
            'previous' => $page > 1 ? $this->drfPageUrl($request, $page - 1) : null,
            'results' => $resourceClass::collection($paginator->getCollection())->resolve($request),
        ]);
    }

    protected function paginatedCollection(Collection $items, string $resourceClass, Request $request, int $pageSize = 20)
    {
        $page = max(1, $request->integer('page', 1));
        $total = $items->count();
        $slice = $items->slice(($page - 1) * $pageSize, $pageSize)->values();
        $hasMore = $page * $pageSize < $total;

        return response()->json([
            'count' => $total,
            'next' => $hasMore ? $this->drfPageUrl($request, $page + 1) : null,
            'previous' => $page > 1 ? $this->drfPageUrl($request, $page - 1) : null,
            'results' => $resourceClass::collection($slice)->resolve($request),
        ]);
    }

    protected function drfPageUrl(Request $request, int $page): string
    {
        return $request->fullUrlWithQuery(['page' => $page]);
    }
}
