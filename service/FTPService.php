<?php
namespace Lexten\Service;

class FTPService
{
    public function __construct(
        private EnvService $env
    ){}

    /**
     * List files from FTP server
     * 
     * @param string $serverLabel
     * 
     * @return array: list of files
     */
    public function listFiles(string $serverLabel): array
    {
        $login = $this->env->getCollection($serverLabel);

        if(!count($login))
            return [];

        $conn = ftp_connect($login[$serverLabel]['HOST'], 21);
        $ftpLogin = ftp_login($conn, $login[$serverLabel]['USER'], $login[$serverLabel]['PASSWORD']);

        $mode = ftp_pasv($conn, TRUE);

        if ((!$conn) || (!$ftpLogin) || (!$mode))
			return [];

        $files = [];

        foreach(ftp_nlist($conn, "/") as $file) {
            $files[] = [
                "file" => $file, 
                "modified" => ftp_mdtm($conn, $file), 
                "size" => ftp_size($conn, $dem)
            ];
        };

        ftp_close($conn);

        return $files;
    }
}