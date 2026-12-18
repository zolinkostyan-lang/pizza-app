<?php

declare(strict_types=1);

namespace PizzaApp\Stores;

use PizzaApp\Pizzas\CheesePizza;
use PizzaApp\Pizzas\PepperoniPizza;
use PizzaApp\Pizzas\VeggiePizza;
use PizzaLibrary\Pizza;
use PizzaLibrary\PizzaStore;

class NYPizzaStore extends PizzaStore
{
    public function createPizza(string $type): ?Pizza
    {
        return match ($type) {
            'cheese' => new CheesePizza(),
            'pepperoni' => new PepperoniPizza(),
            'veggie' => new VeggiePizza(),
            default => null,
        };
    }
}
