<?php
namespace Lexten\Service;

class EnvService
{
    public function __construct(){
        $dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ . "/../");
        $dotenv->load();
    }

    /**
     * Get env variable by key.
     * 
     * keys are defined in .env in root directory
     * 
     * @param string $key
     * 
     * @return string
     * @throws Exception: Env variable not found
     */
    public function get(string $key): string {
        if(!isset($_ENV[$key]))
            throw new \Exception("EnvService - Env variable '$key' not found.");

        return $_ENV[$key];
    }

    /**
     * Get collection of env variables (f.e. DB1_HOST, DB2_HOST, DB3_HOST, when startPrefix is 'DB')
     * or all DB1_... like DB1_HOST, DB1_PASSWORD, DB1_DATABASE, etc. by using 'DB1' as startPrefix.
     * 
     * keys are defined in .env in root directory
     * 
     * @param string $startPrefix
     * 
     * @return array
     */
    public function getCollection(string $startPrefix): array {
        $collection = [];

        foreach($_ENV as $key => $value) {
            if(str_starts_with($key, $startPrefix)){
                [$prefix, $value] = explode("_", $key);
                
                if(!isset($collection[$prefix]))
                    $collection[$prefix] = [];

                $collection[$prefix][$value] = $_ENV[$key];
            }
        }

        return $collection;
    }
}