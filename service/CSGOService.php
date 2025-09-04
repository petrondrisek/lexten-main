<?php
namespace Lexten\Service;

require('script/csgo_status/engine/AbstractEngine.class.php');
require('script/csgo_status/engine/SourceEngine.class.php');
require('script/csgo_status/CSGO.class.php');

use Cycle\ORM\ORM;
use phpRcon\games\CSGO;
use Lexten\Model\Mapdata;
use Lexten\Repository\MapdataRepository;

class CSGOService extends Service {
    public function __construct(
        ORM $orm,
        private EnvService $envService,
        private MapdataRepository $mapdataRepository
    ) {
        parent::__construct($orm);
    }

    /**
     * Get current map state, score for CT and T by database record.
     * 
     * @return array
     */
    public function getCurrentInfo(): array 
    {
        $server = $this->envService->getCollection("CSGO");
        
        try {
            throw new \Exception("Server is off");

            $status = new CSGO($server["CSGO"]["IP"], $server["CSGO"]["PORT"]);
            [$CTWins, $TWins] = $this->mapdataRepository->getCurrentMapState($status->getCurrentMap());

            $result = [
                "ip" => $server["CSGO"]["IP"] . ":" . $server["CSGO"]["PORT"],
                "activity" => $status->getCurrentPlayerCount() . '/' . $status->getMaxPlayers(),
                "map" => $status->getCurrentMap(),
                "players" => $status->getPlayers(),
                "CTWins" => $CTWins, 
                "TWins" => $TWins,
            ];
        } catch (\Exception $e) {
            $result = [
                "ip" => $server["CSGO"]["IP"] . ":" . $server["CSGO"]["PORT"],
                "activity" => "0/32",
                "map" => "default",
                "players" => [],
                "CTWins" => 15, 
                "TWins" => 12
            ];
        }

        return $result;
    }
}