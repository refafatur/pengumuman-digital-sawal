<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PengumumanController extends Controller
{
    public function index()
    {
        return DB::table('pengumuman')->get();
    }

    public function store(Request $request)
    {
        $nama = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $destinationPath = public_path('ASSET-gambarmonologi');
            
            // Ensure directory exists
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            
            $file->move($destinationPath, $nama);
        }

        DB::table('pengumuman')->insert([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'gambar' => $nama
        ]);

        return response()->json(['status' => 'created', 'gambar' => $nama]);
    }

    public function update(Request $request, $id)
    {
        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
        ];

        // Handle image update
        if ($request->hasFile('gambar')) {
            $old_gambar = $request->input('old_gambar');
            
            // Delete old image if exists
            if ($old_gambar) {
                $old_path = public_path('ASSET-gambarmonologi/' . $old_gambar);
                if (File::exists($old_path)) {
                    File::delete($old_path);
                }
            }

            // Upload new image
            $file = $request->file('gambar');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $destinationPath = public_path('ASSET-gambarmonologi');
            
            // Ensure directory exists
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            
            $file->move($destinationPath, $nama);
            $data['gambar'] = $nama;
        }

        DB::table('pengumuman')->where('id', $id)->update($data);

        return response()->json(['status' => 'updated']);
    }

    public function destroy($id)
    {
        // Get image filename before deleting
        $pengumuman = DB::table('pengumuman')->where('id', $id)->first();
        
        if ($pengumuman && $pengumuman->gambar) {
            $image_path = public_path('ASSET-gambarmonologi/' . $pengumuman->gambar);
            if (File::exists($image_path)) {
                File::delete($image_path);
            }
        }

        DB::table('pengumuman')->where('id', $id)->delete();
        return response()->json(['status' => 'deleted']);
    }
}
