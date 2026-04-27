<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use Illuminate\Http\Request;

class DocumentTypeController extends Controller
{
    public function index()
    {
        $types = DocumentType::orderBy('name')->get();
        return view('admin.document_types.index', compact('types'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:150|unique:document_types,name',
            'code'            => 'required|string|max:50|unique:document_types,code',
            'description'     => 'nullable|string|max:500',
            'fee'             => 'required|numeric|min:0|max:99999',
            'processing_days' => 'required|integer|min:1|max:30',
        ]);

        $data['is_active'] = true;
        DocumentType::create($data);

        return back()->with('success', "'{$data['name']}' has been added successfully.");
    }

    public function update(Request $request, DocumentType $documentType)
    {
        $data = $request->validate([
            'fee'             => 'required|numeric|min:0|max:99999',
            'processing_days' => 'required|integer|min:1|max:30',
            'is_active'       => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $documentType->update($data);

        return back()->with('success', "'{$documentType->name}' updated successfully.");
    }

    public function destroy(DocumentType $documentType)
    {
        if ($documentType->documentRequests()->exists()) {
            return back()->with('error', "Cannot delete '{$documentType->name}' — it has existing document requests.");
        }

        $documentType->delete();
        return back()->with('success', "'{$documentType->name}' has been deleted.");
    }
}
