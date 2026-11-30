<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PingController
{
#[Route('/ping', name: 'app_ping')]
public function ping(): Response
{
    return new Response('<h1>Pong !</h1><p>Il est ' . date('H:i:s') . '</p>');
}
}
