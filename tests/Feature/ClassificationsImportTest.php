<?php

use App\Exports\ClassificationsExport;
use App\Models\Classification;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

it('imports classifications from a CSV with the expected headings', function (): void {
    $file = UploadedFile::fake()->createWithContent(
        'classifications.csv',
        implode("\n", [
            'name,description,color_badge,is_active',
            'Nueva,Descripción,#112233,1',
            'Otra,,#abcdef,0',
        ]),
    );

    $this->from(route('classifications.index'))
        ->post(route('classifications.import'), ['file' => $file])
        ->assertRedirect(route('classifications.index'))
        ->assertSessionHas('success', 'Importación completada.');

    $this->assertDatabaseHas('classifications', [
        'name' => 'Nueva',
        'slug' => 'nueva',
        'description' => 'Descripción',
        'color_badge' => '#112233',
        'is_active' => true,
    ]);

    $this->assertDatabaseHas('classifications', [
        'name' => 'Otra',
        'slug' => 'otra',
        'description' => null,
        'color_badge' => '#abcdef',
        'is_active' => false,
    ]);
});

it('rejects existing names without partially importing valid rows', function (): void {
    Classification::factory()->create(['name' => 'Existente']);

    $file = UploadedFile::fake()->createWithContent(
        'classifications.csv',
        implode("\n", [
            'name,description,color_badge,is_active',
            'Nueva,Descripción,#112233,1',
            'Existente,Descripción,#abcdef,0',
        ]),
    );

    $this->from(route('classifications.index'))
        ->post(route('classifications.import'), ['file' => $file])
        ->assertRedirect(route('classifications.index'))
        ->assertSessionHasErrors();

    $this->assertDatabaseMissing('classifications', ['name' => 'Nueva']);
    $this->assertDatabaseHas('classifications', ['name' => 'Existente']);
});

it('rejects invalid colors without importing any rows', function (): void {
    $file = UploadedFile::fake()->createWithContent(
        'classifications.csv',
        implode("\n", [
            'name,description,color_badge,is_active',
            'Nueva,Descripción,red,1',
        ]),
    );

    $this->from(route('classifications.index'))
        ->post(route('classifications.import'), ['file' => $file])
        ->assertRedirect(route('classifications.index'))
        ->assertSessionHasErrors();

    $this->assertDatabaseMissing('classifications', ['name' => 'Nueva']);
});

it('rejects duplicate names within the same CSV without partially importing rows', function (): void {
    $file = UploadedFile::fake()->createWithContent(
        'classifications.csv',
        implode("\n", [
            'name,description,color_badge,is_active',
            'Duplicada,Descripción,#112233,1',
            'Duplicada,Otra descripción,#abcdef,0',
        ]),
    );

    $this->from(route('classifications.index'))
        ->post(route('classifications.import'), ['file' => $file])
        ->assertRedirect(route('classifications.index'))
        ->assertSessionHasErrors();

    $this->assertDatabaseMissing('classifications', ['name' => 'Duplicada']);
});

it('rejects files that are missing required headings without a server error', function (): void {
    $file = UploadedFile::fake()->createWithContent(
        'classifications.csv',
        implode("\n", [
            'description,color_badge,is_active',
            'Descripción,#112233,1',
        ]),
    );

    $this->from(route('classifications.index'))
        ->post(route('classifications.import'), ['file' => $file])
        ->assertRedirect(route('classifications.index'))
        ->assertSessionHasErrors();
});

it('imports an XLSX workbook with the same format as the export', function (): void {
    $classification = Classification::factory()->create([
        'name' => 'Desde Excel',
        'description' => 'Prueba XLSX',
        'color_badge' => '#123456',
        'is_active' => false,
    ]);

    $content = Excel::raw(new ClassificationsExport, ExcelFormat::XLSX);
    $classification->delete();

    $file = UploadedFile::fake()->createWithContent('classifications.xlsx', $content);

    $this->from(route('classifications.index'))
        ->post(route('classifications.import'), ['file' => $file])
        ->assertRedirect(route('classifications.index'))
        ->assertSessionHas('success', 'Importación completada.');

    $this->assertDatabaseHas('classifications', [
        'name' => 'Desde Excel',
        'slug' => 'desde-excel',
        'description' => 'Prueba XLSX',
        'color_badge' => '#123456',
        'is_active' => false,
    ]);
});
