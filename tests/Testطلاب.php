<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\طلابController;
use App\Repository\طلابRepository;
use App\Entity\طلاب;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class Testطلاب extends TestCase
{
    private $controller;
    private $repository;
    private $router;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(طلابRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->request = $this->createMock(Request::class);

        $this->controller = new طلابController($this->repository, $this->router);
    }

    public function testGetAll()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->controller->getAll($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new طلاب());

        $response = $this->controller->getById($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPost()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new طلاب())
            ->willReturn(new طلاب());

        $this->request->method('request')->willReturn(['name' => 'test']);
        $response = $this->controller->post($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPut()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'test'])
            ->willReturn(new طلاب());

        $this->request->method('request')->willReturn(['name' => 'test']);
        $response = $this->controller->put($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1)
            ->willReturn(true);

        $response = $this->controller->delete($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }
}


This test file uses PHPUnit to test the CRUD API operations on the 'طلاب' module. It creates a mock object for the 'طلابRepository' and 'RouterInterface' to isolate the dependencies of the 'طلابController'. The test methods cover the GET, POST, PUT, and DELETE requests.

Please note that you need to replace the 'App\Controller\طلابController', 'App\Repository\طلابRepository', 'App\Entity\طلاب' with your actual namespace and class names.