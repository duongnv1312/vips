<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Musican;
use App\Models\MusicanSong;

class MusicanSongController extends Controller
{
   public function index(Request $request)
    {
        $query = MusicanSong::orderByDesc('created_at');

         if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $songs = $query->get();

        return view('admin.musicans_songs.index', compact('songs'));
    }
    
    
    public function create()
    {
        $musicans = Musican::all();
        return view('admin.musicans_songs.create', compact('musicans'));
    }
    
    public function store(Request $request)
    {
        $song = new MusicanSong();
        $song->title = $request->title;
        $song->link = $request->link;
        $song->created_at = $request->created_at;
        // if ($request->hasFile('thumbnail')) {
        //     $file = $request->file('thumbnail');
        //     $filename = time() . '_' . $file->getClientOriginalName();
        //     $file->move('storage/thumbnails', $filename);
        //     $song->thumbnail =  $filename;
        // }
        $song->thumbnail =  "songs.jpg";
        $song->save();
        $song->musican()->attach($request->musican_id);
        
        return redirect()->route('musicans_songs.index')->with('success', 'Thêm Bài hát thành công!');
    }
    
    public function edit($id)
    {
        $musicans = Musican::all();
        $song = MusicanSong::findOrFail($id);
        return view('admin.musicans_songs.create', compact('song','musicans'));
    }
    
    public function update(Request $request, $id)
    {
        $song = MusicanSong::findOrFail($id);
        $song->title = $request->title;
        $song->link = $request->link;
        $song->created_at = $request->created_at;
        // if ($request->hasFile('thumbnail')) {
        //     // Xóa thumbnail cũ nếu có
        //     if ($song->thumbnail) {
        //         $thumbnailPath = public_path('storage/thumbnails/' . $song->thumbnail);
        //         if (file_exists($thumbnailPath)) {
        //             unlink($thumbnailPath);
        //         }
        //     }
        //     // Tải lên thumbnail mới
        //     $file = $request->file('thumbnail');
        //     $filename = time() . '_' . $file->getClientOriginalName();
        //     $file->move('storage/thumbnails', $filename);
        //     $song->thumbnail =  $filename;
        // }
        $song->thumbnail =  "songs.jpg";
        $song->musican()->detach();
        $song->musican()->attach($request->musican_id);
        $song->save();
        
        return redirect()->route('musicans_songs.index')->with('success', 'Cập nhật Bài hát thành công!');
    }
    
    public function destroy($id)
    {
        $song = MusicanSong::findOrFail($id);
        $song->musican()->detach();
        $song->delete();
        return redirect()->route('musicans_songs.index')->with('success', 'Xóa Bài hát thành công!');
    }
}