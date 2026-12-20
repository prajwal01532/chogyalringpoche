<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Blog list and article for the React frontend: the same queries as App\Livewire\Blog / BlogDetail and the
 * same per-view text (site.blog_page.posts.{slug}.* overrides, translated categories, en/zh dates).
 */
class BlogController extends Controller
{
    /** GET /api/v1/blogs?search=&category= */
    public function index(Request $request): JsonResponse
    {
        $activeCategory = (string) $request->query('category', 'all') ?: 'all';
        $search = (string) $request->query('search', '');

        $query = BlogPost::where('is_active', true);

        if ($activeCategory !== 'all') {
            $query->where('category', $activeCategory);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('excerpt', 'like', '%' . $search . '%')
                    ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        $posts = $query->orderBy('published_at', 'desc')->get();

        $featured = null;
        if ($activeCategory === 'all' && empty($search)) {
            $featured = BlogPost::where('is_active', true)->where('is_featured', true)->first();
        }
        if (!$featured) {
            $featured = $posts->first();
        }

        $gridPosts = $posts;
        if ($featured) {
            $gridPosts = $posts->filter(fn ($p) => $p->id !== $featured->id);
        }

        $categories = BlogPost::where('is_active', true)
            ->select('category')
            ->selectRaw('count(*) as count')
            ->groupBy('category')
            ->get();

        return response()->json([
            'active_category' => $activeCategory,
            'categories' => $categories->map(fn ($cat) => [
                'category' => $cat->category,
                'name' => self::categoryName($cat->category),
                'count' => (int) $cat->count,
            ])->values(),
            'featured' => $featured ? self::card($featured) : null,
            'posts' => $gridPosts->map(fn ($p) => self::card($p))->values(),
        ]);
    }

    /** GET /api/v1/blogs/{slug} */
    public function show(string $slug): JsonResponse
    {
        $post = BlogPost::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $relatedPosts = BlogPost::where('is_active', true)
            ->where('id', '!=', $post->id)
            ->where('category', $post->category)
            ->take(3)
            ->get();

        if ($relatedPosts->count() < 3) {
            $morePosts = BlogPost::where('is_active', true)
                ->where('id', '!=', $post->id)
                ->whereNotIn('id', $relatedPosts->pluck('id'))
                ->take(3 - $relatedPosts->count())
                ->get();
            $relatedPosts = $relatedPosts->concat($morePosts);
        }

        $zh = app()->getLocale() === 'zh';
        $readingTime = $post->reading_time;
        if ($zh) {
            $readingTime = str_replace('min', '分钟', $readingTime);
        }

        return response()->json([
            // Layout title/description (Livewire ->layout()): the untranslated post fields
            'meta' => [
                'title' => $post->title,
                'description' => $post->excerpt ?? $post->title,
            ],
            'post' => [
                'slug' => $post->slug,
                'title' => self::override($post->slug, 'title', $post->title),
                'excerpt' => self::override($post->slug, 'excerpt', $post->excerpt),
                'content' => self::override($post->slug, 'content', $post->content),
                'category_name' => self::categoryName($post->category),
                'reading_time' => $readingTime,
                'reading_time_text' => $readingTime . ' ' . __('site.blog_page.read_suffix'),
                'date' => $post->published_at ? ($zh ? $post->published_at->format('Y年m月d日') : $post->published_at->format('F d, Y')) : null,
                'author' => $post->author,
                'has_image' => (bool) $post->image_path,
                'image_url' => $post->image_url,
            ],
            'related' => $relatedPosts->map(fn ($p) => [
                'slug' => $p->slug,
                'title' => self::override($p->slug, 'title', $p->title),
                'category_name' => self::categoryName($p->category),
                'date' => self::shortDate($p),
                'has_image' => (bool) $p->image_path,
                'image_url' => $p->image_url,
            ])->values(),
        ]);
    }

    /** A post as the list's featured block / grid card shows it. */
    private static function card(BlogPost $post): array
    {
        $readingTime = $post->reading_time;
        if (app()->getLocale() === 'zh') {
            $readingTime = str_replace('min', '分钟', $readingTime);
        }

        return [
            'id' => $post->id,
            'slug' => $post->slug,
            'title' => self::override($post->slug, 'title', $post->title),
            'excerpt' => self::override($post->slug, 'excerpt', $post->excerpt),
            'category_name' => self::categoryName($post->category),
            'reading_time' => $readingTime,
            'date' => self::shortDate($post),
            'author' => $post->author,
            'has_image' => (bool) $post->image_path,
            'image_url' => $post->image_url,
        ];
    }

    private static function shortDate(BlogPost $post): ?string
    {
        if (!$post->published_at) {
            return null;
        }

        return app()->getLocale() === 'zh'
            ? $post->published_at->format('Y年m月d日')
            : $post->published_at->format('M d, Y');
    }

    /** __('site.blog_page.posts.{slug}.{field}'), or the database value when there is no translation. */
    private static function override(?string $slug, string $field, $fallback)
    {
        $key = 'site.blog_page.posts.' . $slug . '.' . $field;
        $value = __($key);

        return $value === $key ? $fallback : $value;
    }

    private static function categoryName(?string $category): ?string
    {
        $key = 'site.blog_page.categories.' . Str::slug((string) $category, '_');
        $name = __($key);

        return $name === $key ? $category : $name;
    }
}
