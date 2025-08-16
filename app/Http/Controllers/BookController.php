<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    private $book;
    const LOCAL_STORAGE_FOLDER = 'images/';

    public function __construct(Book $book){
        $this->book = $book;
    }

    public function index(){
        $all_books = $this->book->latest()->get();
        $all_authors = Author::all();
        return view('books.index',compact('all_books', 'all_authors'));
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|max:50',
            'year_published' =>'required',
            'author_id' =>'max:50',
            'photo' =>'nullable|mimes:jpeg,jpg,png,gif|max:1048',
        ]);

        $this->book->title = $request->title;
        $this->book->year_published = $request->year_published;
        $this->book->author_id = $request->author_id;

        if($request->hasFile('photo')){
            $this->book->cover_photo =  $this->saveImage($request->photo);
        }else{
            $this->book->cover_photo = null;
        }
        $this->book->save();

        return redirect()->route('book.index');
    }

    public function saveImage($image){
        
        $image_name = time().".". $image->extension();

        $image->storeAs(self::LOCAL_STORAGE_FOLDER, $image_name, 'public');

        return $image_name;  
    }

    public function edit($book_id){
        $book = $this->book->findOrFail($book_id);
        $all_authors = Author::all();
        return view('books.edit', compact('book','all_authors'));
    }

    public function update(Request $request, $book_id){
        $request->validate([
            'title' => 'required|max:50',
            'year_published' =>'required',
            'author_id' =>'max:50',
            'photo' =>'mimes:jpeg,jpg,png,gif|max:1048',
        ]);
            $book = $this->book->findOrFail($book_id);

            $book->title = $request->title;
            $book->year_published = $request->year_published;
            $book->author_id = $request->author_id;

            if($request->photo){
                $this->deleteImage($book->cover_photo);

                $book->cover_photo = $this->saveImage($request->photo);
            }

            $book->save();
            return redirect()->route('book.show', $book_id);
    }

    public function deleteImage($photo){
        $image_path = self::LOCAL_STORAGE_FOLDER . $photo;

        if(Storage::disk('public')->exists($image_path)){
            Storage::disk('public')->delete($image_path);
        }
    }

    public function delete($book_id){
        $book = $this->book->findOrFail($book_id);
        return view('books.delete')->with('book', $book);
    }

    public function destroy($book_id){
        $book = $this->book->findOrFail($book_id);
        $this->deleteImage($book->cover_photo);
        $book->delete();

        return redirect()->route('book.index');
    }

    public function show($book_id){
        $book = $this->book->findOrFail($book_id);
        return view('books.show')->with('book', $book);
    }
}
