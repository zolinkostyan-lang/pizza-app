<?php

declare(strict_types=1);

namespace PizzaApp\Pizzas;

use PizzaLibrary\Pizza;

class VeggiePizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Вегетарианская';
        $this->sauce = 'Песто';
        $this->toppings = ['Помидоры', 'Оливки', 'Перец', 'Грибы'];
    }
}
