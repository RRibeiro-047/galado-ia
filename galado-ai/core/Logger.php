<?php
class Logger {
    protected $logPath;
    public function __construct($logPath) {
        $this->logPath = $logPath;
    }
    public function info($msg, $context = []) {
        $this->write('info', $msg, $context);
    }
    public function error($msg, $context = []) {
        $this->write('error', $msg, $context);
    }
    protected function write($level, $msg, $context = []) {
        $line = sprintf("[%s] %s: %s %s\n", date('c'), strtoupper($level), $msg, json_encode($context));
        file_put_contents(__DIR__ . '/../storage/logs/system.log', $line, FILE_APPEND);
    }
}
