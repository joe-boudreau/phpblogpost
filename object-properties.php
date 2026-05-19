<?php
declare(strict_types=1);

class Book {
    public $title;
    public string $author;
    public ?string $publisher;
}

$b = new Book();
print_r($b);
/*
 Book Object
(
    [title] =>
)
*/

print("title is null: " . is_null($b->title) . "\n");
/*
title is null: 1
*/

//print("author is null: " . is_null($b->author) . "\n");
/*
PHP Fatal error:  Uncaught Error: Typed property Book::author must not be accessed before initialization...
*/

//print("publisher is null: " . is_null($b->publisher) . "\n");
/*
PHP Fatal error:  Uncaught Error: Typed property Book::publisher must not be accessed before initialization...
*/

$b->foo = "bar";
print("foo: " . $b->foo);
/*
foo: bar
*/


//print("title: " . $b->title . "\n");
//print("author: " . $b->author . "\n");
//print("publisher: " . $b->publisher . "\n");