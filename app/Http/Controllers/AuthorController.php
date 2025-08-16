<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    private $author;

     public function __construct(Author $author){
        $this->author = $author;
     }

     public function show(){
        $all_authors = $this->author->latest()->get();

        return view('authors.index')->with('all_authors', $all_authors);
     }

     public function store(Request $request){
        $request->validate([
            'name' => 'required|max:50'
        ]);
        $this->author->name = $request->name;
        $this->author->save();

        return redirect()->route('author.show');
     }

     public function edit($author_id){
       $author =  $this->author->findOrFail($author_id);
        return view('authors.edit')->with('author', $author);
     }

     public function update(Request $request, $author_id){
        $request->validate([
            'name' => 'required|max:50'
        ]);

        $author = $this->author->findOrFail($author_id);
        $author->name = $request->name;

        $author->save();
        return redirect()->route('author.show');
     }

     public function delete($author_id){
        $author = $this->author->findOrFail($author_id);
        return view('authors.delete')->with('author', $author);
     }

     public function destroy($author_id){
        $this->author->destroy($author_id);
        return redirect()->route('author.show');
     }
}
