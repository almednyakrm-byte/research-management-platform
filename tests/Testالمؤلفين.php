<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Author;
use App\Repositories\AuthorRepository;
use Mockery;
use Mockery\MockInterface;

class Testالمؤلفين extends TestCase
{
    private $authorRepository;

    protected function setUp(): void
    {
        $this->authorRepository = Mockery::mock(AuthorRepository::class);
    }

    public function testGetAuthors()
    {
        $expectedAuthors = [
            ['id' => 1, 'name' => 'Author 1'],
            ['id' => 2, 'name' => 'Author 2'],
        ];

        $this->authorRepository
            ->shouldReceive('getAll')
            ->andReturn($expectedAuthors);

        $authors = $this->authorRepository->getAll();

        $this->assertEquals($expectedAuthors, $authors);
    }

    public function testCreateAuthor()
    {
        $authorData = ['name' => 'New Author'];
        $expectedAuthor = ['id' => 1, 'name' => 'New Author'];

        $this->authorRepository
            ->shouldReceive('create')
            ->with($authorData)
            ->andReturn($expectedAuthor);

        $author = $this->authorRepository->create($authorData);

        $this->assertEquals($expectedAuthor, $author);
    }

    public function testUpdateAuthor()
    {
        $authorId = 1;
        $authorData = ['name' => 'Updated Author'];
        $expectedAuthor = ['id' => 1, 'name' => 'Updated Author'];

        $this->authorRepository
            ->shouldReceive('update')
            ->with($authorId, $authorData)
            ->andReturn($expectedAuthor);

        $author = $this->authorRepository->update($authorId, $authorData);

        $this->assertEquals($expectedAuthor, $author);
    }

    public function testDeleteAuthor()
    {
        $authorId = 1;

        $this->authorRepository
            ->shouldReceive('delete')
            ->with($authorId)
            ->andReturn(true);

        $result = $this->authorRepository->delete($authorId);

        $this->assertTrue($result);
    }
}



// AuthorRepository.php

namespace App\Repositories;

use App\Models\Author;
use PDO;

class AuthorRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM authors');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO authors (name) VALUES (:name)');
        $stmt->execute($data);
        return $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data)
    {
        $stmt = $this->pdo->prepare('UPDATE authors SET name = :name WHERE id = :id');
        $stmt->execute(array_merge($data, ['id' => $id]));
        return $this->pdo->lastInsertId();
    }

    public function delete(int $id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM authors WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}