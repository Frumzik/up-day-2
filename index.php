<?php

class Fraction
{
    const DEFAULT_DENOMINATOR = 1;

    private $numerator;
    private $denominator;

    public function __construct($numerator, $denominator)
    {
        if ($denominator == 0) {
            echo "Знаменатель не может быть 0, заменён на " . self::DEFAULT_DENOMINATOR . "<br>";
            $denominator = self::DEFAULT_DENOMINATOR;
        }
        $this->numerator = $numerator;
        $this->denominator = $denominator;
    }

    public function __toString()
    {
        return "$this->numerator/$this->denominator";
    }

    public function toDecimal()
    {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name)
    {
        if ($name == "decimal") {
            return $this->toDecimal();
        }
        if ($name == "numerator" || $name == "denominator") {
            return $this->$name;
        }
        return "нет такого свойства";
    }
}

class GameCharacter
{
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name)
    {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Создан персонаж $name";
    }

    public function takeDamage($dmg)
    {
        $this->hp = max(0, $this->hp - $dmg);
        $this->log[] = "Получен урон $dmg, HP: $this->hp";
    }

    public function heal($amount)
    {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $this->log[] = "Лечение на $amount, HP: $this->hp";
    }

    public function levelUp()
    {
        $this->level++;
        $this->log[] = "Новый уровень: $this->level";
    }

    public function __toString()
    {
        return "Герой $this->name: HP $this->hp/" . self::MAX_HP . ", уровень $this->level";
    }

    public function __call($name, $args)
    {
        if (str_starts_with($name, "attackWith")) {
            $weapon = substr($name, 10);
            $enemy = $args[0] ?? "противник";
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $this->log[] = "Атака оружием $weapon по цели $enemy: урон $damage";
            return;
        }
        echo "Такой способности нет<br>";
    }

    public function printLog()
    {
        echo "<ol>";
        foreach ($this->log as $line) {
            echo "<li>$line</li>";
        }
        echo "</ol>";
    }
}

echo "<h2>Задание 1</h2>";

$f1 = new Fraction(3, 4);
$f2 = new Fraction(10, 0);

echo $f1 . " = " . $f1->decimal . "<br>";
echo $f2 . " = " . $f2->decimal . "<br>";
echo "Числитель первой дроби: " . $f1->numerator . "<br>";
echo $f1->color . "<br>";

echo "<h2>Задание 2</h2>";

$hero = new GameCharacter("Артур");
$hero->attackWithSword("Гоблин");
$hero->attackWithBow("Орк");
$hero->attackWithAxe("Тролль");
$hero->fly();
$hero->takeDamage(35);
$hero->heal(15);
$hero->levelUp();

echo $hero . "<br>";
$hero->printLog();
