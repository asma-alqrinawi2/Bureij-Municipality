<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use SimpleXMLElement;

class YoutubeRssService
{
    public function fetchFeed(): SimpleXMLElement
    {
        $channelId = config('services.youtube.channel_id');

        $xml = Http::timeout(15)
            ->get("https://www.youtube.com/feeds/videos.xml", [
                'channel_id' => $channelId
            ])->body();

        $feed = simplexml_load_string($xml);

        // Namespaces for videoId
        $feed->registerXPathNamespace('yt', 'http://www.youtube.com/xml/schemas/2015');

        return $feed;
    }
}
