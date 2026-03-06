<?php
class ContextManager {
    protected $memory;
    public function __construct(MemoryManager $memory) {
        $this->memory = $memory;
    }
    public function buildContext($userId, $maxMessages = 10) {
        $messages = $this->memory->getRecent($userId, $maxMessages);
        $context = [];
        foreach ($messages as $m) {
            $context[] = ['role'=>$m['role'],'content'=>$m['message']];
        }
        return $context;
    }
}
