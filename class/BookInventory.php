<?php

namespace Poo\BookInventory;

use Poo\Book\Book;
use Poo\Person\Person;

class BookInventory
{
    private array $books = [];
    private int $avaliableCopyNumber = 3;

    // public function __construct(Book $book, int $copies = 3)
    // {
    //     $this->books[] = $book;
    //     $this->availableCopies = $copies;
    // }

    public function lendBook(Person $person, Book $book)
    {
        if ($book->getCopyNumber() > 0) {
            $person->addBook($book);
            $this->removeCopy($book);
        } else {
            return 'Não foi possível emprestar o livro, não existem cópias disponíveis.';
        }
    }

    public function addBookInventory(Book $book)
    {
        $this->books[] = $book;
        $book->setCopyNumber($this->avaliableCopyNumber);
    }

    public function removeCopy(Book $book)
    {
        $book->removeCopyNumber();
    }
    public function returnBook(Book $book)
    {
        $book->addCopyNumber();
    }

    public function getAvailableCopies(Book $book): int
    {
        return $book->getCopyNumber();
    }

    public function getBook()
    {
         foreach($this->books as $book){
            echo "Livro: $book";
         }
    }
}
