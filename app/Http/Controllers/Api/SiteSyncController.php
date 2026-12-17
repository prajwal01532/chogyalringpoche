<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\SiteSync\SiteSync;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Runs on the live site: receives blog post and course changes sent from the local admin.
 * Protected by the VerifySiteSyncToken middleware.
 */
class SiteSyncController extends Controller
{
    /** Create or update one record, matched by slug. */
    public function save(Request $request, string $type): JsonResponse
    {
        $def = SiteSync::TYPES[$type];
        $data = json_decode((string) $request->input('data'), true);

        if (! is_array($data) || blank($data['slug'] ?? null) || blank($data['title'] ?? null)) {
            return response()->json(['message' => 'Missing or invalid data.'], 422);
        }

        $slugBefore = (string) ($request->input('slug_before') ?: $data['slug']);
        $model = $def['model']::where('slug', $slugBefore)->first()
            ?? $def['model']::where('slug', $data['slug'])->first()
            ?? new $def['model'];

        // Renamed slug that another record already uses
        if ($model->exists && $model->slug !== $data['slug']
            && $def['model']::where('slug', $data['slug'])->whereKeyNot($model->getKey())->exists()) {
            return response()->json(['message' => "Another record already uses the slug \"{$data['slug']}\"."], 409);
        }

        $attributes = array_intersect_key($data, array_flip($def['fields']));

        // Image: store the uploaded file, or ask for it when this site does not have it yet.
        $imagePath = $attributes['image_path'] ?? null;
        if ($imagePath !== null && (str_contains($imagePath, '..') || str_starts_with($imagePath, '/'))) {
            return response()->json(['message' => 'Invalid image path.'], 422);
        }

        $needs = [];

        if ($request->hasFile('image')) {
            $request->validate(['image' => 'file|image|mimes:jpg,jpeg,png,webp,gif|max:8192']);
            $name = $this->safeFileName($imagePath, $request->file('image')->getClientOriginalExtension());
            $attributes['image_path'] = $request->file('image')->storeAs($def['image_dir'], $name, 'public');
        } elseif ($imagePath && filled($request->input('image_sha1')) && ! $this->hasImage($imagePath, $request->input('image_sha1'))) {
            $needs['needs_image'] = true;
        }

        // Course PDF workbook: kept on the private disk, in course-workbooks/ only.
        if (array_key_exists('workbook_path', $attributes)) {
            $workbookPath = $attributes['workbook_path'];
            if ($workbookPath !== null && ! preg_match('~^course-workbooks/[A-Za-z0-9._-]+$~', (string) $workbookPath)) {
                return response()->json(['message' => 'Invalid workbook path.'], 422);
            }

            if ($request->hasFile('workbook')) {
                $request->validate(['workbook' => 'file|mimes:pdf|max:40960']);
                $attributes['workbook_path'] = $request->file('workbook')
                    ->storeAs('course-workbooks', $this->safeFileName($workbookPath, 'pdf'), 'local');
            } elseif ($workbookPath && filled($request->input('workbook_sha1'))
                && ! (Storage::disk('local')->exists($workbookPath)
                    && hash_equals(sha1_file(Storage::disk('local')->path($workbookPath)), (string) $request->input('workbook_sha1')))) {
                $needs['needs_workbook'] = true;
            }
        }

        if ($needs) {
            return response()->json($needs);
        }

        DB::transaction(function () use ($model, $attributes, $data) {
            $model->fill($attributes)->save();

            if ($model instanceof Course) {
                $model->lessons()->delete();
                foreach (($data['lessons'] ?? []) as $i => $lesson) {
                    $lesson = array_intersect_key((array) $lesson, array_flip(SiteSync::LESSON_FIELDS));
                    if (blank($lesson['title'] ?? null) || blank($lesson['video_url'] ?? null)) {
                        continue;
                    }
                    $model->lessons()->create($lesson + ['sort_order' => $i]);
                }
            }
        });

        return response()->json(['ok' => true, 'slug' => $model->slug, 'created' => $model->wasRecentlyCreated]);
    }

    /** Delete one record by slug. Deleting something already gone is not an error. */
    public function delete(Request $request, string $type): JsonResponse
    {
        $slug = (string) $request->input('slug');
        if ($slug === '') {
            return response()->json(['message' => 'Missing slug.'], 422);
        }

        $model = SiteSync::TYPES[$type]['model']::where('slug', $slug)->first();
        $model?->delete();

        return response()->json(['ok' => true, 'deleted' => (bool) $model]);
    }

    /** Does this site already have the same image file at this path? */
    private function hasImage(string $path, string $sha1): bool
    {
        $clean = ltrim(preg_replace('~^/?storage/~', '', $path), '/');
        foreach ([Storage::disk('public')->path($clean), public_path($clean), public_path('storage/' . $clean)] as $file) {
            if (is_file($file) && hash_equals(sha1_file($file), $sha1)) {
                return true;
            }
        }

        return false;
    }

    private function safeFileName(?string $path, string $extension): string
    {
        $name = $path ? basename($path) : '';
        $name = preg_replace('/[^A-Za-z0-9._-]/', '', $name);

        if ($name === '' || ! str_contains($name, '.')) {
            $name = Str::random(32) . '.' . (strtolower($extension) ?: 'jpg');
        }

        return $name;
    }
}
