<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class PhotoController extends Controller
{
    public function index(Request $request)
    {
        $query = Photo::query()->orderBy('position')->orderBy('id');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $photos = $query->paginate(8);

        return view('dashboard.Photos.index', ['photos' => $photos]);
    }

    public function create()
    {
        $nextPosition = (int) Photo::max('position') + 1;

        return view('dashboard.Photos.create', ['nextPosition' => $nextPosition]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'position' => 'nullable|integer|min:0',
            'image' => 'required|image|max:8192',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'position' => $request->filled('position')
                ? (int) $request->position
                : ((int) Photo::max('position') + 1),
            'image' => $this->storeImage($request),
        ];

        Photo::create($data);

        $request->session()->flash('success', __('site.added_successfully'));

        return redirect(route('dashboard.Photos.index'));
    }

    public function edit(Photo $photo)
    {
        return view('dashboard.Photos.edit', ['photo' => $photo]);
    }

    public function update(Request $request, Photo $photo)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'position' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:8192',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'position' => $request->filled('position') ? (int) $request->position : $photo->position,
        ];

        if ($request->file('image')) {
            $this->deleteImage($photo->image);
            $data['image'] = $this->storeImage($request);
        }

        $photo->update($data);

        $request->session()->flash('success', __('site.updated_successfully'));

        return redirect(route('dashboard.Photos.index'));
    }

    public function destroy(Request $request, Photo $photo)
    {
        $this->deleteImage($photo->image);
        $photo->delete();

        $request->session()->flash('success', __('site.deleted_successfully'));

        return redirect(route('dashboard.Photos.index'));
    }

    private function storeImage(Request $request)
    {
        $folder = public_path('uploads/Photos');
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $original = pathinfo($request->image->getClientOriginalName(), PATHINFO_FILENAME);
        $safe = preg_replace('/[^A-Za-z0-9\-_]/', '_', $original);
        $filename = time() . '_' . ($safe ?: 'photo') . '.jpg';

        Image::make($request->image)
            ->resize(1600, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode('jpg', 85)
            ->save($folder . DIRECTORY_SEPARATOR . $filename);

        return $filename;
    }

    private function deleteImage($filename)
    {
        if (!$filename || $filename === 'default.png') {
            return;
        }

        Storage::disk('public_uploads')->delete('Photos/' . $filename);
    }
}
