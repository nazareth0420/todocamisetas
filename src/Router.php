<?php

require_once __DIR__ . '/core/Response.php';

class Router {

    public static function resolve($method, $uri) {

        // =========================
        // CAMISETAS
        // =========================

        if ($method === 'GET' && $uri === '/camisetas') {
            CamisetaController::index();
            return;
        }

        if ($method === 'POST' && $uri === '/camisetas') {
            CamisetaController::store();
            return;
        }

        if ($method === 'PUT' && preg_match('/^\/camisetas\/(\d+)$/', $uri, $matches)) {
            CamisetaController::update($matches[1]);
            return;
        }

        if ($method === 'DELETE' && preg_match('/^\/camisetas\/(\d+)$/', $uri, $matches)) {
            CamisetaController::destroy($matches[1]);
            return;
        }

        // =========================
        // CLIENTES
        // =========================

        if ($method === 'GET' && $uri === '/clientes') {
            ClienteController::index();
            return;
        }

        if ($method === 'POST' && $uri === '/clientes') {
            ClienteController::store();
            return;
        }

        if ($method === 'PUT' && preg_match('/^\/clientes\/(\d+)$/', $uri, $matches)) {
            ClienteController::update($matches[1]);
            return;
        }

        if ($method === 'DELETE' && preg_match('/^\/clientes\/(\d+)$/', $uri, $matches)) {
            ClienteController::destroy($matches[1]);
            return;
        }

        // =========================
        // TALLAS
        // =========================

        if ($method === 'GET' && $uri === '/tallas') {
            TallaController::index();
            return;
        }

        if ($method === 'POST' && $uri === '/tallas') {
            TallaController::store();
            return;
        }

        if ($method === 'PUT' && preg_match('/^\/tallas\/(\d+)$/', $uri, $matches)) {
            TallaController::update($matches[1]);
            return;
        }

        if ($method === 'DELETE' && preg_match('/^\/tallas\/(\d+)$/', $uri, $matches)) {
            TallaController::destroy($matches[1]);
            return;
        }

        // =========================
        // PRECIO DINÁMICO
        // =========================

        if ($method === 'GET' && preg_match('/\/precio\/(\d+)\/(\d+)/', $uri, $matches)) {
            CamisetaController::precioFinal($matches[1], $matches[2]);
            return;
        }

        Response::json([
            "error" => "Ruta no encontrada"
        ], 404);
    }
}