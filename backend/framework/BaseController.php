<?php

abstract class BaseController {
    public PDO $pdo; // added a field

    public function setPDO(PDO $pdo) { // and a setter for it
        $this->pdo = $pdo;
    }
    // leave the rest untouched
    public function getContext(): array {
        return [];
    }

    abstract public function get();
}