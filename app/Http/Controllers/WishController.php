<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveWish;
use App\Models\Wish;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class WishController extends Controller
{
    public function store(SaveWish $request): RedirectResponse
    {
        $path = $this->upload($request);

        try {
            $request->user()->wishes()->create($request->wishFields() + ['image_path' => $path]);
        } catch (Throwable $error) {
            $this->discard($path);
            throw $error;
        }

        return back()->with('notice', 'Deseo guardado.');
    }

    public function update(SaveWish $request, Wish $wish): RedirectResponse
    {
        $path = $this->upload($request);

        try {
            $oldPath = DB::transaction(function () use ($request, $wish, $path) {
                $current = Wish::query()->lockForUpdate()->findOrFail($wish->id);
                $fields = $request->wishFields();
                $replace = $path !== null || $request->boolean('remove_image');

                if ($replace) {
                    $fields['image_path'] = $path;
                }

                $oldPath = $current->image_path;
                $current->update($fields);

                return $replace ? $oldPath : null;
            });
        } catch (Throwable $error) {
            $this->discard($path);
            throw $error;
        }

        $this->discard($oldPath);

        return back()->with('notice', 'Deseo actualizado.');
    }

    public function destroy(Request $request, Wish $wish): RedirectResponse
    {
        abort_unless($wish->user_id === $request->user()->id, 403);

        $path = DB::transaction(function () use ($wish) {
            $current = Wish::query()->lockForUpdate()->findOrFail($wish->id);
            $current->delete();

            return $current->image_path;
        });

        $this->discard($path);

        return back()->with('notice', 'Deseo eliminado.');
    }

    public function image(Wish $wish): StreamedResponse
    {
        $disk = Storage::disk('local');
        abort_unless($wish->image_path && $disk->exists($wish->image_path), 404);

        return $disk->response($wish->image_path, headers: [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function upload(SaveWish $request): ?string
    {
        $file = $request->file('image');
        if ($file === null) {
            return null;
        }

        $path = $file->store('wish-images', 'local');
        if ($path === false) {
            throw ValidationException::withMessages(['image' => 'No se pudo guardar la foto. Intenta de nuevo.']);
        }

        return $path;
    }

    private function discard(?string $path): void
    {
        if ($path !== null) {
            Storage::disk('local')->delete($path);
        }
    }
}
