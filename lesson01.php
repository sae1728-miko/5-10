<?php

class Meal {
    private $name;
    private $price;

    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }
    public function getName() {
        return $this->name;
    }

    public function getPrice() {
        return $this->price;
    }
}

class Order {
    private $meals = [];

    public function addMeal(Meal $meal) {
        $this->meals[] = $meal;
    }

    public function getTotalPrice() {
        $total = 0;
        foreach ($this->meals as $meal) {
            $total += $meal->getPrice();
        }
        return $total;
    }

    public function getMeals() {
        return $this->meals;
    }
}

class Customer {
    private $neme;
    private $order;

    public function __construct($name,Order $order) {
        $this->name = $name;
        $this->order = $order;
    }

    public function placeOrder() {
        echo "顧客名: {$this->name}\n";
        echo "注文内容:\n";

        foreach ($this->order->getMeals() as $meal) {
            echo "- " . $meal->getName() . " : " . $meal->getPrice() . "円\n";
        }

        echo "合計金額: " . $this->order->getTotaIprice() . "円\n";
    }
}

$meal1 = new Meal("ハンバーグ", 850);
$meal2 = new Meal("サラダ", 300);
$meal3 = new Meal("コーヒー", 200);

$order = new Order();
$order->addMeal($meal1);
$order->addMeal($meal2);
$order->addMeal($meal3);

$customer = new Customer("田中太郎", $order);
$customer->placeOrder();
?>