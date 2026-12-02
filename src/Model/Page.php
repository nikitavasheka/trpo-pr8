<?php
namespace App\Model;
class Page
{
    public function __construct(private string $file) {}

    public function load(): array
    {
        return json_decode(file_get_contents($this->file), true, 512, JSON_THROW_ON_ERROR);
    }
}
