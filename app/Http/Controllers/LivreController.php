<?php
namespace App\Http\Controllers;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\livres;
use App\Models\User;

class LivreController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'string|max:255',
            'image' => 'required|image|max:5120',
            'fichier' => 'required|file|max:100000',
            'description' => 'required|string',
            'type' => 'required|string',
        ]);

        $imagePath = $request->file('image')->store('images', 'public');
        $filePath = $request->file('fichier')->store('fichiers', 'public');

        livres::create([
            'titre' => $validated['titre'],
            'auteur' => $validated['auteur'],
            'image' => $imagePath,
            'fichier' => $filePath,
            'description' => $validated['description'],
            'type' => $validated['type'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Livre ajouté avec succès');
    }

    public function MesLivres(){
        $users= auth()->user();
        $books = livres::where('auteur', $users->name)
                        ->orderBy('id', 'desc')
                        ->get();

        return Inertia::render('MesLivres', [
            'livres' => $books,
        ]);
    }
    public function search(Request $request)
    {
        $searchTerm = $request->input('titre');
        
        // ✅ Gérer le cas où le terme de recherche est vide
        if (empty($searchTerm)) {
            $livres = livres::orderBy('id', 'desc')->get();
        } else {
            $livres = livres::where('titre', 'like', '%' . $searchTerm . '%')->get();
        }

        // ✅ Retourner directement la vue Inertia (pas de redirect)
        return Inertia::render('Result', [
            'livres' => $livres,
            'searchTerm' => $searchTerm,
        ]);
    }
    public function Title(){
        $title = livres::orderBy('titre', 'asc')->get();
        return Inertia::render('Result', [
            'livres' => $title,
        ]);
    }
     public function auteur(){
        $auteur = livres::orderBy('auteur', 'asc')->get();
        return Inertia::render('Result', [
            'livres' => $auteur,
        ]);
    }
    public function action(Request $r){
        $id = $r->input('id');
        $reaction = $r->input('reaction');
        $livre = livres::find($id);
        $livre->likes = $livre->likes + $reaction;
        $livre->save();
        return redirect()->route('dashboard');
    }
    public function destroy(Request $r){
        $id = $r->input('id');
        $livre = livres::find($id);
        if($livre)
        $livre->delete();
        return Inertia::render('MesLivres');
    }
   public function show($id) // Get ID from route parameter, not request input
    {
        $livre = Livres::find($id);
        
        // Handle case where book is not found
       
        
        // Remove dd() for production - it stops execution
        return Inertia::render('livre', [ // Component name should match your Vue component
            'livre' => $livre,
        ]);
    }
}