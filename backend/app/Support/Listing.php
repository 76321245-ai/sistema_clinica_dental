<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Listing
{
    /** Keep the existing array API for selectors; tables request bounded pages. */
    public static function respond(Builder $query, Request $request, array $fields, array $relations = [], array $extra = []): JsonResponse
    {
        $input = $request->validate([
            'q' => 'nullable|string|max:100',
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:50',
        ]);
        $term = trim($input['q'] ?? '');
        if ($term !== '') {
            $query->where(function (Builder $search) use ($fields, $relations, $term) {
                foreach ($fields as $field) {
                    $search->orWhere($field, 'like', '%'.$term.'%');
                }
                foreach ($relations as $relation => $column) {
                    $search->orWhereHas($relation, fn ($related) => $related->where($column, 'like', '%'.$term.'%'));
                }
            });
        }
        if ($request->has('page')) {
            $page = $query->paginate($input['per_page'] ?? 12);
            return response()->json(array_merge($page->toArray(), $extra));
        }
        return response()->json($query->get());
    }
}
