<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\jeuModel;
use App\utils\ViewRenderer;

class JeuController
{
    private jeuModel $model;
    private ViewRenderer $renderer;

    public function __construct(jeuModel $model, ViewRenderer $renderer)
    {
        $this->model = $model;
        $this->renderer = $renderer;
    }

    public function index(): string
    {
        return $this->renderer->render('home');
    }
}
