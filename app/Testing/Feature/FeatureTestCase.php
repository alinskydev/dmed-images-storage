<?php

namespace App\Testing\Feature;

use App\Testing\CreatesApplicationTrait;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Testing\TestResponse;

class FeatureTestCase extends BaseTestCase
{
    use CreatesApplicationTrait;
    use DatabaseTransactions;

    protected $defaultHeaders = [
        'Accept' => 'application/json',
    ];

    public array $connectionsToTransact = [
        'main',
    ];

    public int $userId;

    public string $requestUrl;

    public array $requestHeaders = [];

    public TestResponse $response;

    protected function setUp(): void
    {
        parent::setUp();

        if (isset($this->userId)) {
            $this->authAsUser($this->userId);
        }
    }

    protected function authAsUser(int $userId): void
    {
        $user = setUser($userId);
        $this->actingAs($user, 'sanctum');
    }

    public function sendRequest(
        string $method = 'GET',
        string $path = '',
        array $query = [],
        array $body = [],
        int $assertStatus = 200,
    ): void {
        $url = $this->requestUrl . ($path ? "/$path" : '');
        $queryString = http_build_query($query);

        $this->response = $this->call(
            method: $method,
            uri: $queryString ? "$url?$queryString" : $url,
            parameters: $body,
            server: $this->transformHeadersToServerVars(array_merge($this->defaultHeaders, $this->requestHeaders)),
        );

        try {
            $this->response->assertStatus($assertStatus);
        } catch (\Throwable $e) {
            $response = $this->response->baseResponse;

            $content = json_encode(
                json_decode($response->getContent()),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
            );

            $response->setContent(stripcslashes($content));

            throw new \Exception($response);
        }
    }
}
