<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{


    // 📄 LIST + SEARCH
    public function index(Request $request)
    {
        $categories = Category::all();

        $documents = Document::with('category');

        if ($request->filled('titre')) {
            $documents->where('titre', 'like', '%' . $request->titre . '%');
        }

        if ($request->filled('type')) {
            $documents->where('type', 'like', '%' . $request->type . '%');
        }

        if ($request->filled('date_document')) {
            $documents->whereDate('date_document', $request->date_document);
        }

        if ($request->filled('category_id')) {
            $documents->where('category_id', $request->category_id);
        }

        $documents = $documents->paginate(5);

        return view('documents.index', compact('documents', 'categories'));
    }

    // ➕ STORE
    public function store(Request $request)
    {


    
        $request->validate([
            'titre' => 'required|max:255',
            'type' => 'required',
            'date_document' => 'required|date',
            'category_id' => 'required|exists:categories,id',
            'fichier' => 'required|mimes:pdf|max:2048'
        ]);

        $file = $request->file('fichier')->store('documents', 'public');

        Document::create([
            'titre' => $request->titre,
            'type' => $request->type,
            'date_document' => $request->date_document,
            'equipement' => $request->equipement,
            'category_id' => $request->category_id,
            'fichier' => $file,
          'user_id' => Auth::id()
        ]);

        return back()->with('success', 'Document ajouté');
    }

    // ✏ EDIT
    public function edit($id)

    {


   
    
        $document = Document::findOrFail($id);
        $categories = Category::all();

        return view('documents.edit', compact('document', 'categories'));
    }

    // 🔄 UPDATE
    public function update(Request $request, $id)
    { 

       
   
    
        $doc = Document::findOrFail($id);

        if ($request->hasFile('fichier')) {
            Storage::disk('public')->delete($doc->fichier);
            $doc->fichier = $request->file('fichier')->store('documents', 'public');
        }

        $doc->update([
            'titre' => $request->titre,
            'type' => $request->type,
            'date_document' => $request->date_document,
            'equipement' => $request->equipement,
            'category_id' => $request->category_id,
        ]);

        return redirect('/documents')->with('success', 'Updated');
    }

    // 🗑 DELETE
    public function destroy($id)

    {

     

        $doc = Document::findOrFail($id);

        Storage::disk('public')->delete($doc->fichier);

        $doc->delete();

        return back()->with('success', 'Deleted');
    }

    // 📊 STATS
    public function stats()
    {
        $data = Category::withCount('documents')->get();

        return response()->json($data);
    }
}