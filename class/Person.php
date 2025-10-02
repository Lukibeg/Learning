<?php

namespace Poo\Person;

use Poo\Book\Book;
class Person
{
    private string $name;
    private int $age;
    private array $books;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
        $this->books = [];
    }
    public function getName(): string
    {
        return $this->name;
    }

    public function getAge(): int
    {
        return $this->age;
    }
    public function addBook(Book $book)
    {
        $this->books[] = $book;
    }
}
