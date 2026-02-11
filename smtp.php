<?php
/**
 * Minimal SMTP client for Gmail (STARTTLS, no Composer required).
 */
class SmtpMailer {
    private $host;
    private $port;
    private $user;
    private $pass;
    private $socket;

    public function __construct(string $host, int $port, string $user, string $pass) {
        $this->host = $host;
        $this->port = $port;
        $this->user = $user;
        $this->pass = $pass;
    }

    private function read(): string {
        $s = '';
        while ($line = fgets($this->socket)) {
            $s .= $line;
            if (strlen($line) >= 4 && $line[3] === ' ') break;
        }
        return $s;
    }

    private function cmd(string $line): string {
        fwrite($this->socket, $line . "\r\n");
        return $this->read();
    }

    public function send(string $fromEmail, string $fromName, string $toEmail, string $toName, string $subject, string $body): bool {
        $this->socket = @stream_socket_client(
            "tcp://{$this->host}:{$this->port}",
            $errno, $errstr, 15
        );
        if (!$this->socket) return false;

        stream_set_timeout($this->socket, 15);
        $this->read();
        $this->cmd("EHLO " . $this->host");
        $r = $this->cmd("STARTTLS");
        if (strpos($r, '220') === false) {
            fclose($this->socket);
            return false;
        }
        if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            fclose($this->socket);
            return false;
        }
        $this->cmd("EHLO " . $this->host");
        $this->cmd("AUTH LOGIN");
        $this->cmd(base64_encode($this->user));
        $auth = $this->cmd(base64_encode($this->pass));
        if (strpos($auth, '235') === false) {
            fclose($this->socket);
            return false;
        }
        $from = $fromName ? "\"{$fromName}\" <{$fromEmail}>" : $fromEmail;
        $to = $toName ? "\"{$toName}\" <{$toEmail}>" : $toEmail;
        $this->cmd("MAIL FROM:<{$fromEmail}>");
        $this->cmd("RCPT TO:<{$toEmail}>");
        $this->cmd("DATA");
        $headers = "From: {$from}\r\nTo: {$to}\r\nSubject: {$subject}\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\n";
        fwrite($this->socket, $headers . $body . "\r\n.\r\n");
        $data = $this->read();
        $this->cmd("QUIT");
        fclose($this->socket);
        return strpos($data, '250') !== false;
    }
}
