<?php

namespace App\Model\DTO;

class Pagable
{
    public function __construct(
        public int $page,
        public int $limite,
        public int $totalLigne
    ) {}

    public function getTotalPage(): int
    {
        return (int) ceil($this->totalLigne / $this->limite);
    }

    public function getPreviousPage(): ?int
    {
        return $this->page > 1 ? $this->page - 1 : null;
    }

    public function getNextPage(): ?int
    {
        return $this->page < $this->getTotalPage()
            ? $this->page + 1
            : null;
    }
}