<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DocumentController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        return Document::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'file'  => 'required|file'
        ]);

        $path = $request->file('file')->store('documents', 'public');

        $document = Document::create([
            'title' => $request->title,
            'file_path' => $path,
            'user_id' => $request->user()->id
        ]);

        $this->authorize('create', $document);

        return response()->json($document, 201);
    }

    public function show(Document $document)
    {
        return $document;
    }

    public function update(Request $request, Document $document)
    {
        $this->authorize('update', $document);
        $document->update($request->all());
        return response()->json($document);
    }

    public function destroy(Document $document)
    {
       
        $this->authorize('delete', $document);
        $document->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
