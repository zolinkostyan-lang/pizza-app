<?php

declare(strict_types=1);

namespace PizzaApp\Pizzas;

use PizzaLibrary\Pizza;

class PepperoniPizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Пепперони';
        $this->sauce = 'Томатный соус';
        $this->toppings = ['Пепперони', 'Моцарелла'];
    }
}
