<?php

use Overtrue\Http\Client;
use PHPUnit\Framework\TestCase;

class ProxyConfigurationTest extends TestCase
{
    public function testDefaultClientUsesAnExplicitEmptyProxyConfiguration()
    {
        $client = new Client();

        $this->assertSame([], $client->getHttpClient()->getConfig('proxy'));
    }

    public function testExplicitProxyConfigurationIsPreserved()
    {
        $proxy = ['http' => 'http://proxy.example.invalid:8080'];
        $client = new Client(['proxy' => $proxy]);

        $this->assertSame($proxy, $client->getHttpClient()->getConfig('proxy'));
    }
}
