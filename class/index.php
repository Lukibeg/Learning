    <?php

    use Poo\Book\Book;
    use Poo\Person\Person;
    use Poo\BookInventory\BookInventory;

    require 'Person.php';
    require 'Book.php';
    require 'BookInventory.php';

    $person = new Person('Lucas', 20);
    $book1 = new Book('Zaratustra', 'Friedrich Nietzsche', 1883);
    $book2 = new Book('Percy e Jackson', 'Unknown', 0000);
    $bookInventory = new BookInventory();
    echo '<pre>';
    echo '<br>';
    $bookInventory->addBookInventory($book1);
    $bookInventory->addBookInventory($book2);
    $bookInventory->lendBook($person, $book1);
    $bookInventory->lendBook($person, $book1);
    print_r($bookInventory);
    // print_r($bookInventory->lendBook($person, $book1));
    // print_r($bookInventory);
    // print_r($person);






    ?>