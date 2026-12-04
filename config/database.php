<?php
/**
 * Clase de conexión a la base de datos usando PDO.
 * Detecta automáticamente si corre en local (XAMPP) o en el servidor remoto (InfinityFree).
 */
class Database
{
    // ---- Credenciales LOCALES (XAMPP / WAMP) ----
    private string $localHost = 'localhost';
    private string $localDbname = 'dblibreria';
    private string $localUser = 'pooluser';
    private string $localPass = 'pool1234';
    // ---- Credenciales REMOTAS (InfinityFree) ----
    // Edita estos valores directamente en el servidor (Online File Manager),
    // así tu contraseña real nunca llega a GitHub.
    private string $remoteHost = 'sqlXXX.infinityfree.com';
    private string $remoteDbname = 'if0_XXXXXXXX_dblibreria';
    private string $remoteUser = 'if0_XXXXXXXX';
    private string $remotePass = 'TU_CONTRASEÑA_REMOTA';

    private ?PDO $conn = null;

    private function esLocal(): bool
    {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return str_starts_with($host, 'localhost') || str_starts_with($host, '127.0.0.1');
    }

    public function getConnection(): PDO
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        $local = $this->esLocal();
        $host   = $local ? $this->localHost : $this->remoteHost;
        $dbname = $local ? $this->localDbname : $this->remoteDbname;
        $user   = $local ? $this->localUser : $this->remoteUser;
        $pass   = $local ? $this->localPass : $this->remotePass;

        try {
            $this->conn = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            error_log('Error de conexión: ' . $e->getMessage());
            http_response_code(500);
            die('<h3>No se pudo conectar a la base de datos.</h3>'
              . '<p>Revisa las credenciales en <code>config/database.php</code> '
              . 'y que la base de datos esté importada.</p>');
        }
        return $this->conn;
    }
}
