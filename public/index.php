<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use PizzaApp\Stores\NYPizzaStore;

$store = new NYPizzaStore();
$store->orderPizza('cheese');
$store->orderPizza('pepperoni');
$store->orderPizza('veggie');