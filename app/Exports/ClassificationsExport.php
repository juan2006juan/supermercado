<?php

namespace App\Exports;

use App\Models\Classification;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class ClassificationsExport implements FromCollection, WithHeadings, WithStrictNullComparison
{
    public function collection(): Collection
    {
        return Classification::query()
            ->orderBy('name')
            ->get(['name', 'description', 'color_badge', 'is_active'])
            ->map(fn (Classification $classification): array => [
                $classification->name,
                $classification->description,
                $classification->color_badge,
                $classification->is_active ? 1 : 0,
            ]);
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return ['name', 'description', 'color_badge', 'is_active'];
    }
}
