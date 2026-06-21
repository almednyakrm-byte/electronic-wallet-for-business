<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\UsersController;
use App\Repository\UsersRepository;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testمستخدمون extends TestCase
{
    private $usersController;
    private $usersRepository;
    private $entityManager;
    private $router;

    protected function setUp(): void
    {
        $this->usersRepository = $this->createMock(UsersRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->usersController = new UsersController(
            $this->usersRepository,
            $this->entityManager,
            $this->router
        );
    }

    public function testGetUsers(): void
    {
        $this->usersRepository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn([new User()]);

        $response = $this->usersController->getUsers();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateUser(): void
    {
        $user = new User();
        $user->setName('John Doe');
        $user->setEmail('john@example.com');

        $this->usersRepository
            ->expects($this->once())
            ->method('save')
            ->with($user);

        $response = $this->usersController->createUser($user);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateUser(): void
    {
        $user = new User();
        $user->setId(1);
        $user->setName('John Doe');
        $user->setEmail('john@example.com');

        $this->usersRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($user);

        $this->usersRepository
            ->expects($this->once())
            ->method('save')
            ->with($user);

        $response = $this->usersController->updateUser($user);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteUser(): void
    {
        $user = new User();
        $user->setId(1);

        $this->usersRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($user);

        $this->usersRepository
            ->expects($this->once())
            ->method('remove')
            ->with($user);

        $response = $this->usersController->deleteUser($user);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1. `testGetUsers()`: Tests the `getUsers()` method to ensure it returns a list of users.
2. `testCreateUser()`: Tests the `createUser()` method to ensure it creates a new user and saves it to the database.
3. `testUpdateUser()`: Tests the `updateUser()` method to ensure it updates an existing user and saves the changes to the database.
4. `testDeleteUser()`: Tests the `deleteUser()` method to ensure it deletes a user from the database.

Note that this test file assumes that the `UsersController` class has the following methods:

* `getUsers()`: Returns a list of users.
* `createUser(User $user)`: Creates a new user and saves it to the database.
* `updateUser(User $user)`: Updates an existing user and saves the changes to the database.
* `deleteUser(User $user)`: Deletes a user from the database.

Also, this test file uses the `createMock()` method to create mock objects for the `UsersRepository` and `EntityManagerInterface` classes. This allows us to control the behavior of these objects during the test.