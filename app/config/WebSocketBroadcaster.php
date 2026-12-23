<?php

namespace Config;

class WebSocketBroadcaster
{
    public static function notify(string $event, array $data = []): void
    {
        $payload = json_encode(['event' => $event, 'data' => $data]);
        $sock = @fsockopen('127.0.0.1', 8080, $errno, $errstr, 1.0);
        if (!$sock) {
            return;
        }

        $key = base64_encode(random_bytes(16));
        fwrite($sock,
            "GET / HTTP/1.1\r\n" .
            "Host: 127.0.0.1:8080\r\n" .
            "Upgrade: websocket\r\n" .
            "Connection: Upgrade\r\n" .
            "Sec-WebSocket-Key: $key\r\n" .
            "Sec-WebSocket-Version: 13\r\n\r\n"
        );

        $header = '';
        while (!feof($sock)) {
            $line = fgets($sock, 512);
            if ($line === false || $line === "\r\n") break;
            $header .= $line;
        }

        if (stripos($header, '101 Switching Protocols') !== false) {
            $mask = random_bytes(4);
            $len = strlen($payload);
            $masked = '';
            for ($i = 0; $i < $len; $i++) {
                $masked .= $payload[$i] ^ $mask[$i % 4];
            }
            $frame = chr(0x81);
            if ($len <= 125) {
                $frame .= chr(0x80 | $len);
            } elseif ($len <= 65535) {
                $frame .= chr(0x80 | 126) . pack('n', $len);
            } else {
                $frame .= chr(0x80 | 127) . pack('J', $len);
            }
            fwrite($sock, $frame . $mask . $masked);
        }

        fflush($sock);
        fclose($sock);
    }
}