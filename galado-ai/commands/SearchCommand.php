<?php
class SearchCommand {
    public function canHandle($text) {
        return preg_match('/(?:procure|pesquise|buscar|o que é|quem é)/i', $text);
    }
    public function execute($userId, $text) {
        $query = $text;
        return ['type'=>'action','action'=>'search','query'=>$query];
    }
}
