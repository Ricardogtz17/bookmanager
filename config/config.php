<?php

define('BASE_URL', '/bookmanager');

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}