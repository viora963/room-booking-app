<?php
/**
 * Response — Helper de réponses JSON pour les endpoints AJAX
 */
class Response
{
    public static function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function success(string $message, array $extra = []): void
    {
        self::json(array_merge([
            'success' => true,
            'message' => $message
        ], $extra));
    }

    public static function error(string $message, int $code = 400, array $extra = []): void
    {
        self::json(array_merge([
            'success' => false,
            'message' => $message
        ], $extra), $code);
    }
}
