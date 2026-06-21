<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\DBAL\Driver\PDOStatement;
use Doctrine\DBAL\DriverManager;

class Testعمليات_الدفع extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testGetAllOperations()
    {
        $pdo = $this->createMock(PDOStatement::class);
        $pdo->method('execute')->willReturn(true);
        $pdo->method('fetchAll')->willReturn([
            ['id' => 1, 'name' => 'Operation 1'],
            ['id' => 2, 'name' => 'Operation 2'],
        ]);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($pdo);

        $container = $this->createMock(\Symfony\Component\DependencyInjection\ContainerInterface::class);
        $container->method('get')->willReturn($pdo);

        $this->client->getContainer()->set('doctrine.dbal.default_connection', $pdo);
        $this->client->getContainer()->set('service_container', $container);

        $this->client->request('GET', '/api/عمليات-الدفع');

        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testCreateOperation()
    {
        $pdo = $this->createMock(PDOStatement::class);
        $pdo->method('execute')->willReturn(true);
        $pdo->method('lastInsertId')->willReturn(1);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($pdo);

        $container = $this->createMock(\Symfony\Component\DependencyInjection\ContainerInterface::class);
        $container->method('get')->willReturn($pdo);

        $this->client->getContainer()->set('doctrine.dbal.default_connection', $pdo);
        $this->client->getContainer()->set('service_container', $container);

        $request = new Request();
        $request->headers->set('Content-Type', 'application/json');
        $request->request->set('name', 'Operation 1');

        $this->client->request('POST', '/api/عمليات-الدفع', $request);

        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testUpdateOperation()
    {
        $pdo = $this->createMock(PDOStatement::class);
        $pdo->method('execute')->willReturn(true);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($pdo);

        $container = $this->createMock(\Symfony\Component\DependencyInjection\ContainerInterface::class);
        $container->method('get')->willReturn($pdo);

        $this->client->getContainer()->set('doctrine.dbal.default_connection', $pdo);
        $this->client->getContainer()->set('service_container', $container);

        $request = new Request();
        $request->headers->set('Content-Type', 'application/json');
        $request->request->set('id', 1);
        $request->request->set('name', 'Operation 1');

        $this->client->request('PUT', '/api/عمليات-الدفع/1', $request);

        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testDeleteOperation()
    {
        $pdo = $this->createMock(PDOStatement::class);
        $pdo->method('execute')->willReturn(true);

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($pdo);

        $container = $this->createMock(\Symfony\Component\DependencyInjection\ContainerInterface::class);
        $container->method('get')->willReturn($pdo);

        $this->client->getContainer()->set('doctrine.dbal.default_connection', $pdo);
        $this->client->getContainer()->set('service_container', $container);

        $this->client->request('DELETE', '/api/عمليات-الدفع/1');

        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file uses the `PHPUnit\Framework\TestCase` class to define the test methods. It uses the `createMock` method to create mock objects for the PDO statements and the container. The test methods cover the CRUD operations for the 'عمليات الدفع' module.

Please note that you need to replace the `createMock` method calls with the actual implementation of creating mock objects in your framework.