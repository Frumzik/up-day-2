<?php

date_default_timezone_set("Asia/Yekaterinburg");

abstract class Animal
{
    protected $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce()
    {
        echo "Меня зовут $this->name, и я говорю: " . $this->makeSound() . "<br>";
    }
}

interface Pet
{
    public function play();
}

class Dog extends Animal implements Pet
{
    public function makeSound()
    {
        return "Гав!";
    }

    public function play()
    {
        echo "$this->name приносит мячик<br>";
    }
}

class Cat extends Animal implements Pet
{
    public function makeSound()
    {
        return "Мяу!";
    }

    public function play()
    {
        echo "$this->name гоняется за лазерной указкой<br>";
    }
}

class Cow extends Animal
{
    public function makeSound()
    {
        return "Му-у!";
    }
}

trait Formatter
{
    public static $uppercase = false;

    public function format($text)
    {
        if (self::$uppercase) {
            $text = mb_strtoupper($text);
        }
        return "[" . date("d.m.Y H:i:s") . "] $text";
    }
}

interface Notifiable
{
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable
{
    use Formatter;

    protected $recipient;

    public function __construct($recipient)
    {
        $this->recipient = $recipient;
    }

    public function log($message)
    {
        echo $this->format($message) . " | " . $this->getChannel() . " | " . $this->recipient . "<br>";
    }

    abstract public function send($message);
}

class EmailNotification extends Notification
{
    public function send($message)
    {
        echo "Письмо отправлено на $this->recipient: $message<br>";
    }

    public function getChannel()
    {
        return "Email";
    }
}

class SmsNotification extends Notification
{
    public function send($message)
    {
        echo "SMS на номер $this->recipient: $message<br>";
    }

    public function getChannel()
    {
        return "SMS";
    }
}

class PushNotification extends Notification
{
    public function send($message)
    {
        echo "Push-уведомление на устройство $this->recipient: $message<br>";
    }

    public function getChannel()
    {
        return "Push";
    }
}

function notifyAll(array $channels, $message)
{
    foreach ($channels as $channel) {
        $channel->send($message);
        $channel->log($message);
    }
}

echo "<h2>Задание 1</h2>";

$animals = [
    new Dog("Шарик"),
    new Cat("Мурка"),
    new Cow("Бурёнка"),
];

foreach ($animals as $animal) {
    $animal->introduce();
}

echo "<br>";

foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    }
}

echo "<h2>Задание 2</h2>";

$channels = [
    new EmailNotification("student@mail.ru"),
    new SmsNotification("+7 900 123-45-67"),
    new PushNotification("iPhone"),
];

notifyAll($channels, "Завтра переносится пара по информатике");

echo "<br>";

Notification::$uppercase = true;
notifyAll($channels, "Завтра переносится пара по информатике");
