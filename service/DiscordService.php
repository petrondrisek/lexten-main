<?php
namespace Lexten\Service;

class DiscordService {
    public function __construct(
        private EnvService $envService
    ){}

    private function readJSON(string $url): object {
        return json_decode(file_get_contents($url));
    }

    public function countServerOnline(): int {
        return count($this->readJSON($this->envService->get("DISCORD_SERVER_URL"))->members);
    }

    public function apiRequest(string $url, array $postData = [], array $headers = []): array 
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

        if(!empty($postData)) {
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        }

        $headers[] = 'Accept: application/json';
        $headers[] = 'Authorization: Bearer ' . $_SESSION['discord_access_token'];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);
        curl_close($ch);
        
        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : [];
    }
}