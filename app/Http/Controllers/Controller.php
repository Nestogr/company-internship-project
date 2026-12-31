<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;

abstract class Controller
{
    /**
     * The given projects, with the details of the sub-services each involved.
     *
     * @param  array<array-key, mixed>  $projects
     * @return Collection<int, non-empty-array<array-key, mixed>>
     */
    protected function withServiceDetails(array $projects): Collection
    {
        $items = collect(config()->array('catalog.services'))
            ->flatMap(fn (array $service): array => array_map(
                fn (array $item): array => ['key' => $item['key'], 'name' => $item['name'], 'service' => $service['slug']],
                $service['items'],
            ))
            ->keyBy('key');

        return collect(array_values($projects))
            ->map(fn (array $project): array => [...$project, 'services' => $items->only($project['services'])->values()->all()]);
    }
}
