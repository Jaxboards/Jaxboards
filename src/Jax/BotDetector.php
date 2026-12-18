<?php

declare(strict_types=1);

namespace Jax;

use function mb_strtolower;
use function str_contains;

final readonly class BotDetector
{
    public const array BOTS = [
        'AhrefsBot' => 'Ahrefs',
        'AIWebIndex' => 'Lyrenth',
        'AliyunSecBot' => 'AliyunSecBot',
        'Amazonbot' => 'Amazon',
        'Amzn-User' => 'Amazon',
        'Amzn-SearchBot' => 'Amazon',
        'Applebot' => 'Applebot',
        'archive.org_bot' => 'Internet Archive',
        'AwarioBot' => 'Awario',
        'Baiduspider' => 'Baidu',
        'Barkrowler' => 'Babbar.tech',
        'Bingbot' => 'Bing',
        'BLEXBot' => 'BLEXBot',
        'Bytespider' => 'Bytespider',
        'CCBot' => 'Common Crawl',
        'CensysInspect' => 'CensysInspect',
        'Centurybot' => 'Century',
        'ChatGLM-Spider' => 'ChatGLM',
        'ChatGPT-User' => 'ChatGPT',
        'ClaudeBot' => 'ClaudeBot',
        'Claude-SearchBot' => 'Claude-SearchBot',
        'DataForSeoBot' => 'DataForSeo',
        'Discordbot' => 'Discord',
        'DotBot' => 'DotBot',
        'DuckDuckBot' => 'DuckDuckGo',
        'ElevenlabsCrawler' => 'Elevenlabs',
        'ExaSearchBot' => 'Exa',
        'Expanse' => 'Expanse',
        'expo-research-bot' => 'ExpoResearch',
        'facebookexternalhit' => 'Facebook',
        'Friendly_Crawler' => 'FriendlyCrawler',
        'Googlebot' => 'Google',
        'GoogleOther' => 'GoogleOther',
        'Google-Read-Aloud' => 'Google-Read-Aloud',
        'GPTBot' => 'GPTBot',
        'ia_archiver' => 'Internet Archive Alexa',
        'IbouBot' => 'IbouBot',
        'ImagesiftBot' => 'Imagesift',
        'KeenableBot' => 'Keenable',
        'linkdexbot' => 'Linkdex',
        'Mail.RU_Bot' => 'Mail.RU',

        // Meta crawlers: https://developers.facebook.com/docs/sharing/webmasters/web-crawlers/
        'meta-externalagent' => 'Meta',
        'meta-externalads' => 'Meta',
        'meta-externalfetcher' => 'Meta',
        'meta-webindexer' => 'Meta',

        'mj12bot' => 'Majestic',
        'MojeekBot' => 'Mojeek',
        'NavCrawl' => 'NavCrawl',
        'OAI-SearchBot' => 'OpenAI',
        'ows.eu' => 'Owler',
        'PerplexityBot' => 'Perplexity',
        'PetalBot' => 'PetalBot',
        'Qwantbot' => 'Qwant',
        'Reflectionbot' => 'Reflectionbot',
        'scrapedia' => 'ByteDance-ImageSpider',
        'SemrushBot' => 'Semrush',
        'SERankingBacklinksBot' => 'SERankingBacklinksBot',
        'SeznamBot' => 'Seznam',
        'SleepBot' => 'SleepBot',
        'Sogou web spider' => 'Sogou',
        'Teoma' => 'Ask.com',
        'TikTokSpider' => 'TikTok',
        'Turnitin' => 'Turnitin',
        'Twitterbot' => 'Twitter',
        'UptimeRobot' => 'UptimeRobot',
        'W3C_Validator' => 'W3C Validator',
        'WhatsApp' => 'WhatsApp',
        'WhatPulse' => 'WhatPulse',
        'Y!J-WSC' => 'Yahoo Japan',
        'yahoo! slurp' => 'Yahoo',
        'YandexBot' => 'Yandex',
        'YandexRenderResourcesBot' => 'YandexRenders',
        'YouBot' => 'YouBot',
    ];

    public function __construct(
        private Request $request,
    ) {}

    public function getBotName(): ?string
    {
        $userAgent = mb_strtolower((string) $this->request->getUserAgent());

        foreach (self::BOTS as $agentName => $friendlyName) {
            if (str_contains($userAgent, mb_strtolower($agentName))) {
                return $friendlyName;
            }
        }

        return null;
    }
}
