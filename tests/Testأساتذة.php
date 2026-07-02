<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\أساتذةController;
use App\Repository\أساتذةRepository;
use App\Entity\أساتذة;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testأساتذة extends TestCase
{
    private $controller;
    private $repository;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(أساتذةRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new أساتذةController($this->repository, $this->router);
    }

    public function testGetAll()
    {
        $expectedResponse = new Response(json_encode([new أساتذة()]));

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new أساتذة()]);

        $response = $this->controller->getAll();

        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $id = 1;
        $expectedResponse = new Response(json_encode(new أساتذة()));

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new أساتذة());

        $response = $this->controller->getOne($id);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = new Response(json_encode(new أساتذة()));

        $this->repository->expects($this->once())
            ->method('create')
            ->with(new أساتذة($data))
            ->willReturn(new أساتذة());

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->create($request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = new Response(json_encode(new أساتذة()));

        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, new أساتذة($data))
            ->willReturn(new أساتذة());

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->update($id, $request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $id = 1;
        $expectedResponse = new Response('', Response::HTTP_NO_CONTENT);

        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id);

        $response = $this->controller->delete($id);

        $this->assertEquals($expectedResponse, $response);
    }
}



// App\Controller\أساتذةController.php
namespace App\Controller;

use App\Repository\أساتذةRepository;
use App\Entity\أساتذة;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class أساتذةController
{
    private $repository;
    private $router;

    public function __construct(أساتذةRepository $repository, RouterInterface $router)
    {
        $this->repository = $repository;
        $this->router = $router;
    }

    public function getAll()
    {
        return new Response(json_encode($this->repository->findAll()));
    }

    public function getOne($id)
    {
        return new Response(json_encode($this->repository->find($id)));
    }

    public function create(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $entity = new أساتذة($data);
        return new Response(json_encode($this->repository->create($entity)));
    }

    public function update($id, Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $entity = new أساتذة($data);
        return new Response(json_encode($this->repository->update($id, $entity)));
    }

    public function delete($id)
    {
        $this->repository->delete($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}