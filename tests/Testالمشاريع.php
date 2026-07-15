<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProjectsController;
use App\Repository\ProjectsRepository;
use App\Entity\Project;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class Testالمشاريع extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(ProjectsRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->request = $this->createMock(Request::class);
        $this->controller = new ProjectsController($this->repository, $this->entityManager);
    }

    public function testGetProjects(): void
    {
        $projects = [new Project()];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($projects);

        $response = $this->controller->getProjects($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($projects, $response->getContent());
    }

    public function testGetProject(): void
    {
        $project = new Project();
        $project->setId(1);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($project);

        $response = $this->controller->getProject($this->request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($project, $response->getContent());
    }

    public function testGetProjectNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getProject($this->request, 1);
    }

    public function testCreateProject(): void
    {
        $project = new Project();
        $project->setName('Test Project');
        $this->repository->expects($this->once())
            ->method('save')
            ->with($project)
            ->willReturn($project);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Test Project']);

        $response = $this->controller->createProject($this->request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($project, $response->getContent());
    }

    public function testUpdateProject(): void
    {
        $project = new Project();
        $project->setId(1);
        $project->setName('Test Project');
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($project);
        $this->repository->expects($this->once())
            ->method('save')
            ->with($project)
            ->willReturn($project);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Test Project']);

        $response = $this->controller->updateProject($this->request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($project, $response->getContent());
    }

    public function testUpdateProjectNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->updateProject($this->request, 1);
    }

    public function testDeleteProject(): void
    {
        $project = new Project();
        $project->setId(1);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($project);
        $this->repository->expects($this->once())
            ->method('remove')
            ->with($project);

        $response = $this->controller->deleteProject($this->request, 1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteProjectNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->deleteProject($this->request, 1);
    }
}