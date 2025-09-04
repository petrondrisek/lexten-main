<?php
namespace Lexten\Service;

class LoggerService
{
    private string|null $logType = null;
    private string|null $logFile = null;

    public function __construct(EnvService $env){
        $input = $env->get("LOG_TYPE");
        $finalType = "file:log.txt";

        if(str_starts_with($input, "file:")) {
            $finalType = $input;
            $this->logFile = str_replace("file:", "", $input);
        }

        $this->logType = $finalType;
    }

    /**
     * Helper function for formatting log messages
     * 
     * @param string $type
     * @param string $message
     * 
     * @return string
     */
    private function format(string $type, string $message): string
    {
        $datetime = date("Y-m-d H:i:s", strtotime("now"));
        $type = strtoupper($type);
        return "[$datetime] $type: $message\n";
    }

    /**
     * Logs a message
     * 
     * @param string $message
     * 
     * @return void
     */
    public function log(string $message): void
    {
        if($this->logType && str_starts_with($this->logType, "file:")){
            
            file_put_contents($this->logFile, $this->format("LOG", $message), FILE_APPEND);
        }
    }

    /**
     * Logs an error
     * 
     * @param string $message
     * 
     * @return void
     */
    public function error(string $message): void
    {
        if($this->logType && str_starts_with($this->logType, "file:")){
            
            file_put_contents($this->logFile, $this->format("ERROR", $message), FILE_APPEND);
        }
    }
}