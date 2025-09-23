<?php

namespace Poo\Book;

class Book
{
    private string $title;
    private string $author;
    private int $year;
    private int $avaliableCopyNumber;

    public function __construct($title, $author, $year)
    {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
    }

    public function getCopyNumber(): int{
        return $this->avaliableCopyNumber;
    }

    public function setCopyNumber($value){
        $this->avaliableCopyNumber = $value;
    }

    public function addCopyNumber(){
        $this->avaliableCopyNumber++;
    }
    public function removeCopyNumber(){
        $this->avaliableCopyNumber--;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getAuthor()
    {
        return $this->author;
    }


    public function getYear()
    {
        return $this->year;
    }
}
