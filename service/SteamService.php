<?php
namespace Lexten\Service;

class SteamService {
    public function __construct(
        private EnvService $envService
    ){}

    /**
     * Get user info by steamid
     * 
     * @param mixed $steamid
     * 
     * @return ?array
     */
    public function getUserInfo(mixed $steamid): ?array
    {
        $key = $this->envService->get('STEAM_API_KEY');
        $url = "https://api.steampowered.com/ISteamUser/GetPlayerSummaries/v0002/?key={$key}&steamids={$steamid}";
        
        $users = json_decode(file_get_contents($url), true);

        return $users['response']['players'][0] ?? null;
    }

    /**
     * Read xml file from url
     * 
     * @param string $url
     * 
     * @return \SimpleXMLElement
     */
    private function readXML(string $url): \SimpleXMLElement 
    {
        $xml_file = $url;
		$xml = file_get_contents($xml_file);
		$xml = preg_replace('~\s*(<([^-->]*)>[^<]*<!--\2-->|<[^>]*>)\s*~',"$1",$xml);
		$xml = simplexml_load_string(
            mb_convert_encoding($xml, 'UTF-8', 'ISO-8859-1'),
            'SimpleXMLElement', 
            LIBXML_NOCDATA
        );
		
        return $xml;
    }

    /**
     * Get group member count
     * 
     * @return int
     */
    public function countGroupMembers(): int 
    {
        return (int) $this->readXML($this->envService->get("STEAM_GROUP_URL"))->groupDetails->memberCount;
    }
}