<?php

return [
    'llm_url' => env('LLM_API_URL'),
    'llm_key' => env('LLM_API_KEY'),
    'llm_model' => env('LLM_MODEL'),
    'blockchain_rpc' => env('BLOCKCHAIN_RPC_URL', 'http://127.0.0.1:8545'),
    'blockchain_contract' => env('BLOCKCHAIN_CONTRACT'),
    'frontend_url' => env('FRONTEND_URL', 'http://localhost:3000'),
];
