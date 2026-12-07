<?php

use App\Models\Classification;

it('returns paginated classifications as JSON', function (): void {
    Classification::factory()->create([
        'name' => 'Accesorios',
        'slug' => 'accesorios',
        'description' => 'Accesorios para el hogar.',
        'color_badge' => '#123456',
        'is_active' => true,
    ]);

    $this->getJson(route('api.classifications.index'))
        ->assertOk()
        ->assertJsonPath('data.0.name', 'Accesorios')
        ->assertJsonPath('data.0.slug', 'accesorios')
        ->assertJsonPath('data.0.description', 'Accesorios para el hogar.')
        ->assertJsonPath('data.0.color_badge', '#123456')
        ->assertJsonPath('data.0.is_active', true)
        ->assertJsonPath('meta.per_page', 5);
});
