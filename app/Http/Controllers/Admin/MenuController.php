<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Support\IdMessages;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::ordered()->get()->groupBy('category');

        $stats = [
            'total' => Menu::count(),
            'on'    => Menu::where('is_available', true)->count(),
        ];

        return view('admin.menus.index', compact('menus', 'stats'));
    }

    public function create()
    {
        $menu = new Menu([
            'category'     => 'bubur',
            'price_type'   => 'fixed',
            'unit'         => 'porsi',
            'is_available' => true,
            'is_featured'  => false,
            'sort_order'   => 0,
        ]);

        return view('admin.menus.form', ['menu' => $menu, 'mode' => 'create']);
    }

    public function store(Request $request)
    {
        $payload = $this->payload($request);
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $this->storePhoto($request->file('photo'));
            $payload['photo'] = $newPhoto;
        }

        try {
            $menu = Menu::create($payload);
        } catch (\Throwable $e) {
            if ($newPhoto) {
                $this->deletePhoto($newPhoto);
            }
            throw $e;
        }

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu "' . $menu->name . '" berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.form', ['menu' => $menu, 'mode' => 'edit']);
    }

    public function update(Request $request, Menu $menu)
    {
        $payload = $this->payload($request, $menu);
        $oldPhoto = $menu->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $this->storePhoto($request->file('photo'));
            $payload['photo'] = $newPhoto;
        } elseif ($request->boolean('remove_photo')) {
            $payload['photo'] = null;
        }

        try {
            DB::transaction(function () use ($menu, $payload) {
                $menu->update($payload);
            });
        } catch (\Throwable $e) {
            if ($newPhoto) {
                $this->deletePhoto($newPhoto);
            }
            throw $e;
        }

        if ($oldPhoto && $oldPhoto !== $menu->photo) {
            $this->deletePhoto($oldPhoto);
        }

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu "' . $menu->name . '" berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $name = $menu->name;
        $photo = $menu->photo;
        $menu->delete();
        $this->deletePhoto($photo);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu "' . $name . '" dihapus.');
    }

    /** Ganti tersedia / kosong (dipanggil lewat fetch dari tombol switch). */
    public function toggle(Menu $menu)
    {
        $menu->update(['is_available' => ! $menu->is_available]);

        return response()->json(['available' => $menu->is_available]);
    }

    /** Semua menu tersedia / semua kosong (untuk reset tiap pagi). */
    public function bulk(Request $request)
    {
        $request->validate(['action' => ['required', Rule::in(['all_on', 'all_off'])]]);

        $on = $request->input('action') === 'all_on';
        Menu::query()->update(['is_available' => $on]);

        return redirect()->route('admin.menus.index')
            ->with('success', $on ? 'Semua menu ditandai TERSEDIA.' : 'Semua menu ditandai KOSONG. Silakan nyalakan menu hari ini.');
    }

    /* ------------------------------------------------------------------ */

    private function payload(Request $request, ?Menu $menu = null): array
    {
        $data = $request->validate([
            'name'        => [
                'required', 'string', 'max:100',
                Rule::unique('menus', 'name')->ignore($menu?->id),
            ],
            'category'    => ['required', Rule::in(array_keys(config('warung.categories')))],
            'price_type'  => ['required', Rule::in(['fixed', 'flexible'])],
            'price'       => ['required', 'integer', 'min:100', 'max:10000000'],
            'unit'        => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order'  => ['nullable', 'integer', 'min:0', 'max:9999'],
            'photo'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ], IdMessages::messages(), IdMessages::attributes());

        $unit = Str::lower(trim((string) ($data['unit'] ?? '')));

        return [
            'name'         => $data['name'],
            'category'     => $data['category'],
            'price_type'   => $data['price_type'],
            'price'        => (int) $data['price'],
            'unit'         => ($data['price_type'] === 'fixed' && $unit !== '') ? $unit : 'porsi',
            'description'  => $data['description'] ?? null,
            'sort_order'   => (int) ($data['sort_order'] ?? 0),
            'is_available' => $request->boolean('is_available'),
            'is_featured'  => $request->boolean('is_featured'),
        ];
    }

    /** Simpan foto ke public/uploads/menus (otomatis dikecilkan kalau GD aktif). */
    private function storePhoto(UploadedFile $file): string
    {
        $dir = public_path('uploads/menus');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $base = Str::random(24);
        $path = $file->getRealPath();
        $mime = $file->getMimeType();

        $loaders = [
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png'  => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
        ];

        if (extension_loaded('gd') && isset($loaders[$mime]) && function_exists($loaders[$mime])) {
            $loader = $loaders[$mime];
            $img = @$loader($path);

            if ($img) {
                // putar sesuai orientasi foto HP
                if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
                    $exif = @exif_read_data($path);
                    $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
                    if ($angle !== 0) {
                        $rotated = imagerotate($img, $angle, 0);
                        if ($rotated) {
                            $img = $rotated;
                        }
                    }
                }

                $w = imagesx($img);
                $h = imagesy($img);
                $ratio = min(1, 1000 / max($w, $h));
                $nw = max(1, (int) round($w * $ratio));
                $nh = max(1, (int) round($h * $ratio));

                $canvas = imagecreatetruecolor($nw, $nh);
                imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
                imagecopyresampled($canvas, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);

                $name = $base . '.jpg';
                imagejpeg($canvas, $dir . DIRECTORY_SEPARATOR . $name, 82);

                imagedestroy($img);
                imagedestroy($canvas);

                return $name;
            }
        }

        // cadangan: simpan file asli apa adanya
        $name = $base . '.' . ($file->guessExtension() ?: 'jpg');
        $file->move($dir, $name);

        return $name;
    }

    private function deletePhoto(?string $name): void
    {
        if (! $name) {
            return;
        }

        $path = public_path('uploads/menus/' . basename($name));
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
