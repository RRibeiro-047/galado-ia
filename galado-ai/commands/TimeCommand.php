<?php
class TimeCommand {
    public function canHandle($text) {
        return preg_match('/(hora|que horas)/i', $text);
    }
    public function execute($userId, $text) {
        return ['type'=>'speech','message'=>date('H:i')];
    }
}
