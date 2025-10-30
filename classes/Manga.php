<?php
class Manga {
    private $apiUrl = 'https://api.mangadex.org';
    
    public function searchManga($query, $limit = 20) {
        $url = $this->apiUrl . "/manga?title=" . urlencode($query) . "&limit=" . $limit . "&includes[]=cover_art";
        $response = $this->makeRequest($url);
        return json_decode($response, true);
    }
    
    public function getManga($mangaId) {
        $url = $this->apiUrl . "/manga/" . $mangaId . "?includes[]=cover_art";
        $response = $this->makeRequest($url);
        return json_decode($response, true);
    }
    
    public function getChapters($mangaId, $limit = 100) {
        $url = $this->apiUrl . "/manga/" . $mangaId . "/feed?limit=" . $limit . "&translatedLanguage[]=en&order[chapter]=asc";
        $response = $this->makeRequest($url);
        return json_decode($response, true);
    }
    
    public function getChapter($chapterId) {
        $url = $this->apiUrl . "/at-home/server/" . $chapterId;
        $response = $this->makeRequest($url);
        return json_decode($response, true);
    }
    
    public function getPopularManga($limit = 20) {
        $url = $this->apiUrl . "/manga?limit=" . $limit . "&order[followedCount]=desc&includes[]=cover_art";
        $response = $this->makeRequest($url);
        return json_decode($response, true);
    }
    
    public function getLatestUpdates($limit = 20) {
        $url = $this->apiUrl . "/manga?limit=" . $limit . "&order[latestUploadedChapter]=desc&includes[]=cover_art";
        $response = $this->makeRequest($url);
        return json_decode($response, true);
    }
    
    // Função auxiliar para obter a URL da capa
    public function getCoverUrl($mangaData) {
        if (!isset($mangaData['relationships'])) {
            return $this->getDefaultCover();
        }
        
        foreach ($mangaData['relationships'] as $rel) {
            if ($rel['type'] === 'cover_art') {
                $fileName = $rel['attributes']['fileName'];
                $mangaId = $mangaData['id'];
                return "https://uploads.mangadex.org/covers/{$mangaId}/{$fileName}.256.jpg";
            }
        }
        
        return $this->getDefaultCover();
    }
    
    private function getDefaultCover() {
        return 'assets/images/default-cover.jpg';
    }
    
    private function makeRequest($url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_USERAGENT, 'ManhwaHub/1.0');
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_error($ch)) {
            error_log('Erro cURL MangaDex: ' . curl_error($ch));
            curl_close($ch);
            return json_encode(['data' => []]);
        }
        
        curl_close($ch);
        
        if ($httpCode !== 200) {
            error_log('Erro API MangaDex: HTTP ' . $httpCode . ' - URL: ' . $url);
            return json_encode(['data' => []]);
        }
        
        return $response;
    }
    
    // Método para obter dados de teste
    public function getTestManga() {
        return [
            [
                'id' => 'f9c33607-3b9c-4b5a-8b5a-5e9b9c3b9c3b',
                'attributes' => [
                    'title' => ['en' => 'Solo Leveling'],
                    'description' => ['en' => '10 years ago, after the Gate that connected the real world with the monster world opened, some of the ordinary, everyday people received the power to hunt monsters within the Gate.'],
                    'status' => 'completed'
                ],
                'relationships' => [
                    [
                        'type' => 'cover_art',
                        'attributes' => ['fileName' => 'solo_leveling_cover']
                    ]
                ]
            ],
            [
                'id' => 'a1b2c3d4-1234-5678-9abc-def123456789',
                'attributes' => [
                    'title' => ['en' => 'The Beginning After The End'],
                    'description' => ['en' => 'King Grey has unmatched strength, wealth, and prestige in a world where martial arts rule. But after reincarnating into a new body, he must start over again.'],
                    'status' => 'ongoing'
                ],
                'relationships' => [
                    [
                        'type' => 'cover_art',
                        'attributes' => ['fileName' => 'beginning_after_end_cover']
                    ]
                ]
            ],
            [
                'id' => 'b2c3d4e5-2345-6789-0abc-def234567890',
                'attributes' => [
                    'title' => ['en' => 'Tower of God'],
                    'description' => ['en' => 'Twenty-Fifth Bam, a boy who had only known a dark cave, a woman, and nothing else his entire life, finally sees the light when that woman leaves him.'],
                    'status' => 'ongoing'
                ],
                'relationships' => [
                    [
                        'type' => 'cover_art',
                        'attributes' => ['fileName' => 'tower_of_god_cover']
                    ]
                ]
            ]
        ];
    }
}
?>