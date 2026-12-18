<?php

declare(strict_types=1);

namespace PizzaApp\Pizzas;

use PizzaLibrary\Pizza;

class CheesePizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Сырная пицца';
        $this->sauce = 'Томатный соус';
        $this->toppings = ['Моцарелла', 'Пармезан'];
    }
}
