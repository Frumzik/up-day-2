<?php

class Book
{
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages)
    {
        $this->title = $title;
        $this->author = $author;
        $this->pages = $pages;
        $this->setYear($year);
    }

    public function getInfo()
    {
        return "\"$this->title\", $this->author, $this->year г., $this->pages стр.";
    }

    public function isThick()
    {
        return $this->pages > 500;
    }

    public function getYear()
    {
        return $this->year;
    }

    public function setYear($y)
    {
        if ($y < 1450 || $y > date('Y')) {
            $this->year = 0;
        } else {
            $this->year = $y;
        }
    }
}

class Product
{
    public $title;
    public $price;

    public function __construct($title, $price)
    {
        $this->title = $title;
        $this->price = $price;
    }
}

class Cart
{
    private $items = [];
    public static $totalCarts = 0;

    public function __construct()
    {
        self::$totalCarts++;
    }

    public function addProduct(Product $p)
    {
        $this->items[] = $p;
    }

    public function getTotal()
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->price;
        }
        return $total;
    }

    public function getCount()
    {
        return count($this->items);
    }

    public function printReceipt()
    {
        foreach ($this->items as $item) {
            echo "$item->title - $item->price руб.<br>";
        }

        $total = $this->getTotal();
        echo "Товаров: " . $this->getCount() . "<br>";
        echo "Сумма: $total руб.<br>";

        if ($total > 10000) {
            $discount = $total * 0.05;
            $total = $total - $discount;
            echo "Скидка 5%: $discount руб.<br>";
        }

        echo "Итого: $total руб.<br><br>";
    }
}

echo "<h2>Задание 1</h2>";

$books = [
    new Book("Война и мир", "Л. Н. Толстой", 1869, 1225),
    new Book("Мастер и Маргарита", "М. А. Булгаков", 1967, 480),
    new Book("Преступление и наказание", "Ф. М. Достоевский", 1866, 672),
];

foreach ($books as $book) {
    echo $book->getInfo();
    if ($book->isThick()) {
        echo " — объёмное издание";
    }
    echo "<br>";
}

echo "<h2>Задание 2</h2>";

$cart = new Cart();
$cart->addProduct(new Product("Смартфон", 25000));
$cart->addProduct(new Product("Учебник по PHP", 900));
$cart->addProduct(new Product("Наушники", 3500));
$cart->addProduct(new Product("Чехол", 600));
$cart->printReceipt();

$cart2 = new Cart();
$cart2->addProduct(new Product("Ручка", 50));
$cart2->addProduct(new Product("Тетрадь", 120));
$cart2->printReceipt();

echo "Создано корзин: " . Cart::$totalCarts;
