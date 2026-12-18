# Pizza App

Main project using the `your-vendor/pizza-library` package.

## Installation

    composer install

The library is connected via a `repositories` of type `path` from `../pizza-library`.

## Run

    php public/index.php

The expected output for each pizza: `prepare()` (3 lines) and `cut()` (1 line).

## Classes

- `PizzaApp\Pizzas\CheesePizza`, `PepperoniPizza`, `VeggiePizza` - subclasses of `PizzaLibrary\Pizza`.
- `PizzaApp\Stores\NYPizzaStore` - subclass of `PizzaLibrary\PizzaStore`, implements `createPizza()`.

## Checks

    composer phpstan
    composer phpcs
