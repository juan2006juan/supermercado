<?php

use App\Models\Classification;

it('renders the classifications page as HTML', function (): void {
    $classification = Classification::factory()->create(['name' => 'Hogar']);

    $this->get(route('classifications.index'))
        ->assertOk()
        ->assertSee('<!DOCTYPE html>', false)
        ->assertSee('Clasificaciones')
        ->assertSee($classification->name);
});

it('renders the new classification form without the edit form', function (): void {
    $this->get(route('classifications.create'))
        ->assertOk()
        ->assertSee('Nueva clasificación')
        ->assertSee(route('classifications.store'), false)
        ->assertDontSee('Editar clasificación');
});

it('renders the edit form for an existing classification', function (): void {
    $classification = Classification::factory()->create(['name' => 'Hogar']);

    $this->get(route('classifications.edit', $classification))
        ->assertOk()
        ->assertSee('Editar clasificación')
        ->assertSee(route('classifications.update', $classification), false);
});

it('creates a classification from the new classification form', function (): void {
    $this->post(route('classifications.store'), [
        'name' => 'Cocina',
        'description' => 'Artículos para cocina.',
        'color_badge' => '#123456',
        'is_active' => '1',
    ])
        ->assertRedirect(route('classifications.index'))
        ->assertSessionHas('success', 'Clasificación creada correctamente.');

    $this->assertDatabaseHas('classifications', [
        'name' => 'Cocina',
        'slug' => 'cocina',
        'description' => 'Artículos para cocina.',
        'color_badge' => '#123456',
        'is_active' => true,
    ]);
});

it('returns validation errors when a new classification is invalid', function (): void {
    $this->from(route('classifications.create'))
        ->post(route('classifications.store'), [
            'name' => '',
            'color_badge' => 'red',
        ])
        ->assertRedirect(route('classifications.create'))
        ->assertSessionHasErrors(['name', 'color_badge']);

    $this->assertDatabaseCount('classifications', 0);
});

it('downloads classifications as an Excel workbook', function (): void {
    Classification::factory()->create(['name' => 'Hogar']);

    $this->get(route('classifications.export'))
        ->assertDownload('clasificaciones.xlsx');
});
