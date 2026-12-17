<?php

namespace App\Tests\Unit\Repository;

use App\Entity\Uri;
use App\Repository\UriRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Exception\EntityManagerClosed;
use PHPUnit\Framework\TestCase;

class UriRepositoryTest extends TestCase
{
    /**
     * @var ManagerRegistry
     */
    public $managerRegistryMock;

    /**
     * @var ManagerRegistry
     */
    public $managerRegistryBrokenMock;

    public function testUriRepositoryWillReturnTheExpectedSuccessOnSave(): void
    {

        $repository = new UriRepository($this->managerRegistryMock);

        $uri = new Uri();
        $uri->setOriginalUrl('http://www.blabla.com');
        $uri->setUrlHash('a078b1f4bc1ec3defc681e5f3fc89c7b71a65369');
        $uri->setShortCode('a078b1f4');

        $expected = $repository->saveUri($uri);

        $this->assertTrue($expected);
    }


    public function testUriRepositoryWillReturnTheExpectedSuccessOnDelete(): void
    {
        $repository = new UriRepository($this->managerRegistryMock);

        $uri = new Uri();
        $uri->setOriginalUrl('http://www.blabla.com');
        $uri->setUrlHash('a078b1f4bc1ec3defc681e5f3fc89c7b71a65369');
        $uri->setShortCode('a078b1f4');

        $expected = $repository->deleteUri($uri);

        $this->assertTrue($expected);
    }

    public function testUriRepositoryWillReturnTheExpectedFailureOnSave(): void
    {

        $repository = new UriRepository($this->managerRegistryBrokenMock);

        $uri = new Uri();
        $uri->setOriginalUrl('http://www.blabla.com');
        $uri->setUrlHash('a078b1f4bc1ec3defc681e5f3fc89c7b71a65369');
        $uri->setShortCode('a078b1f4');

        $expected = $repository->saveUri($uri);

        $this->assertFalse($expected);
    }

    public function testUriRepositoryWillReturnTheExpectedFailureOnDelete(): void
    {
        $repository = new UriRepository($this->managerRegistryBrokenMock);

        $uri = new Uri();
        $uri->setOriginalUrl('http://www.blabla.com');
        $uri->setUrlHash('a078b1f4bc1ec3defc681e5f3fc89c7b71a65369');
        $uri->setShortCode('a078b1f4');

        $expected = $repository->deleteUri($uri);

        $this->assertFalse($expected);
    }

    /**
     * {@inheritDoc}
     */
    protected function setUp(): void
    {
        $metadataMock = new ClassMetadata(Uri::class);

        $entityManagerMock = $this->createStub(EntityManager::class);
        $entityManagerMock->method('getClassMetadata')
                          ->willReturn($metadataMock);

        $this->managerRegistryMock = $this->createStub(ManagerRegistry::class);
        $this->managerRegistryMock->method('getManagerForClass')
                                  ->willReturn($entityManagerMock);

        $entityManagerBrokenMock = $this->createStub(EntityManager::class);
        $entityManagerBrokenMock->method('getClassMetadata')
                                ->willReturn($metadataMock);

        $entityManagerBrokenMock->method('flush')
                                ->willThrowException(EntityManagerClosed::create());

        $entityManagerBrokenMock->method('persist')
                                ->willThrowException(EntityManagerClosed::create());

        $this->managerRegistryBrokenMock = $this->createStub(ManagerRegistry::class);

        $this->managerRegistryBrokenMock->method('getManagerForClass')
                                        ->willReturn($entityManagerBrokenMock);
    }
}
