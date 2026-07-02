<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Panther\Driver\BrowserKitDriver;
use Symfony\Component\Panther\PantherTestCase;
use Symfony\Component\Panther\PantherTestCaseTrait;
use Symfony\Component\Panther\DomCrawler\Crawler;
use Symfony\Component\Panther\DomCrawler\Form;
use App\Repository\MqratsRepository;
use App\Entity\Mqrats;
use App\Service\MqratsService;
use PHPUnit\Framework\MockObject\MockObject;

class TestMqratsController extends WebTestCase
{
    use PantherTestCaseTrait;

    private $client;
    private $mqratsRepository;
    private $mqratsService;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->mqratsRepository = $this->createMock(MqratsRepository::class);
        $this->mqratsService = $this->createMock(MqratsService::class);
    }

    public function testGetAllMqrats()
    {
        $this->mqratsRepository
            ->method('findAll')
            ->willReturn([
                new Mqrats('مقررات 1', 'وصف 1'),
                new Mqrats('مقررات 2', 'وصف 2'),
            ]);

        $this->mqratsService
            ->method('getAllMqrats')
            ->willReturn($this->mqratsRepository->findAll());

        $this->client->request('GET', '/mqrats');

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorTextContains('h1', 'مقررات');
    }

    public function testGetMqratsById()
    {
        $mqrats = new Mqrats('مقررات 1', 'وصف 1');
        $this->mqratsRepository
            ->method('find')
            ->with(1)
            ->willReturn($mqrats);

        $this->mqratsService
            ->method('getMqratsById')
            ->with(1)
            ->willReturn($this->mqratsRepository->find(1));

        $this->client->request('GET', '/mqrats/1');

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorTextContains('h1', 'مقررات 1');
    }

    public function testCreateMqrats()
    {
        $mqrats = new Mqrats('مقررات 1', 'وصف 1');
        $this->mqratsRepository
            ->method('save')
            ->with($mqrats)
            ->willReturn($mqrats);

        $this->mqratsService
            ->method('createMqrats')
            ->with($mqrats)
            ->willReturn($this->mqratsRepository->save($mqrats));

        $form = $this->client->request('POST', '/mqrats', ['mqrats' => ['name' => 'مقررات 1', 'description' => 'وصف 1']]);

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->assertSelectorTextContains('h1', 'مقررات 1');
    }

    public function testUpdateMqrats()
    {
        $mqrats = new Mqrats('مقررات 1', 'وصف 1');
        $this->mqratsRepository
            ->method('find')
            ->with(1)
            ->willReturn($mqrats);

        $this->mqratsRepository
            ->method('save')
            ->with($mqrats)
            ->willReturn($mqrats);

        $this->mqratsService
            ->method('updateMqrats')
            ->with(1, ['name' => 'مقررات 2', 'description' => 'وصف 2'])
            ->willReturn($this->mqratsRepository->save($mqrats));

        $form = $this->client->request('PUT', '/mqrats/1', ['mqrats' => ['name' => 'مقررات 2', 'description' => 'وصف 2']]);

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->assertSelectorTextContains('h1', 'مقررات 2');
    }

    public function testDeleteMqrats()
    {
        $mqrats = new Mqrats('مقررات 1', 'وصف 1');
        $this->mqratsRepository
            ->method('find')
            ->with(1)
            ->willReturn($mqrats);

        $this->mqratsRepository
            ->method('remove')
            ->with($mqrats)
            ->willReturn($mqrats);

        $this->mqratsService
            ->method('deleteMqrats')
            ->with(1)
            ->willReturn($this->mqratsRepository->remove($mqrats));

        $this->client->request('DELETE', '/mqrats/1');

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->assertSelectorTextContains('h1', 'تم حذف مقررات');
    }
}


This test file covers the following scenarios:

1.  **Get All Mqrats**: Tests the GET request to retrieve all Mqrats from the database.
2.  **Get Mqrats by ID**: Tests the GET request to retrieve a single Mqrats by its ID.
3.  **Create Mqrats**: Tests the POST request to create a new Mqrats.
4.  **Update Mqrats**: Tests the PUT request to update an existing Mqrats.
5.  **Delete Mqrats**: Tests the DELETE request to delete a Mqrats.

Each test method uses the `createMock` method to create mock objects for the `MqratsRepository` and `MqratsService` classes. These mock objects are used to simulate the behavior of the real classes during the tests.

The `setUp` method is used to create a new client instance and set up the mock objects.

The `testGetAllMqrats`, `testGetMqratsById`, `testCreateMqrats`, `testUpdateMqrats`, and `testDeleteMqrats` methods test the respective CRUD operations.

Note that this is just an example and you may need to modify the test code to fit your specific use case.