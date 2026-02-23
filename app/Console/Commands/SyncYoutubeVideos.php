<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SyncYoutubeVideos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-youtube-videos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): int
{
    $channelId = config('services.youtube.channel_id');

    $xml = \Illuminate\Support\Facades\Http::timeout(15)
        ->get('https://www.youtube.com/feeds/videos.xml', ['channel_id' => $channelId])
        ->body();

    $feed = simplexml_load_string($xml);
    $feed->registerXPathNamespace('yt', 'http://www.youtube.com/xml/schemas/2015');

    foreach ($feed->entry as $entry) {
        $yt = $entry->children('yt', true);
        $videoId = (string) $yt->videoId;

        if (!$videoId) continue;

        $title = (string) $entry->title;
        $url   = (string) $entry->link['href'];
        $published = (string) $entry->published;

        $thumb = "https://i.ytimg.com/vi/{$videoId}/hqdefault.jpg";

        \App\Models\YoutubeVideo::updateOrCreate(
            ['youtube_id' => $videoId],
            [
                'title' => $title ?: 'بدون عنوان',
                'url' => $url,
                'thumbnail_url' => $thumb,
                'published_at' => $published ? \Illuminate\Support\Carbon::parse($published) : null,
            ]
        );
    }

    $this->info('YouTube sync done.');
    return self::SUCCESS;
}

}
