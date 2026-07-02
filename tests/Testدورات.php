<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\CourseController;
use App\Repository\CourseRepository;
use App\Entity\Course;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class Testدورات extends TestCase
{
    private $courseController;
    private $courseRepository;
    private $entityManager;
    private $router;
    private $request;

    protected function setUp(): void
    {
        $this->courseRepository = $this->createMock(CourseRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->request = $this->createMock(Request::class);

        $this->courseController = new CourseController(
            $this->courseRepository,
            $this->entityManager,
            $this->router
        );
    }

    public function testGetCourses(): void
    {
        $courses = [
            new Course(1, 'Course 1'),
            new Course(2, 'Course 2'),
        ];

        $this->courseRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($courses);

        $response = $this->courseController->getCourses($this->request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($courses), $response->getContent());
    }

    public function testCreateCourse(): void
    {
        $course = new Course(1, 'Course 1');
        $data = [
            'name' => 'Course 1',
        ];

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($course);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->courseController->createCourse($this->request, $data);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($course), $response->getContent());
    }

    public function testUpdateCourse(): void
    {
        $course = new Course(1, 'Course 1');
        $data = [
            'name' => 'Course 2',
        ];

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->courseController->updateCourse($this->request, $data, 1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($course), $response->getContent());
    }

    public function testDeleteCourse(): void
    {
        $course = new Course(1, 'Course 1');

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($course);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->courseController->deleteCourse($this->request, 1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}