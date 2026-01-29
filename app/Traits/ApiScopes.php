<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait ApiScopes
{
    // 🔹 Incluir relaciones dinámicamente (por ejemplo ?included=services,plan)
    public function scopeIncluded(Builder $query)
{
    if (empty($this->allowIncluded) || empty(request('included'))) return;

    $relations = explode(',', request('included'));
    $allowed = collect($this->allowIncluded);
    $with = [];

    foreach ($relations as $relation) {

        // appointments.doctor
        if (str_contains($relation, '.')) {
            $base = explode('.', $relation)[0];

            if ($allowed->contains($base)) {
                $with[] = $relation;
            }
        }
        // appointments
        else {
            if ($allowed->contains($relation)) {
                $with[] = $relation;
            }
        }
    }

    $query->with($with);
}


    // 🔹 Filtros dinámicos (por ejemplo ?filter[name]=Juan)
    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(request('filter'))) return;

        $filters = request('filter');
        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {
            if ($allowFilter->contains($filter)) {
                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }
    }

    // 🔹 Ordenar resultados (?sort=name o ?sort=-id)
    public function scopeSort(Builder $query)
    {
        if (empty($this->allowSort) || empty(request('sort'))) return;

        $sortFields = explode(',', request('sort'));
        $allowSort = collect($this->allowSort);

        foreach ($sortFields as $sortField) {
            $direction = 'asc';
            if (substr($sortField, 0, 1) == '-') {
                $direction = 'desc';
                $sortField = substr($sortField, 1);
            }

            if ($allowSort->contains($sortField)) {
                $query->orderBy($sortField, $direction);
            }
        }
    }

    // 🔹 Obtener todo o paginar (?perPage=5)
    public function scopeGetOrPaginate(Builder $query)
    {
        if (request('perPage')) {
            $perPage = intval(request('perPage'));
            if ($perPage) return $query->paginate($perPage);
        }

        return $query->get();
    }
}
