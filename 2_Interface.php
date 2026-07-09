<?php

interface LoggerInterface {
    public function log($message);
}

class FileLogger implements LoggerInterface {
    public function log($message) {
        echo "Logging to file: " . $message . "\n";
    }
}

class DatabaseLogger implements LoggerInterface {
    public function log($message) {
        echo "Logging to database: " . $message . "\n";
    }
}

$fileLogger = new FileLogger();
$fileLogger->log("System started.");

$dbLogger = new DatabaseLogger();
$dbLogger->log("User logged in.");
?>