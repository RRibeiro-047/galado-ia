<?php
use GuzzleHttp\Client;

class OpenAIService {
    protected $key;
    protected $client;
    public function __construct($key) {
        $this->key = $key;
        $this->client = new Client(['base_uri'=>'https://api.openai.com/']);
    }
    public function chat($messages, $maxTokens = 512) {
        $payload = [
            'model' => 'gpt-4o-mini',
            'messages' => $messages,
            'max_tokens' => $maxTokens
        ];
        $res = $this->client->post('v1/chat/completions', [
            'headers'=>[
                'Authorization'=>'Bearer ' . $this->key,
                'Content-Type'=>'application/json'
            ],
            'json'=>$payload
        ]);
        $body = json_decode($res->getBody()->getContents(), true);
        $text = $body['choices'][0]['message']['content'] ?? '';
        return $text;
    }
}
