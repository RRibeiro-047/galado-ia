<?php
class DateCommand {
    public function canHandle($text) {
        return preg_match('/(data|que dia)/i', $text);
    }
    public function execute($userId, $text) {
        return ['type'=>'speech','message'=>date('Y-m-d')];
    }
}
