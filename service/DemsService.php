<?php
namespace Lexten\Service;

use Lexten\Service\FTPService;

class DemsService {
    public function __construct(
        private FTPService $ftpService
    ) {}

    /**
     * Get list of dems
     * 
     * @return array
     */
    public function getDems(): array 
    {
        // Faking, FTP is down.
        return [
            ["map" => "default", "live" => true, "file" => "file1", "size" => 0, "modified" => 0],
            ["map" => "default", "live" => false, "file" => "file2", "size" => 112445, "modified" => 1754871309],
            ["map" => "default", "live" => false, "file" => "file3", "size" => 224455, "modified" => 1681164908],
            ["map" => "default", "live" => false, "file" => "file4", "size" => 668688, "modified" => 0],
        ];
        // ========

        $dems = $this->ftpService->listFiles("FTPDEMA");

        $files = [];
        foreach(array_reverse($dems) as $key => $dem) {
            $filename = explode("_CZ", $dem["file"]);

            if(!str_ends_with(implode("",$filename), ".dem.gz") && !str_ends_with(implode("", $filename), ".dem"))
                continue;

            $map = explode("-", rtrim($filename[0], '-'))[4];

            if(!empty($map) && $dem["size"] > 2000000 && $dem["modified"] > (strtotime("now") - 432000))
            {
                $live = false;
                if(str_ends_with($dem, ".dem")) $live = true;
                
                $files[] = ["map" => $map, "live" => $live, "demo" => $dem, "size" => $dem["size"], "modified" => $dem["modified"]];
            }
        }

        return $files;
    }
}