<?php

namespace App\Imports;

use App\Actions\SaveClassification;
use App\Http\Requests\ClassificationRequest;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ClassificationsImport implements ToModel, WithHeadingRow, WithValidation
{
    public function __construct(private SaveClassification $save) {}

    /**
     * @param  array<string, mixed>  $row
     */
    public function model(array $row): null
    {
        $this->save->handle([
            'name' => $row['name'],
            'description' => $row['description'] ?? null,
            'color_badge' => $row['color_badge'],
            'is_active' => (bool) ($row['is_active'] ?? true),
        ]);

        return null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = [];

        foreach (ClassificationRequest::baseRules() as $field => $fieldRules) {
            $rules["*.$field"] = $fieldRules;
        }

        $rules['*.name'][] = 'distinct';
        $rules['*.is_active'][] = 'nullable';

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function customValidationMessages(): array
    {
        return [
            '*.name.required' => 'Fila 2: el nombre es obligatorio.',
            '*.name.string' => 'Fila 2: el nombre debe ser texto.',
            '*.name.max' => 'Fila 2: el nombre no debe superar los 100 caracteres.',
            '*.name.unique' => 'Fila 2: el nombre ya existe.',
            '*.name.distinct' => 'Fila 2: el nombre está repetido dentro del archivo.',
            '*.description.string' => 'Fila 2: la descripción debe ser texto.',
            '*.description.max' => 'Fila 2: la descripción no debe superar los 1000 caracteres.',
            '*.color_badge.required' => 'Fila 2: el color es obligatorio.',
            '*.color_badge.regex' => 'Fila 2: el color debe usar el formato hexadecimal, por ejemplo #6f42c1.',
            '*.is_active.boolean' => 'Fila 2: el estado debe ser 0 o 1.',
        ];
    }
}
