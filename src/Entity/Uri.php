<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\UriRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UriRepository::class)]
#[ORM\Table(name: 'uri')]
#[ORM\Index(name: 'create_idx', columns: ['url_hash'])]
#[ORM\Index(name: 'read_idx', columns: ['short_code'])]
class Uri
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $OriginalUrl = null;

    #[ORM\Column(type: Types::STRING, length: 8)]
    private ?string $shortCode = null;

    #[ORM\Column(type: Types::STRING, length: 128)]
    private ?string $UrlHash = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOriginalUrl(): ?string
    {
        return $this->OriginalUrl;
    }

    public function setOriginalUrl(string $OriginalUrl): self
    {
        $this->OriginalUrl = $OriginalUrl;

        return $this;
    }

    public function getShortCode(): ?string
    {
        return $this->shortCode;
    }

    public function setShortCode(string $shortCode): self
    {
        $this->shortCode = $shortCode;

        return $this;
    }

    public function getUrlHash(): ?string
    {
        return $this->UrlHash;
    }

    public function setUrlHash(string $UrlHash): self
    {
        $this->UrlHash = $UrlHash;

        return $this;
    }
}
