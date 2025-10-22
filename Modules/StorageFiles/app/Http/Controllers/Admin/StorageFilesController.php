<?php
namespace Modules\StorageFiles\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\StorageFiles\Models\StorageFiles;
use Illuminate\Support\Facades\Log;

class StorageFilesController extends Controller
{
    public function index(Request $request)
    {
        $userId = 1;
        $folderId = $request->get('folder');

        $files = StorageFiles::where('user_id', $userId)
            ->whereNull('deleted_at')
            ->when($folderId, fn($q) => $q->where('parent_id', $folderId))
            ->latest()
            ->paginate(24);

        $currentFolder = $folderId ? StorageFiles::find($folderId) : null;
        $breadcrumbs = $this->getBreadcrumbs($currentFolder);

        return view('storagefiles::admin.files.file-manager', compact('files', 'currentFolder', 'breadcrumbs'))
            ->with([
                'storageUsed' => $this->getStorageUsed($userId),
                'foldersCount' => $this->getFoldersCount($userId),
                'filesCount' => $this->getFilesCount($userId),
            ]);
    }

    public function mediaLibrary(Request $request)
    {
        $userId = 1;
        $query = StorageFiles::where('user_id', $userId)->where('is_folder', false)->latest();

        if ($request->type === 'images') $query->images();
        if ($request->type === 'videos') $query->videos();
        if ($request->type === 'audio') $query->audios();

        $files = $query->paginate(40);
        return view('storagefiles::admin.files.media-library', compact('files'));
    }

    public function upload(Request $request)
    {
        $request->validate(['files.*' => 'file|max:51200']);
        $userId = 1;
        $count = 0;

        foreach ($request->file('files') as $file) {
            $storageFile = StorageFiles::create([
                'user_id' => $userId,
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'parent_id' => $request->folder_id,
                'mime_type' => $file->getMimeType(),
                'extension' => $file->getClientOriginalExtension(),
            ]);
            $storageFile->addMedia($file)->toMediaCollection('file');
            $count++;
        }

        return response()->json(['success' => true, 'message' => "$count فایل آپلود شد"]);
    }

    public function createFolder(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        StorageFiles::create([
            'user_id' => 1,
            'name' => $request->name,
            'is_folder' => true,
            'parent_id' => $request->parent_id,
        ]);
        return back()->with('success', '✅ پوشه ایجاد شد');
    }

    public function destroy(StorageFiles $file)
    {
        if ($file->user_id != 1) abort(403);
        $file->delete();
        return back()->with('success', '✅ حذف شد');
    }

    public function bulkDelete(Request $request)
    {
        $count = 0;
        foreach ($request->ids ?? [] as $id) {
            $file = StorageFiles::find($id);
            if ($file && $file->user_id == 1) {
                $file->delete();
                $count++;
            }
        }
        return response()->json(['success' => true, 'message' => "$count حذف شد"]);
    }

    private function getStorageUsed($userId) {
        return StorageFiles::where('user_id', $userId)->where('is_folder', false)->sum('size');
    }

    private function getFoldersCount($userId) {
        return StorageFiles::where('user_id', $userId)->where('is_folder', true)->count();
    }

    private function getFilesCount($userId) {
        return StorageFiles::where('user_id', $userId)->where('is_folder', false)->count();
    }

    private function getBreadcrumbs($folder) {
        $breadcrumbs = [];
        while ($folder) {
            array_unshift($breadcrumbs, $folder);
            $folder = $folder->parent;
        }
        array_unshift($breadcrumbs, (object)['id' => null, 'name' => 'ریشه']);
        return $breadcrumbs;
    }
}
