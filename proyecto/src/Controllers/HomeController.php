<?php 

namespace App\Controllers;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class HomeController{

    public function index():Response
    {
        ob_start();
        require_once dirname(dirname(__DIR__)) ."/Home.php";

        $content = ob_get_clean();
        $stream = Utils::streamFor($content);
        $response = new Response();
        $response = $response->withStatus(418)
                    ->withHeader("X-Powered-By", "PHP")
                    ->withBody($stream);
        return $response;
    }
}