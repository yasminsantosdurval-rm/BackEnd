<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use RuntimeException;

class ConexaoBanco
{
    private static ?PDO $conexao = null;

    public static function conectar(): PDO
    {
        if (self::$conexao === null) {
            $arquivo = dirname(__DIR__, 2)
                . '/config/database.ini';

            if (!file_exists($arquivo)) {
                throw new RuntimeException(
                    'Arquivo de configuração não encontrado.'
                );
            }

            $config = parse_ini_file($arquivo);

            if ($config === false) {
                throw new RuntimeException(
                    'Não foi possível ler a configuração do banco.'
                );
            }

            $dsn = "pgsql:host={$config['host']};"
                . "port={$config['port']};"
                . "dbname={$config['dbname']}";

            self::$conexao = new PDO(
                $dsn,
                $config['user'],
                $config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }

        return self::$conexao;
    }
}