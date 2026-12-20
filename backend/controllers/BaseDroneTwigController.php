<?php

class BaseDroneTwigController extends TwigBaseController {
    public function getContext(): array
    {
        $context = parent::getContext();

        $query = $this->pdo->query("SELECT * FROM drone_types ORDER BY name");
        $types = $query->fetchAll();
        $context['types'] = $types;

        return $context;
    }
}