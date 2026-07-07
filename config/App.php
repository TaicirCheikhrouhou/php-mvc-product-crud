<?php
class App {
    public static function getDbConfig() {
        return require __DIR__ . '/database.php';
    }
}
?>