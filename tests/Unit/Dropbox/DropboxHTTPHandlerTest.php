<?php

namespace Tests\Unit\Dropbox;

use PHPUnit\Framework\TestCase;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use DocumentStore\Dropbox\DropboxHTTPHandler;

class DropboxHTTPHandlerTest extends TestCase {

    private $httpHandler;

    protected function setUp(): void
    {
        parent::setUp();

        $mock = new MockHandler([
            new Response(200, []),
            new Response(400, [])
        ]);
        $handler = HandlerStack::create($mock);
        $client = new Client(['handler' => $handler]);
        $this->httpHandler = new DropboxHTTPHandler('test', $client);
    }

    public function testPostGoesThroughAndThrow()
    {
        $this->expectException(\GuzzleHttp\Exception\ClientException::class);
        $response = $this->httpHandler->post('url', 'params');
        $this->assertEquals($response->getStatusCode(), 200);
        $response = $this->httpHandler->post('url', 'params');
    }
}
