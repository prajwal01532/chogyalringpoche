<?php

namespace App\Console\Commands;

use App\Services\SiteSync\SiteSync;
use Illuminate\Console\Command;

/**
 * Sends existing local blog posts and/or courses to the live site.
 * Records with the same slug on the live site are overwritten.
 *
 *   php artisan site-sync:push courses
 *   php artisan site-sync:push blog-posts --slug=my-post --slug=other-post
 */
class SiteSyncPush extends Command
{
    protected $signature = 'site-sync:push
        {type : blog-posts, courses or all}
        {--slug=* : Only these slugs}
        {--force : Do not ask for confirmation}';

    protected $description = 'Send local blog posts and courses to the live site (overwrites same slugs there)';

    public function handle(): int
    {
        if (! SiteSync::sends()) {
            $this->error('SYNC_REMOTE_URL and SYNC_TOKEN must be set in this .env.');

            return self::FAILURE;
        }

        $type = $this->argument('type');
        $types = $type === 'all' ? array_keys(SiteSync::TYPES) : [$type];
        if (array_diff($types, array_keys(SiteSync::TYPES))) {
            $this->error('Type must be blog-posts, courses or all.');

            return self::FAILURE;
        }

        $batches = [];
        foreach ($types as $t) {
            $query = SiteSync::TYPES[$t]['model']::query()->orderBy('id');
            if ($slugs = $this->option('slug')) {
                $query->whereIn('slug', $slugs);
            }
            $batches[$t] = $query->get();
            $this->line(sprintf('%-11s %d to send', $t, $batches[$t]->count()));
        }

        $target = config('services.site_sync.remote_url');
        if (! $this->option('force') && ! $this->confirm("Send these to {$target}? Records there with the same slug will be overwritten.")) {
            return self::SUCCESS;
        }

        $failed = 0;
        foreach ($batches as $records) {
            foreach ($records as $record) {
                if (SiteSync::push($record)) {
                    $this->info("  sent  {$record->slug}");
                } else {
                    $failed++;
                    foreach (SiteSync::takeErrors() as $error) {
                        $this->error("  {$error}");
                    }
                }
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
