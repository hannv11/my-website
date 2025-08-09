<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::latest()->get();
        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|max:10240',
        ]);

        $path = $request->file('file')->store('documents', 'public');

        Document::create([
            'title' => $request->title,
            'file_path' => $path,
        ]);

        return redirect()->route('documents.index')->with('success', 'Tải lên thành công!');
    }

    public function edit(Document $document)
    {
        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'nullable|file|max:10240',
        ]);

        $document->title = $request->title;

        if ($request->hasFile('file')) {
            \Storage::disk('public')->delete($document->file_path);
            $document->file_path = $request->file('file')->store('documents', 'public');
        }

        $document->save();

        return redirect()->route('documents.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy(Document $document)
    {
        \Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return redirect()->route('documents.index')->with('success', 'Đã xóa tài liệu!');
    }

    public function download(Document $document)
    {
        return response()->download(storage_path('app/public/' . $document->file_path));
    }

    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    public function githubIndex()
    {
        return $this->index();
    }
} 