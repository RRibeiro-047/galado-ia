<?php
class OpenWebsiteCommand {
    public function canHandle($text) {
        return preg_match('/abre (?:o )?site|abre (?:a )?página|abre (site|página)/i', $text);
    }
    public function execute($userId, $text) {
        if (preg_match('/(https?:\/\/\S+|www\.\S+)/i', $text, $m)) {
            $url = $m[0];
        } else {
            // tenta extrair domínio simples
            if (preg_match('/abre (?:o )?site (.+)/i', $text, $m2)) {
                $url = 'https://' . trim($m2[1]);
            } else {
                $url = null;
            }
        }
        return ['type'=>'action','action'=>'open_url','url'=>$url];
    }
}
