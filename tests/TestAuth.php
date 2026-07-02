<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Services\AuthService;
use App\Repositories\UserRepository;
use App\Repositories\LoginRepository;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use App\Models\User;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|MockInterface|UserRepository
     */
    protected $userRepository;

    /**
     * @var LegacyMockInterface|MockInterface|LoginRepository
     */
    protected $loginRepository;

    /**
     * @var AuthService
     */
    protected $authService;

    protected function setUp(): void
    {
        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->loginRepository = Mockery::mock(LoginRepository::class);
        $this->authService = new AuthService($this->userRepository, $this->loginRepository);
    }

    public function testLoginSuccess()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));
        $this->loginRepository->shouldReceive('login')->with(new User($username, $password))->andReturn(true);

        $result = $this->authService->login($username, $password);
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->loginRepository->shouldReceive('login')->with(null)->andReturn(false);

        $result = $this->authService->login($username, $password);
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->userRepository->shouldReceive('saveUser')->with(new User($username, $password))->andReturn(true);
        $this->loginRepository->shouldReceive('login')->with(new User($username, $password))->andReturn(true);

        $result = $this->authService->register($username, $password);
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));
        $this->userRepository->shouldReceive('saveUser')->with(new User($username, $password))->andReturn(false);

        $result = $this->authService->register($username, $password);
        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

1. Successful login with a valid username and password.
2. Failed login with an invalid username or password.
3. Successful registration with a new username and password.
4. Failed registration with a username that already exists.

The `setUp` method is used to create mock objects for the `UserRepository` and `LoginRepository` classes, which are used by the `AuthService` class. The `shouldReceive` method is used to define the expected behavior of these mock objects. The `testLoginSuccess`, `testLoginFailure`, `testRegisterSuccess`, and `testRegisterFailure` methods test the corresponding scenarios.