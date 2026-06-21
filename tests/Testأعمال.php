<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\AamalController;
use App\Repository\AamalRepository;
use App\Entity\Aamal;
use Mockery;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestAamal extends TestCase
{
    private $controller;
    private $repository;

    public function setUp(): void
    {
        $this->repository = Mockery::mock(AamalRepository::class);
        $this->controller = new AamalController($this->repository);
    }

    public function tearDown(): void
    {
        Mockery::close();
    }

    public function testGetAllAamals()
    {
        $this->repository->shouldReceive('findAll')->andReturn([
            new Aamal('Aamal 1'),
            new Aamal('Aamal 2'),
            new Aamal('Aamal 3'),
        ]);

        $response = $this->controller->getAllAamals();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetAamalById()
    {
        $id = 1;
        $this->repository->shouldReceive('find')->with($id)->andReturn(new Aamal('Aamal 1'));

        $response = $this->controller->getAamalById($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateAamal()
    {
        $data = [
            'name' => 'Aamal 1',
        ];

        $this->repository->shouldReceive('save')->with(Mockery::type(Aamal::class))->once();

        $response = $this->controller->createAamal(Request::create('/aamals', 'POST', [], [], [], json_encode($data)));
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateAamal()
    {
        $id = 1;
        $data = [
            'name' => 'Aamal 1 Updated',
        ];

        $this->repository->shouldReceive('find')->with($id)->andReturn(new Aamal('Aamal 1'));
        $this->repository->shouldReceive('save')->with(Mockery::type(Aamal::class))->once();

        $response = $this->controller->updateAamal($id, Request::create('/aamals/' . $id, 'PUT', [], [], [], json_encode($data)));
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteAamal()
    {
        $id = 1;

        $this->repository->shouldReceive('find')->with($id)->andReturn(new Aamal('Aamal 1'));
        $this->repository->shouldReceive('remove')->with(Mockery::type(Aamal::class))->once();

        $response = $this->controller->deleteAamal($id);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// AamalController.php
namespace App\Controller;

use App\Repository\AamalRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class AamalController
{
    private $repository;

    public function __construct(AamalRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllAamals()
    {
        $aamals = $this->repository->findAll();
        return new Response(json_encode($aamals), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function getAamalById($id)
    {
        $aamal = $this->repository->find($id);
        return new Response(json_encode($aamal), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function createAamal(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $aamal = new Aamal($data['name']);
        $this->repository->save($aamal);
        return new Response('', Response::HTTP_CREATED);
    }

    public function updateAamal($id, Request $request)
    {
        $aamal = $this->repository->find($id);
        $data = json_decode($request->getContent(), true);
        $aamal->setName($data['name']);
        $this->repository->save($aamal);
        return new Response('', Response::HTTP_OK);
    }

    public function deleteAamal($id)
    {
        $aamal = $this->repository->find($id);
        $this->repository->remove($aamal);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}