<?php

declare(strict_types=1);

namespace App\Core;

class Logger
{
    public static function registrar(
        string $nivel,
        string $mensagem,
        array $contexto = []
    ): void {
        $pasta = dirname(__DIR__, 2) . '/logs';

        if (!is_dir($pasta)) {
            mkdir($pasta, 0775, true);
        }

        $registro = [
            'data' => date('Y-m-d H:i:s'),
            'nivel' => $nivel,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'CLI',
            'mensagem' => $mensagem,
            'contexto' => $contexto
        ];

        $linha = json_encode(
            $registro,
            JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
        );

        if ($linha === false) {
            return;
        }

        file_put_contents(
            $pasta . '/app.log',
            $linha . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );
    }
}