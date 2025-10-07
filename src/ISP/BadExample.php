<?php
// Bad Example - Violating ISP

interface WorkerInterface
{
    public function work();
    public function eat();
    public function sleep();
}

class HumanWorker implements WorkerInterface
{
    public function work()
    {
        return "Human is working";
    }

    public function eat()
    {
        return "Human is eating";
    }

    public function sleep()
    {
        return "Human is sleeping";
    }
}

class RobotWorker implements WorkerInterface
{
    public function work()
    {
        return "Robot is working";
    }

    // Robot doesn't need to eat or sleep, but is forced to implement these methods
    public function eat()
    {
        throw new Exception("Robots don't eat!");
    }

    public function sleep()
    {
        throw new Exception("Robots don't sleep!");
    }
}