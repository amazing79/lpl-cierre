<?php 

namespace App\Controllers;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class Error404Controller{

    public function index():Response
    {
        ob_start();
        require_once dirname(dirname(__DIR__)) ."/404.php";

        $content = ob_get_clean();
        $stream = Utils::streamFor($content);
        $response = new Response();
        $response = $response->withStatus(418)
                        ->withHeader("X-Powered-By", "PHP")
                    ->withBody($stream);
        return $response;
    }

}