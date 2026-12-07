<?php

use App\Models\Classification;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;

describe('index', function () {
    it('lists the existing classifications', function () {
        Classification::factory()->create(['name' => 'Electrónica']);

        $this->get(route('classifications.index'))
            ->assertOk()
            ->assertSee('Electrónica');
    });
});

describe('store', function () {
    it('creates a classification and generates its slug', function () {
        $this->post(route('classifications.store'), Classification::factory()->raw(['name' => 'Ropa y calzado']))
            ->assertRedirect(route('classifications.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('classifications', ['name' => 'Ropa y calzado', 'slug' => 'ropa-y-calzado']);
    });

    it('stores is_active as false when the hidden input sends 0', function () {
        $this->post(route('classifications.store'), Classification::factory()->raw(['is_active' => '0']));

        expect(Classification::first()->is_active)->toBeFalse();
    });

    it('rejects a duplicated name', function () {
        Classification::factory()->create(['name' => 'Hogar']);

        $this->post(route('classifications.store'), Classification::factory()->raw(['name' => 'Hogar']))
            ->assertSessionHasErrors('name');

        expect(Classification::count())->toBe(1);
    });

    it('rejects a missing name and an invalid color', function () {
        $this->post(route('classifications.store'), ['color_badge' => 'rojo'])
            ->assertSessionHasErrors(['name', 'color_badge']);

        expect(Classification::count())->toBe(0);
    });
});

describe('update', function () {
    it('updates the data and regenerates the slug', function () {
        $classification = Classification::factory()->create(['name' => 'Hogar']);

        $this->put(route('classifications.update', $classification), Classification::factory()->raw(['name' => 'Jardín y hogar']))
            ->assertRedirect(route('classifications.index'));

        expect($classification->fresh())
            ->name->toBe('Jardín y hogar')
            ->slug->toBe('jardin-y-hogar');
    });

    it('allows saving the classification with its own name', function () {
        $classification = Classification::factory()->create(['name' => 'Hogar']);

        $this->put(route('classifications.update', $classification), Classification::factory()->raw(['name' => 'Hogar']))
            ->assertSessionHasNoErrors();
    });

    it('rejects the name of another classification', function () {
        Classification::factory()->create(['name' => 'Hogar']);
        $other = Classification::factory()->create(['name' => 'Deportes']);

        $this->put(route('classifications.update', $other), Classification::factory()->raw(['name' => 'Hogar']))
            ->assertSessionHasErrors('name');
    });
});

describe('destroy', function () {
    it('deletes the classification', function () {
        $classification = Classification::factory()->create();

        $this->delete(route('classifications.destroy', $classification))
            ->assertRedirect(route('classifications.index'));

        $this->assertModelMissing($classification);
    });
});

describe('export', function () {
    it('downloads the Excel file', function () {
        Excel::fake();
        Classification::factory()->count(2)->create();

        $this->get(route('classifications.export'))->assertOk();

        Excel::assertDownloaded('clasificaciones.xlsx');
    });
});

describe('import', function () {
    $csv = fn (string $rows): UploadedFile => UploadedFile::fake()->createWithContent(
        'clasificaciones.csv',
        "name,description,color_badge,is_active\n".$rows
    );

    it('creates the classifications from the file and treats an empty is_active as active', function () use ($csv) {
        $this->post(route('classifications.import'), [
            'file' => $csv("Libros,Libros y revistas,#6f42c1,0\nJuguetes,,#fd7e14,\n"),
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('classifications', ['name' => 'Libros', 'slug' => 'libros', 'is_active' => false]);
        $this->assertDatabaseHas('classifications', ['name' => 'Juguetes', 'is_active' => true]);
    });

    it('reports the row number of an invalid row', function () use ($csv) {
        $this->post(route('classifications.import'), [
            'file' => $csv("Libros,,rojo,1\n"),
        ])->assertSessionHasErrors();

        expect(session('errors')->first())->toContain('Fila 2');
        expect(Classification::count())->toBe(0);
    });

    it('rejects a name that already exists', function () use ($csv) {
        Classification::factory()->create(['name' => 'Libros']);

        $this->post(route('classifications.import'), [
            'file' => $csv("Libros,,#6f42c1,1\n"),
        ])->assertSessionHasErrors();

        expect(Classification::count())->toBe(1);
    });

    it('rejects a repeated name inside the same file', function () use ($csv) {
        $this->post(route('classifications.import'), [
            'file' => $csv("Libros,,#6f42c1,1\nLibros,,#fd7e14,1\n"),
        ])->assertSessionHasErrors();
    });

    it('rejects a file with a wrong extension', function () {
        $this->post(route('classifications.import'), [
            'file' => UploadedFile::fake()->create('datos.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('file');
    });
});
