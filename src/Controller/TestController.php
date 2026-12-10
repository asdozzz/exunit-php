<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class TestController extends AbstractController
{
    public function __construct(private string $appTitle)
    {
    }

    #[Route('/test', name: 'index')]
    function test()
    {
        die("<pre>" . print_r('test222339998886666 '.$this->appTitle, true) . "</pre>");
    }

    #[Route('/hello', name: 'hello')]
    function hello(): Response
    {
        return new Response(bin2hex(random_bytes(8)));
    }
}
