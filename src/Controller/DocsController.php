<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api', name: 'api_docs_')]
final class DocsController extends AbstractController
{
    #[Route('/openapi.yaml', name: 'spec', methods: ['GET'])]
    public function spec(): Response
    {
        $path = $this->getParameter('kernel.project_dir').'/openapi.yaml';

        if (!is_file($path)) {
            return new Response('OpenAPI spec not found', Response::HTTP_NOT_FOUND);
        }

        return new Response(
            (string) file_get_contents($path),
            Response::HTTP_OK,
            ['Content-Type' => 'application/yaml; charset=UTF-8']
        );
    }

    #[Route('/docs', name: 'ui', methods: ['GET'])]
    public function ui(): Response
    {
        $html = <<<'HTML'
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo API — Swagger UI</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
    <style>
        html { box-sizing: border-box; overflow-y: scroll; }
        *, *:before, *:after { box-sizing: inherit; }
        body { margin: 0; background: #fafafa; }
        .topbar { display: none; }
    </style>
</head>
<body>
<div id="swagger-ui"></div>
<script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
<script>
    window.ui = SwaggerUIBundle({
        url: '/api/openapi.yaml',
        dom_id: '#swagger-ui',
        deepLinking: true,
        presets: [SwaggerUIBundle.presets.apis],
        layout: 'BaseLayout',
    });
</script>
</body>
</html>
HTML;

        return new Response($html, Response::HTTP_OK, ['Content-Type' => 'text/html; charset=UTF-8']);
    }
}
