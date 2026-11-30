<?php

namespace App\Http\Controllers;

use App\Services\Downloader\Providers\Facebook\FacebookProviderManager;
use App\Services\Downloader\Providers\Instagram\InstagramProviderManager;
use App\Services\Downloader\Providers\TikTok\TikTokProviderManager;
use App\Services\Downloader\Providers\X\XProviderManager;
use App\Services\Downloader\Providers\YouTube\YouTubeProviderManager;
use App\Services\Downloader\TikTokVideoDownloader;
use App\Services\Downloader\UrlPlatformDetector;
use App\Services\Downloader\VideoDownloader;
use App\Services\Seo\SchemaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class DownloadController extends Controller
{
    private const PLATFORM_NAMES = [
        'tiktok' => 'TikTok',
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'x' => 'X',
        'youtube' => 'YouTube',
    ];

    public function __construct(
        private readonly TikTokProviderManager $provider,
        private readonly TikTokVideoDownloader $downloader,
        private readonly SchemaService $schemaService,
        private readonly UrlPlatformDetector $platformDetector,
    ) {
    }

    public function page(Request $request)
    {
        $platform = $request->route('downloader_platform');

        return view('home', [
            'pagePlatform' => $platform,
            'pagePlatformName' => self::PLATFORM_NAMES[$platform],
        ]);
    }

    public function download(Request $request)
    {
        $validated = $request->validate([
            'url' => ['required', 'string', 'url:http,https'],
            'action' => ['sometimes', 'string', 'in:preview,hd,watermark,mp3'],
        ]);

        $url = $validated['url'];
        $action = $validated['action'] ?? 'preview';
        $pagePlatform = $request->route('downloader_platform');

        try {
            $detectedPlatform = $this->platformDetector->detect($url);
        } catch (RuntimeException) {
            return back()->withInput()->withErrors([
                'url' => __('Paste a supported TikTok, Facebook, Instagram, X or YouTube link.'),
            ]);
        }

        if ($pagePlatform !== null && $pagePlatform !== $detectedPlatform) {
            return back()->withInput()->withErrors([
                'url' => __('This page only accepts links from :platform.', [
                    'platform' => self::PLATFORM_NAMES[$pagePlatform],
                ]),
            ]);
        }

        $downloadActions = match ($detectedPlatform) {
            'tiktok' => ['watermark', 'hd'],
            'youtube', 'instagram' => ['hd', 'mp3'],
            'facebook', 'x' => ['hd'],
            default => [],
        };

        if ($downloadActions === [] ||
            ($action !== 'preview' && !in_array($action, $downloadActions, true))) {
            return back()->withInput()->withErrors([
                'url' => __('This download option is unavailable for the submitted link.'),
            ]);
        }

        $tempPath = null;

        try {
            $video = match ($detectedPlatform) {
                'tiktok' => $this->provider->fetch($url),
                'facebook' => app(FacebookProviderManager::class)->fetch($url),
                'instagram' => app(InstagramProviderManager::class)->fetch($url),
                'x' => app(XProviderManager::class)->fetch($url),
                'youtube' => app(YouTubeProviderManager::class)->fetch($url),
            };

            if ($action === 'preview') {
                return view('home', [
                    'video' => $video,
                    'url' => $url,
                    'pagePlatform' => $pagePlatform,
                    'pagePlatformName' => self::PLATFORM_NAMES[$pagePlatform] ?? null,
                    'detectedPlatform' => $detectedPlatform,
                    'downloadActions' => $downloadActions,
                    'schema' => $pagePlatform === null ? $this->schemaService->home() : null,
                ]);
            }

            $filename = basename(str_replace('\\', '/', $video->filename ?: 'video.mp4'));

            if (in_array($filename, ['', '.', '..'], true)) {
                $filename = 'video.mp4';
            }

            if ($action === 'mp3') {
                $filename = pathinfo($filename, PATHINFO_FILENAME) . '.mp3';
            }

            $tempDirectory = storage_path('app/temp');
            File::ensureDirectoryExists($tempDirectory);
            $tempPath = $tempDirectory . '/' . Str::uuid() . '-' . $filename;

            if ($detectedPlatform === 'tiktok') {
                $this->downloader->download($video, $tempPath, $action);
            } else {
                app(VideoDownloader::class)->download($video, $tempPath, $action);
            }

            return response()
                ->download($tempPath, $filename)
                ->deleteFileAfterSend(true);
        } catch (Throwable $exception) {
            report($exception);

            if ($tempPath !== null && is_file($tempPath)) {
                File::delete($tempPath);
            }

            return back()->withInput()->withErrors([
                'url' => __('We could not process this video. Check the link and try again.'),
            ]);
        }
    }
}