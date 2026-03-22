<?php

namespace App\Entity;

use App\Repository\WatchedEpisodesRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WatchedEpisodesRepository::class)]
#[ORM\Table(name: 'watched_episodes')]
class WatchedEpisodes
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $userId = null;

    #[ORM\Column]
    private ?int $episodeId = null;

    #[ORM\Column]
    private ?\DateTime $watchedAt = null;

    public function __construct()
    {
        $this->watchedAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): static
    {
        $this->userId = $userId;

        return $this;
    }

    public function getEpisodeId(): ?int
    {
        return $this->episodeId;
    }

    public function setEpisodeId(int $episodeId): static
    {
        $this->episodeId = $episodeId;

        return $this;
    }

    public function getWatchedAt(): ?\DateTime
    {
        return $this->watchedAt;
    }

    public function setWatchedAt(\DateTime $watchedAt): static
    {
        $this->watchedAt = $watchedAt;

        return $this;
    }
}