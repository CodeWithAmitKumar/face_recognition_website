<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class FaceSearchController extends Controller
{
    public function index(Request $request)
    {
        $albumId = (int) $request->query('album');

        if ($albumId <= 0) {
            abort(404, 'Invalid album');
        }

        $album = DB::table('albums')
            ->join('studios', 'albums.studio_id', '=', 'studios.studio_id')
            ->where('albums.album_id', $albumId)
            ->select('albums.*', 'studios.studio_name')
            ->first();

        if (!$album) {
            abort(404, 'Album not found');
        }

        return view('user.search', [
            'album'    => $album,
            'searched' => false,
            'matches'  => [],
            'error'    => null,
        ]);
    }

    public function search(Request $request)
    {
        $albumId = (int) $request->query('album');

        if ($albumId <= 0) {
            abort(404);
        }

        $album = DB::table('albums')
            ->join('studios', 'albums.studio_id', '=', 'studios.studio_id')
            ->where('albums.album_id', $albumId)
            ->select('albums.*', 'studios.studio_name')
            ->first();

        if (!$album) {
            abort(404);
        }

        $request->validate([
            'user_photo' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        // Save temp image
        $tempName = 'search_' . uniqid() . '.jpg';
        $tempDir = storage_path('app/temp');
        $tempPath = $tempDir . DIRECTORY_SEPARATOR . $tempName;

        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        try {
            $request->file('user_photo')->move($tempDir, $tempName);

            $albumPath = storage_path('app/public/albums/' . $albumId);

            // ⚠️ PYTHON SCRIPT
            $python  = 'python';
            $script  = base_path('face_matcher.py');
            $command = escapeshellarg($python)
                . ' ' . escapeshellarg($script)
                . ' ' . escapeshellarg($tempPath)
                . ' ' . escapeshellarg($albumPath);

            $output = shell_exec($command . ' 2>&1');

            $result = json_decode($output, true);

            if (!$result || !isset($result['matches'])) {
                return view('user.search', [
                    'album'    => $album,
                    'searched' => true,
                    'matches'  => [],
                    'error'    => 'Face processing failed. Try another photo.',
                ]);
            }
        } catch (\Throwable $e) {
            return view('user.search', [
                'album'    => $album,
                'searched' => true,
                'matches'  => [],
                'error'    => 'Face processing failed. Try another photo.',
            ]);
        } finally {
            if (file_exists($tempPath)) {
                @unlink($tempPath);
            }
        }

        // Log search
        $logData = [
            'album_id'      => $albumId,
            'matches_found' => count($result['matches']),
        ];

        if (Schema::hasColumn('search_logs', 'created_at')) {
            $logData['created_at'] = now();
        }

        DB::table('search_logs')->insert($logData);

        return view('user.search', [
            'album'    => $album,
            'searched' => true,
            'matches'  => $result['matches'],
            'error'    => null,
        ]);
    }
}
