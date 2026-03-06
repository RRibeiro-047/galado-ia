<?php
class CommandRouter {
    protected $commands = [];
    public function register($command) {
        $this->commands[] = $command;
    }
    public function route($userId, $text) {
        foreach ($this->commands as $c) {
            if ($c->canHandle($text)) {
                return $c->execute($userId, $text);
            }
        }
        return null;
    }
}
