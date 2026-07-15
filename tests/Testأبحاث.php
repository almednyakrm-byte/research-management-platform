<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\أبحاثController;
use App\Repository\أبحاثRepository;
use App\Entity\أبحاث;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Serializer\SerializerInterface;
use PHPUnit\Framework\MockObject\MockObject;

class Testأبحاث extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $router;
    private $serializer;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(أبحاثRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->serializer = $this->createMock(SerializerInterface::class);

        $this->controller = new أبحاثController($this->repository, $this->entityManager, $this->router, $this->serializer);
    }

    public function testGetAll(): void
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testGetOne(): void
    {
        $research = new أبحاث();
        $research->setId(1);
        $research->setName('Research 1');

        $expectedResponse = ['data' => $research];
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($research);

        $response = $this->controller->getOne(1);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testCreate(): void
    {
        $research = new أبحاث();
        $research->setName('Research 1');

        $expectedResponse = ['data' => $research];
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($research);
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $request = new Request();
        $request->request->set('name', 'Research 1');

        $response = $this->controller->create($request);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testUpdate(): void
    {
        $research = new أبحاث();
        $research->setId(1);
        $research->setName('Research 1');

        $expectedResponse = ['data' => $research];
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($research);
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $request = new Request();
        $request->request->set('name', 'Research 2');

        $response = $this->controller->update(1, $request);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testDelete(): void
    {
        $research = new أبحاث();
        $research->setId(1);

        $expectedResponse = ['message' => 'Research deleted successfully'];
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($research);
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($research);
        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->controller->delete(1);
        $this->assertEquals($expectedResponse, $response->toArray());
    }
}


This test file covers the CRUD operations for the 'أبحاث' module. It uses mocked PDO statements to simulate database interactions. The tests verify the expected responses for each operation, including GET, POST, PUT, and DELETE requests.