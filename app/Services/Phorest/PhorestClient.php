<?php

namespace App\Services\Phorest;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class PhorestClient
{
    protected $http;
    protected $config;

    public function __construct(array $config = null)
    {
        $this->config = $config ?: $this->resolveConfig();
        $this->http = new Client([
            'base_uri' => rtrim($this->config['base_url'] ?? '', '/') . '/',
            'timeout' => 20,
            'http_errors' => false,
            'auth' => [
                $this->config['username'] ?? '',
                $this->config['password'] ?? '',
            ],
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    protected function resolveConfig()
    {
        $config = config('phorest', []);
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('phorest_settings')) {
                $row = \App\Models\Model\SuperAdmin\Phorest\PhorestSetting::first();
                if ($row) {
                    $config['enabled'] = (bool) $row->enabled;
                    $config['base_url'] = $row->base_url ?: ($config['base_url'] ?? '');
                    $config['business_id'] = $row->business_id ?: ($config['business_id'] ?? '');
                    $config['branch_id'] = $row->branch_id ?: ($config['branch_id'] ?? '');
                    $config['username'] = $row->username ?: ($config['username'] ?? '');
                    $config['password'] = $row->password ?: ($config['password'] ?? '');
                    $config['fail_open'] = (bool) $row->fail_open;
                }
            }
        } catch (\Exception $e) {
            // fall back to env config
        }
        return $config;
    }

    public function enabled()
    {
        return !empty($this->config['enabled'])
            && !empty($this->config['business_id'])
            && !empty($this->config['branch_id'])
            && !empty($this->config['username'])
            && !empty($this->config['password']);
    }

    public function get($path, array $query = [])
    {
        return $this->request('GET', $path, ['query' => $query]);
    }

    public function post($path, array $body = [], array $query = [])
    {
        return $this->request('POST', $path, ['json' => $body, 'query' => $query]);
    }

    public function put($path, array $body = [], array $query = [])
    {
        return $this->request('PUT', $path, ['json' => $body, 'query' => $query]);
    }

    protected function request($method, $path, array $options = [])
    {
        $path = ltrim($path, '/');
        $response = $this->http->request($method, $path, $options);
        $status = $response->getStatusCode();
        $raw = (string) $response->getBody();
        $json = json_decode($raw, true);

        $result = [
            'ok' => $status >= 200 && $status < 300,
            'status' => $status,
            'body' => $json !== null ? $json : $raw,
            'raw' => $raw,
        ];

        if (!$result['ok']) {
            Log::warning('Phorest API error', ['method' => $method, 'path' => $path, 'status' => $status, 'body' => $result['body']]);
        }

        return $result;
    }

    public function businessId() { return $this->config['business_id'] ?? ''; }
    public function branchId() { return $this->config['branch_id'] ?? ''; }
    public function config() { return $this->config; }
}
