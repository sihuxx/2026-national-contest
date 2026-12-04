<?php
// [deploy 브랜치 전용] 원본 db.php 에서 접속 정보만 환경변수로 바꾼 버전
class db{
    static $db = null;

    static function connect()
    {
        if (self::$db) return self::$db;
        $host = getenv("DB_HOST") ?: "localhost";
        $port = getenv("DB_PORT") ?: "3306";
        $name = getenv("DB_NAME") ?: "129_C";
        $user = getenv("DB_USER") ?: "root";
        $pass = getenv("DB_PASS") ?: "";
        $opt = [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // 로컬 XAMPP(my.ini)와 같은 sql_mode → TiDB(strict)에서도 로컬과 동일하게 동작
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET SESSION sql_mode = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION'",
        ];
        if (getenv("DB_SSL")) {
            $ca = getenv("DB_SSL_CA_FILE");
            $opt[PDO::MYSQL_ATTR_SSL_CA] = ($ca && is_file($ca)) ? $ca : "/etc/ssl/certs/ca-certificates.crt";
            $opt[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = (bool)($ca && is_file($ca));
        }
        return self::$db = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, $opt);
    }

    static function __callStatic($name, $args)
    {
        $db = self::connect();
        return match($name) {
            "exec"=>$db->exec($args[0]),
            "fetch"=>$db->query($args[0])->fetch(),
            "fetchAll"=>$db->query($args[0])->fetchAll(),
        };
    }
}
