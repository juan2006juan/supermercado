<?php

namespace App\Http\Controllers;

use App\Actions\SaveClassification;
use App\Exports\ClassificationsExport;
use App\Http\Requests\ClassificationRequest;
use App\Http\Resources\ClassificationResource;
use App\Imports\ClassificationsImport;
use App\Models\Classification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ClassificationController extends Controller
{
    public function index(): View
    {
        return view('classifications.index', [
            'classifications' => Classification::orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('classifications.create');
    }

    public function store(ClassificationRequest $request, SaveClassification $save): RedirectResponse
    {

        // dd("revisando el guardado");
        // dd($request->validated());
        $save->handle($request->validated());
        // dd($request->validated());

        return redirect()
            ->route('classifications.index')
            ->with('success', 'Clasificación creada correctamente.');
    }

    public function export(): BinaryFileResponse
    {
        return Excel::download(new ClassificationsExport, 'clasificaciones.xlsx');
    }

    public function import(Request $request, SaveClassification $save): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,xlsx', 'max:2048'],
        ]);

        Excel::import(new ClassificationsImport($save), $validated['file']);

        return redirect()
            ->route('classifications.index')
            ->with('success', 'Importación completada.');
    }

    public function show(Classification $classification): ClassificationResource
    {
        return new ClassificationResource($classification);
    }

    public function edit(Classification $classification): View
    {
        return view('classifications.edit', ['classification' => $classification]);
    }

    public function update(ClassificationRequest $request, Classification $classification, SaveClassification $save): RedirectResponse
    {
        $save->handle($request->validated(), $classification);

        return redirect()
            ->route('classifications.index')
            ->with('success', 'Clasificación actualizada correctamente.');
    }

    public function destroy(Classification $classification): RedirectResponse
    {
        $classification->delete();

        return redirect()
            ->route('classifications.index')
            ->with('success', 'Clasificación eliminada correctamente.');
    }
}
