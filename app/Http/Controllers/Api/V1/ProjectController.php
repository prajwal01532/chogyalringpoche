<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\SiteContent;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

/** resources/views/livewire/project.blade.php (+ App\Livewire\Project) and project-detail.blade.php (+ its route closure). */
class ProjectController extends Controller
{
    private const TEXT_KEYS = [
        'hero_label', 'hero_title_line1', 'hero_title_line2', 'hero_title_italic', 'hero_desc',
        'stats_badge', 'stats_title_main', 'stats_title_italic', 'stats_desc', 'stats_disclaimer',
        'walk_title', 'walk_desc', 'walk_note',
    ];

    public function index()
    {
        $projects = Project::all()->keyBy('slug');
        $settings = SiteContent::getAllSettings();

        $getSetting = function ($key, $default = null) use ($settings) {
            $transKey = "site.projects_page.{$key}";
            if (App::getLocale() === 'zh' && Lang::has($transKey)) {
                return __($transKey);
            }

            return $settings[$key] ?? $default;
        };

        $texts = [];
        foreach (self::TEXT_KEYS as $key) {
            $texts[$key] = $getSetting($key, __('site.projects_page.'.$key));
        }
        // Images: the view's asset() defaults are applied by the React page when null.
        $texts['projects_hero_image'] = $getSetting('projects_hero_image');
        $texts['projects_stats_banner'] = $getSetting('projects_stats_banner');

        $stats = [
            (object) ['icon' => 'cap', 'value' => '1,250+', 'label' => 'Vocational Graduates', 'sub' => '(BIA Foundation)'],
            (object) ['icon' => 'people', 'value' => '320+', 'label' => 'Children Housed & Educated', 'sub' => '(Sertshang Home)'],
            (object) ['icon' => 'clinic', 'value' => '18,000+', 'label' => 'Patients Supported Through Disaster Relief', 'sub' => '(Yushu Medical Institute)'],
            (object) ['icon' => 'lotus', 'value' => '20+', 'label' => 'Years of Continuous Humanitarian Work', 'sub' => ''],
        ];
        $ctaOptions = [
            (object) ['icon' => 'heart', 'label' => 'Donate', 'href' => '/support-bia/donations'],
            (object) ['icon' => 'handshake', 'label' => 'Volunteer', 'href' => '/contact'],
            (object) ['icon' => 'pen', 'label' => 'Share Your Skills', 'href' => '/contact'],
        ];

        $list = [];
        foreach ($projects as $slug => $project) {
            $titleKey = "site.projects_page.projects.{$slug}.title";
            $descKey = "site.projects_page.projects.{$slug}.description";
            $descVal = is_array($project->description) ? ($project->description[0] ?? '') : $project->description;
            $list[] = [
                'slug' => (string) $slug,
                'title' => Lang::has($titleKey) ? __($titleKey) : $project->title,
                'description' => Lang::has($descKey) ? __($descKey) : $descVal,
                'image_url' => $project->image_url,
            ];
        }

        $statsOut = [];
        foreach ($stats as $index => $stat) {
            $v = "site.projects_page.stats.{$index}.value";
            $l = "site.projects_page.stats.{$index}.label";
            $s = "site.projects_page.stats.{$index}.sub";
            $statsOut[] = [
                'icon' => $stat->icon,
                'value' => Lang::has($v) ? __($v) : $stat->value,
                'label' => Lang::has($l) ? __($l) : $stat->label,
                'sub' => Lang::has($s) ? __($s) : $stat->sub,
            ];
        }

        $ctasOut = [];
        foreach ($ctaOptions as $index => $option) {
            $k = "site.projects_page.ctas.{$index}.label";
            $ctasOut[] = ['icon' => $option->icon, 'label' => Lang::has($k) ? __($k) : $option->label, 'href' => $option->href];
        }

        return response()->json([
            'title' => 'BIA Projects & Initiatives - Chogyal Rinpoche',
            'description' => 'Discover BIA Foundation’s initiatives including the BIA Institute, Sertshang Home, Bodhisattva School, and Rural Education Support program.',
            'texts' => $texts,
            'projects' => $list,
            'stats' => $statsOut,
            'ctas' => $ctasOut,
        ]);
    }

    public function show(string $slug)
    {
        $allProjects = Project::all()->keyBy('slug');
        $project = Project::where('slug', $slug)->first();
        if (! $project) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        $description = $project->description;

        return response()->json([
            'title' => $project->title,
            'description' => is_array($description) ? ($description[0] ?? '') : $description,
            'project' => [
                'slug' => $project->slug,
                'title' => $project->title,
                'badge' => $project->badge,
                'tagline' => $project->tagline,
                'image_url' => $project->image_url,
                'description' => is_array($description) ? array_values($description) : [],
                // [label, value] pairs keep the admin's order (JSON objects with numeric keys would not)
                'details' => collect(is_array($project->details) ? $project->details : [])
                    ->map(fn ($value, $label) => ['label' => (string) $label, 'value' => is_scalar($value) || $value === null ? $value : json_encode($value)])
                    ->values(),
            ],
            'all_projects' => $allProjects->map(fn ($p, $key) => ['slug' => (string) $key, 'title' => $p->title])->values(),
        ]);
    }
}
