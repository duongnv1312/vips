<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;
use App\Models\ZcrawlBhMp3;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Album;

class CrawlController extends Controller
{
    protected $client;
    protected $baseUrl = 'https://m.zingmp3.vn';
    
    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 30,
            'verify' => false,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15',
                'Accept' => 'text/html,application/xhtml+xml,application/xml',
                'Accept-Language' => 'vi-VN,vi;q=0.9',
            ]
        ]);
    }
    
    /**
     * Crawl bài hát và lưu vào database
     */
    public function crawlSongs(Request $request)
    {
        try {
            $url = $request->input('url', 'https://m.zingmp3.vn/moi-phat-hanh');
            
            // Bước 1: Lấy HTML
            $response = $this->client->get($url);
            $html = $response->getBody()->getContents();
            
            // Bước 2: Parse HTML
            $crawler = new Crawler($html);
            
            $saved = 0;
            $updated = 0;
            $errors = 0;
            $total = 0;
            
            // Bước 3: Duyệt qua từng bài hát
            $crawler->filter('li.z-chart-item')->each(function (Crawler $node) use (&$saved, &$updated, &$errors, &$total) {
                try {
                    $total++;
                    
                    // Lấy thông tin bài hát
                    $link = $node->filter('.card-info .title a')->count() > 0
                    ? $node->filter('.card-info .title a')->attr('href')
                    : null;
                    
                    if (empty($link)) {
                        $link = $node->filter('.z-card > a')->count() > 0
                        ? $node->filter('.z-card > a')->attr('href')
                        : null;
                    }
                    
                    $title = $node->filter('.card-info .title a')->count() > 0
                    ? trim($node->filter('.card-info .title a')->text())
                    : null;
                    
                    $artist = $node->filter('.card-info .artist a')->count() > 0
                    ? trim($node->filter('.card-info .artist a')->text())
                    : null;
                    
                    
                    // Tạo full URL
                    if (!empty($link) && strpos($link, 'http') !== 0) {
                        $link = $this->baseUrl . $link;
                    }
                    
                    // Extract ID MP3 từ link
                    // Ví dụ: https://m.zingmp3.vn/bai-hat/IT-S-GON-BE-ALRIGHT-ANH-TRAI-SAY-HI-Negav-Van-Mai-Huong/Z8BW7BW8.html
                    $idmp3 = null;
                    if (!empty($link) && preg_match('/\/([A-Z0-9]+)\.html/i', $link, $matches)) {
                        $idmp3 = $matches[1];
                    }
                    
                    if (empty($idmp3) || empty($title)) {
                        $errors++;
                        return;
                    }
                    
                    // Kiểm tra đã tồn tại chưa
                    $existing = ZcrawlBhMp3::where('idmp3', $idmp3)->first();
                    
                    
                    if ($existing) {
                        // Update thông tin
                      
                    } else {
                        echo $idmp3; echo "<br>";
                        // Tạo mới
                        ZcrawlBhMp3::create([
                            'name' => $title,
                            'artist' => $artist,
                            'writer' => null,
                            'link' => $link,
                            'link_mp3' => null,
                            'idmp3' => $idmp3,
                            'status' => 0,
                        ]);
                        $saved++;
                    }
                    
                } catch (\Exception $e) {
                    $errors++;
                    Log::error('Parse item error: ' . $e->getMessage());
                }
            });
            return response()->json([
                'success' => true,
                'total' => $total,
                'saved' => $saved,
                'updated' => $updated,
                'errors' => $errors,
                'message' => "Đã lưu {$saved} bài mới, cập nhật {$updated} bài"
                ]);
                
        } catch (\Exception $e) {
            Log::error('Crawl error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    public function crawlAllAlbum()
    {
        set_time_limit(0); // chạy vô thời hạn
        
        $base = 'https://zingmp3.vn/sitemaps/albums/sitemap-albums-';
        $batchData = [];
        $batchSize = 500; // lưu 500 record 1 lần
        $totalInserted = 0;
        
        for ($i = 190; $i <= 999; $i++) {
            $sitemapUrl = $base . $i . '.xml';
            
            try {
                $xml = @simplexml_load_file($sitemapUrl);
                if (!$xml) continue;
                
                foreach ($xml->url as $item) {
                    
                    $fullUrl = (string)$item->loc;
                    $path = parse_url($fullUrl, PHP_URL_PATH);
                    
                    $batchData[] = [
                        'album_id'       => $i,
                        'path'       => $path,
                        'full_url'   => $fullUrl,
                        'created_at' => now(),
                    ];
                    
                    // Nếu đủ batch thì insert
                    if (count($batchData) >= $batchSize) {
                        DB::table('albums')->insert($batchData);
                        $totalInserted += count($batchData);
                        $batchData = []; // reset batch
                    }
                }
                
            } catch (\Exception $e) {
                continue;
            }
        }
        
        // Insert nốt phần còn lại
        if (!empty($batchData)) {
            DB::table('albums')->insert($batchData);
            $totalInserted += count($batchData);
        }
        
        return "Đã lưu $totalInserted album vào bảng albums!";
    }
    public function crawlAlbum(Request $request)
    {
        set_time_limit(0); // chạy vô thời hạn
        
        try {
            // Lấy tất cả albums có status = 0
            $albums = Album::where('status', 0)->limit(100000)->get();
            
            if ($albums->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không có album nào cần crawl (status = 0)'
                ]);
            }
            
            $totalAlbums = 0;
            $successAlbums = 0;
            $failedAlbums = 0;
            $totalSongs = 0;
            $totalSaved = 0;
            $totalUpdated = 0;
            $totalErrors = 0;
            
            // Duyệt qua từng album
            foreach ($albums as $album) {
                try {
                    $totalAlbums++;
                    
                    $url = $this->baseUrl . $album ->path;
                    
                    // Bước 1: Lấy HTML
                    $response = $this->client->get($url);
                    $html = $response->getBody()->getContents();
                    
                    // Bước 2: Parse HTML
                    $crawler = new Crawler($html);
                    
                    $saved = 0;
                    $updated = 0;
                    $errors = 0;
                    $total = 0;
                    
                    // Bước 3: Duyệt qua từng bài hát
                    $crawler->filter('ul.list-song li')->each(function (Crawler $node) use (&$saved, &$updated, &$errors, &$total) {
                        try {
                            $total++;
                            
                            // Lấy link từ card-info .title a
                            $link = $node->filter('.card-info .title a')->count() > 0
                            ? $node->filter('.card-info .title a')->attr('href')
                            : null;
                            
                            // Fallback: lấy từ .z-card > a
                            if (empty($link)) {
                                $link = $node->filter('.z-card > a')->count() > 0
                                ? $node->filter('.z-card > a')->attr('href')
                                : null;
                            }
                            
                            // Lấy title
                            $title = $node->filter('.card-info .title a')->count() > 0
                            ? trim($node->filter('.card-info .title a')->text())
                            : null;
                            
                            // Lấy artist - Ghép TẤT CẢ ARTISTS
                            $artists = [];
                            $node->filter('.card-info .artist a')->each(function (Crawler $artistNode) use (&$artists) {
                                $artists[] = trim($artistNode->text());
                            });
                                $artist = !empty($artists) ? implode(', ', $artists) : null;
                                
                                // Tạo full URL
                                if (!empty($link) && strpos($link, 'http') !== 0) {
                                    $link = $this->baseUrl . $link;
                                }
                                
                                // Extract ID MP3 từ link
                                $idmp3 = null;
                                if (!empty($link) && preg_match('/\/([A-Z0-9]+)\.html/i', $link, $matches)) {
                                    $idmp3 = $matches[1];
                                }
                                
                                if (empty($idmp3) || empty($title)) {
                                    $errors++;
                                    return;
                                }
                                
                                // Kiểm tra đã tồn tại chưa
                                $existing = ZcrawlBhMp3::where('idmp3', $idmp3)->first();
                                
                                if ($existing) {
                                } else {
                                    // Tạo mới
                                    ZcrawlBhMp3::create([
                                        'name' => $title,
                                        'artist' => $artist,
                                        'writer' => null,
                                        'link' => $link,
                                        'link_mp3' => null,
                                        'idmp3' => $idmp3,
                                        'status' => 0,
                                    ]);
                                    $saved++;
                                }
                                
                        } catch (\Exception $e) {
                            $errors++;
                            Log::error('Parse item error: ' . $e->getMessage());
                        }
                    });
                        
                        // Cập nhật tổng số
                        $totalSongs += $total;
                        $totalSaved += $saved;
                        $totalUpdated += $updated;
                        $totalErrors += $errors;
                        
                        // Cập nhật status = 1 cho album đã crawl thành công
                        $album->update(['status' => 1]);
                        $successAlbums++;
                        
                } catch (\Exception $e) {
                    $failedAlbums++;
                    Log::error("Crawl album {$album->id} error: " . $e->getMessage());
                }
            }
            
            return response()->json([
                'success' => true,
                'albums' => [
                    'total' => $totalAlbums,
                    'success' => $successAlbums,
                    'failed' => $failedAlbums,
                ],
                'songs' => [
                    'total' => $totalSongs,
                    'saved' => $totalSaved,
                    'updated' => $totalUpdated,
                    'errors' => $totalErrors,
                ],
                'message' => "Đã crawl {$successAlbums}/{$totalAlbums} albums. Lưu {$totalSaved} bài mới, cập nhật {$totalUpdated} bài"
                ]);
            
        } catch (\Exception $e) {
            Log::error('Crawl error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    public function crawlArtist(Request $request)
    {
        
        try {
            $array_album = [
                
            ];
            
            $totalSaved = 0;
            $totalUpdated = 0;
            $totalErrors = 0;
            $totalSongs = 0;
            
            // Foreach qua từng album
            foreach ($array_album as $albumPath) {
                try {
                    // Tạo full URL
                    $url = $this->baseUrl . $albumPath;
                    
                    echo "Đang crawl: {$url}<br>";
                    
                    // Bước 1: Lấy HTML
                    $response = $this->client->get($url);
                    $html = $response->getBody()->getContents();
                    
                    // Bước 2: Parse HTML
                    $crawler = new Crawler($html);
                    
                    $saved = 0;
                    $updated = 0;
                    $errors = 0;
                    $total = 0;
                    
                    // Bước 3: Duyệt qua từng bài hát
                    $crawler->filter('ul.list-song li')->each(function (Crawler $node) use (&$saved, &$updated, &$errors, &$total) {
                        try {
                            $total++;
                            
                            // Lấy link từ card-info .title a
                            $link = $node->filter('.card-info .title a')->count() > 0
                            ? $node->filter('.card-info .title a')->attr('href')
                            : null;
                            
                            // Fallback: lấy từ .z-card > a
                            if (empty($link)) {
                                $link = $node->filter('.z-card > a')->count() > 0
                                ? $node->filter('.z-card > a')->attr('href')
                                : null;
                            }
                            
                            // Lấy title
                            $title = $node->filter('.card-info .title a')->count() > 0
                            ? trim($node->filter('.card-info .title a')->text())
                            : null;
                            
                            // Lấy artist - Ghép TẤT CẢ ARTISTS
                            $artists = [];
                            $node->filter('.card-info .artist a')->each(function (Crawler $artistNode) use (&$artists) {
                                $artists[] = trim($artistNode->text());
                            });
                                $artist = !empty($artists) ? implode(', ', $artists) : null;
                                
                                // Tạo full URL
                                if (!empty($link) && strpos($link, 'http') !== 0) {
                                    $link = $this->baseUrl . $link;
                                }
                                
                                // Extract ID MP3 từ link
                                $idmp3 = null;
                                if (!empty($link) && preg_match('/\/([A-Z0-9]+)\.html/i', $link, $matches)) {
                                    $idmp3 = $matches[1];
                                }
                                
                                if (empty($idmp3) || empty($title)) {
                                    $errors++;
                                    return;
                                }
                                
                                // Kiểm tra đã tồn tại chưa
                                $existing = ZcrawlBhMp3::where('idmp3', $idmp3)->first();
                                
                                if ($existing) {
                                   
                                } else {
                                    echo $idmp3 . "<br>";
                                    // Tạo mới
                                    ZcrawlBhMp3::create([
                                        'name' => $title,
                                        'artist' => $artist,
                                        'writer' => null,
                                        'link' => $link,
                                        'link_mp3' => null,
                                        'idmp3' => $idmp3,
                                        'status' => 0,
                                    ]);
                                    $saved++;
                                }
                                
                        } catch (\Exception $e) {
                            $errors++;
                            Log::error('Parse item error: ' . $e->getMessage());
                        }
                    });
                        
                        // Cộng dồn kết quả
                        $totalSongs += $total;
                        $totalSaved += $saved;
                        $totalUpdated += $updated;
                        $totalErrors += $errors;
                        
                        echo "Album: {$albumPath} - Saved: {$saved}, Updated: {$updated}, Errors: {$errors}<br><br>";
                        
                } catch (\Exception $e) {
                    $totalErrors++;
                    Log::error('Crawl album error [' . $albumPath . ']: ' . $e->getMessage());
                    echo "Lỗi crawl album: {$albumPath}<br>";
                }
            }
            die;
            return response()->json([
                'success' => true,
                'total_albums' => count($array_album),
                'total_songs' => $totalSongs,
                'saved' => $totalSaved,
                'updated' => $totalUpdated,
                'errors' => $totalErrors,
                'message' => "Đã crawl " . count($array_album) . " album. Lưu {$totalSaved} bài mới, cập nhật {$totalUpdated} bài"
                ]);
            
        } catch (\Exception $e) {
            Log::error('Crawl error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    public function crawlAlbumArray(Request $request)
    {
        try {
            $array_album = [
                '/album/2/6BU8UC0W.html',
                '/album/chasing-you-Single/6BU9DA7W.html',
                '/album/Golden-Semi-Classic-4-4/6BU9FD9A.html',
                '/album/Czerny-30-No-1-30/6BUAW0CW.html',
                '/album/default/6BUAAIAA.html',
            ];
            
            $totalSaved = 0;
            $totalUpdated = 0;
            $totalErrors = 0;
            $totalSongs = 0;
            
            // Foreach qua từng album
            foreach ($array_album as $albumPath) {
                try {
                    // Tạo full URL
                    $url = $this->baseUrl . $albumPath;
                    
                    echo "Đang crawl: {$url}<br>";
                    
                    // Bước 1: Lấy HTML
                    $response = $this->client->get($url);
                    $html = $response->getBody()->getContents();
                    
                    // Bước 2: Parse HTML
                    $crawler = new Crawler($html);
                    
                    $saved = 0;
                    $updated = 0;
                    $errors = 0;
                    $total = 0;
                    
                    // Bước 3: Duyệt qua từng bài hát
                    $crawler->filter('ul.list-song li')->each(function (Crawler $node) use (&$saved, &$updated, &$errors, &$total) {
                        try {
                            $total++;
                            
                            // Lấy link từ card-info .title a
                            $link = $node->filter('.card-info .title a')->count() > 0
                            ? $node->filter('.card-info .title a')->attr('href')
                            : null;
                            
                            // Fallback: lấy từ .z-card > a
                            if (empty($link)) {
                                $link = $node->filter('.z-card > a')->count() > 0
                                ? $node->filter('.z-card > a')->attr('href')
                                : null;
                            }
                            
                            // Lấy title
                            $title = $node->filter('.card-info .title a')->count() > 0
                            ? trim($node->filter('.card-info .title a')->text())
                            : null;
                            
                            // Lấy artist - Ghép TẤT CẢ ARTISTS
                            $artists = [];
                            $node->filter('.card-info .artist a')->each(function (Crawler $artistNode) use (&$artists) {
                                $artists[] = trim($artistNode->text());
                            });
                                $artist = !empty($artists) ? implode(', ', $artists) : null;
                                
                                // Tạo full URL
                                if (!empty($link) && strpos($link, 'http') !== 0) {
                                    $link = $this->baseUrl . $link;
                                }
                                
                                // Extract ID MP3 từ link
                                $idmp3 = null;
                                if (!empty($link) && preg_match('/\/([A-Z0-9]+)\.html/i', $link, $matches)) {
                                    $idmp3 = $matches[1];
                                }
                                
                                if (empty($idmp3) || empty($title)) {
                                    $errors++;
                                    return;
                                }
                                
                                // Kiểm tra đã tồn tại chưa
                                $existing = ZcrawlBhMp3::where('idmp3', $idmp3)->first();
                                
                                if ($existing) {
                                    
                                } else {
                                    echo $idmp3 . "<br>";
                                    // Tạo mới
                                    ZcrawlBhMp3::create([
                                        'name' => $title,
                                        'artist' => $artist,
                                        'writer' => null,
                                        'link' => $link,
                                        'link_mp3' => null,
                                        'idmp3' => $idmp3,
                                        'status' => 0,
                                    ]);
                                    $saved++;
                                }
                                
                        } catch (\Exception $e) {
                            $errors++;
                            Log::error('Parse item error: ' . $e->getMessage());
                        }
                    });
                        
                        // Cộng dồn kết quả
                        $totalSongs += $total;
                        $totalSaved += $saved;
                        $totalUpdated += $updated;
                        $totalErrors += $errors;
                        
                        echo "Album: {$albumPath} - Saved: {$saved}, Updated: {$updated}, Errors: {$errors}<br><br>";
                        
                } catch (\Exception $e) {
                    $totalErrors++;
                    Log::error('Crawl album error [' . $albumPath . ']: ' . $e->getMessage());
                    echo "Lỗi crawl album: {$albumPath}<br>";
                }
            }
            die;
            return response()->json([
                'success' => true,
                'total_albums' => count($array_album),
                'total_songs' => $totalSongs,
                'saved' => $totalSaved,
                'updated' => $totalUpdated,
                'errors' => $totalErrors,
                'message' => "Đã crawl " . count($array_album) . " album. Lưu {$totalSaved} bài mới, cập nhật {$totalUpdated} bài"
                ]);
            
        } catch (\Exception $e) {
            Log::error('Crawl error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Crawl link MP3 cho một bài hát
     */
    public function crawlMp3Link(Request $request)
    {
        try {
            $request->validate(['idmp3' => 'required']);
            
            $song = ZcrawlBhMp3::where('idmp3', $request->idmp3)->first();
            
            if (!$song) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy bài hát'
                ], 404);
            }
            
            // Lấy HTML của trang bài hát
            $response = $this->client->get($song->link);
            $html = $response->getBody()->getContents();
            
            // Tìm link MP3 trong HTML
            // Zing thường có pattern: "128":"https://..."
            $mp3Link = null;
            if (preg_match('/"128":"(.*?)"/', $html, $matches)) {
                $mp3Link = str_replace('\/', '/', $matches[1]);
            } elseif (preg_match('/"320":"(.*?)"/', $html, $matches)) {
                $mp3Link = str_replace('\/', '/', $matches[1]);
            }
            
            if ($mp3Link) {
                $song->update(['link_mp3' => $mp3Link]);
                
                return response()->json([
                    'success' => true,
                    'idmp3' => $song->idmp3,
                    'name' => $song->name,
                    'link_mp3' => $mp3Link
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy link MP3'
            ], 404);
            
        } catch (\Exception $e) {
            Log::error('Crawl MP3 error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Crawl hàng loạt link MP3
     */
    public function bulkCrawlMp3(Request $request)
    {
        try {
            $limit = $request->input('limit', 10);
            
            $songs = ZcrawlBhMp3::whereNull('link_mp3')
            ->orWhere('link_mp3', '')
            ->where('status', 0)
            ->limit($limit)
            ->get();
            
            $success = 0;
            $failed = 0;
            
            foreach ($songs as $song) {
                try {
                    // Lấy HTML
                    $response = $this->client->get($song->link);
                    $html = $response->getBody()->getContents();
                    
                    // Tìm link MP3
                    $mp3Link = null;
                    if (preg_match('/"128":"(.*?)"/', $html, $matches)) {
                        $mp3Link = str_replace('\/', '/', $matches[1]);
                    } elseif (preg_match('/"320":"(.*?)"/', $html, $matches)) {
                        $mp3Link = str_replace('\/', '/', $matches[1]);
                    }
                    
                    if ($mp3Link) {
                        $song->update(['link_mp3' => $mp3Link]);
                        $success++;
                    } else {
                        $failed++;
                    }
                    
                    // Delay để tránh bị block
                    sleep(2);
                    
                } catch (\Exception $e) {
                    $failed++;
                    Log::error("Lỗi crawl MP3 cho {$song->idmp3}: " . $e->getMessage());
                }
            }
            
            return response()->json([
                'success' => true,
                'processed' => count($songs),
                'success_count' => $success,
                'failed_count' => $failed,
                'message' => "Thành công: {$success}, Thất bại: {$failed}"
                ]);
            
        } catch (\Exception $e) {
            Log::error('Bulk crawl error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Danh sách bài hát trong database
     */
    public function listSongs(Request $request)
    {
        try {
            $query = ZcrawlBhMp3::query();
            
            // Filter theo status
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }
            
            // Filter chưa có MP3
            if ($request->boolean('no_mp3')) {
                $query->where(function($q) {
                    $q->whereNull('link_mp3')->orWhere('link_mp3', '');
                });
            }
            
            // Filter đã có MP3
            if ($request->boolean('has_mp3')) {
                $query->whereNotNull('link_mp3')->where('link_mp3', '!=', '');
            }
            
            // Tìm kiếm
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('artist', 'like', "%{$search}%")
                    ->orWhere('idmp3', 'like', "%{$search}%");
                });
            }
            
            $songs = $query->orderBy('rank')
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 50));
            
            return response()->json($songs);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Xóa bài hát
     */
    public function deleteSong($idmp3)
    {
        try {
            $song = ZcrawlBhMp3::where('idmp3', $idmp3)->first();
            
            if (!$song) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy bài hát'
                ], 404);
            }
            
            $song->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa bài hát'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Cập nhật thông tin bài hát
     */
    public function updateSong(Request $request, $idmp3)
    {
        try {
            $song = ZcrawlBhMp3::where('idmp3', $idmp3)->first();
            
            if (!$song) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy bài hát'
                ], 404);
            }
            
            $song->update($request->only([
                'name', 'artist', 'writer', 'link', 'link_mp3', 'status', 'thumbnail', 'rank'
            ]));
            
            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật bài hát',
                'data' => $song
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Thống kê
     */
    public function statistics()
    {
        try {
            $total = ZcrawlBhMp3::count();
            $hasMp3 = ZcrawlBhMp3::whereNotNull('link_mp3')->where('link_mp3', '!=', '')->count();
            $noMp3 = $total - $hasMp3;
            $status0 = ZcrawlBhMp3::where('status', 0)->count();
            $status1 = ZcrawlBhMp3::where('status', 1)->count();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'has_mp3' => $hasMp3,
                    'no_mp3' => $noMp3,
                    'status_0' => $status0,
                    'status_1' => $status1,
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
}