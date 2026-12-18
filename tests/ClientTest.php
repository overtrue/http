<?php

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Overtrue\Http\Client;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    public function testRawRequestUsesConfiguredHandler()
    {
        $handler = new MockHandler([new Response(200, [], 'ok')]);
        $client = Client::create();
        $client->setHandlerStack(HandlerStack::create($handler));

        $response = $client->requestRaw('https://example.invalid/test');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('ok', (string) $response->getBody());
    }

    public function testExplicitProxyConfigurationIsPreserved()
    {
        $proxy = ['http' => 'http://proxy.example.invalid:8080'];
        $client = new Client(['proxy' => $proxy]);

        $this->assertSame($proxy, $client->getHttpClient()->getConfig('proxy'));
    }

    public function testDefaultClientFactoryIgnoresRequestDerivedProxyValue()
    {
        $hadValue = array_key_exists('HTTP_PROXY', $_SERVER);
        $previous = $_SERVER['HTTP_PROXY'] ?? null;
        $requestValue = 'http://request-header.example.invalid:8080';

        try {
            $_SERVER['HTTP_PROXY'] = $requestValue;
            $proxy = Client::create()->createDefaultHttClient([])->getConfig('proxy');

            $this->assertNotSame(
                $requestValue,
                is_array($proxy) ? ($proxy['http'] ?? null) : $proxy
            );
        } finally {
            if ($hadValue) {
                $_SERVER['HTTP_PROXY'] = $previous;
            } else {
                unset($_SERVER['HTTP_PROXY']);
            }
        }
    }
}
