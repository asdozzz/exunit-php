<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET'])]
    public function index(): Response
    {
        $html = <<<'HTML'
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo API</title>
    <style>
        :root { color-scheme: dark; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Inter, system-ui, Arial, sans-serif;
            background: radial-gradient(circle at top, #1f2937, #0b1020 60%);
            color: #e5e7eb;
        }
        main {
            width: min(720px, 92vw);
            padding: 2.5rem;
            border: 1px solid #2b3548;
            border-radius: 18px;
            background: rgba(17, 24, 39, 0.75);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
        }
        h1 { margin: 0 0 .4rem; font-size: 2rem; }
        p.lead { margin: 0 0 1.6rem; color: #9ca3af; }
        .links { display: grid; gap: .75rem; }
        a.card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.2rem;
            border: 1px solid #374151;
            border-radius: 12px;
            color: inherit;
            text-decoration: none;
            transition: border-color .2s, transform .2s, background .2s;
        }
        a.card:hover { border-color: #60a5fa; background: rgba(96, 165, 250, .08); transform: translateY(-1px); }
        a.card strong { font-size: 1rem; }
        a.card span { color: #9ca3af; font-size: .9rem; }
        .method { display: inline-block; padding: .15rem .45rem; margin-right: .4rem; border-radius: 6px; font-size: .72rem; font-weight: 700; background: #1f6feb; color: #fff; }
        footer { margin-top: 1.6rem; color: #6b7280; font-size: .8rem; }
    </style>
</head>
<body>
<main>
    <h1>Todo API</h1>
    <p class="lead">Бэкенд todo-list на Symfony + PostgreSQL. Ниже — документация и живой API.</p>
    <div class="links">
        <a class="card" href="/api/docs">
            <strong>Swagger UI</strong>
            <span>Интерактивная OpenAPI-спецификация →</span>
        </a>
        <a class="card" href="/api/openapi.yaml">
            <strong>OpenAPI 3.0 (YAML)</strong>
            <span>Исходный файл спецификации →</span>
        </a>
        <a class="card" href="/api/todos">
            <strong><span class="method">GET</span>/api/todos</strong>
            <span>Список задач в JSON →</span>
        </a>
    </div>
    <footer>OpenAPI 3.0.3 · /api/todos</footer>
</main>
</body>
</html>
HTML;

        return new Response($html, Response::HTTP_OK, ['Content-Type' => 'text/html; charset=UTF-8']);
    }
}
