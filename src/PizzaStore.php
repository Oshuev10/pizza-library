<?php
declare(strict_types=1);

namespace Pizzeria;

abstract class PizzaStore
{
    public function orderPizza(string $type): Pizza
    {
        $pizza = $this->createPizza($type);
        $pizza->prepare();
        $pizza->cut();

        return $pizza;
    }

    /**
     * Каждый магазин сам решает, какую пиццу создать по типу.
     */
    abstract public function createPizza(string $type): Pizza;
}
