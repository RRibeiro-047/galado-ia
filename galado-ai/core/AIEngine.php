<?php
class AIEngine {
    protected $openAI;
    protected $logger;
    public function __construct(OpenAIService $openAI, Logger $logger) {
        $this->openAI = $openAI;
        $this->logger = $logger;
    }
    public function ask($messages, $maxTokens = 512) {
        $this->logger->info('AI request', ['messages'=>$messages]);
        $resp = $this->openAI->chat($messages, $maxTokens);
        $this->logger->info('AI response', ['response'=>substr($resp,0,256)]);
        return $resp;
    }
}
