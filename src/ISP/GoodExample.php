<?php
// Good Example - Following ISP

interface WorkableInterface
{
    public function work();
}

interface EatableInterface
{
    public function eat();
}

interface SleepableInterface
{
    public function sleep();
}

class HumanWorker implements WorkableInterface, EatableInterface, SleepableInterface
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

class RobotWorker implements WorkableInterface
{
    public function work()
    {
        return "Robot is working";
    }
}

class SuperWorker implements WorkableInterface, EatableInterface
{
    public function work()
    {
        return "Super worker is working";
    }

    public function eat()
    {
        return "Super worker is eating";
    }
}