<?php
require_once __DIR__ . '/BadExample.php';
require_once __DIR__ . '/GoodExample.php';

echo "<h1>Interface Segregation Principle (ISP) Example</h1>";

echo "<h2>Bad Example - Violating ISP</h2>";
echo "<p>In this example, the RobotWorker is forced to implement eat() and sleep() methods even though robots don't need these capabilities.</p>";

try {
    $human = new HumanWorker();
    echo "<p>Human: " . $human->work() . "</p>";
    echo "<p>Human: " . $human->eat() . "</p>";
    echo "<p>Human: " . $human->sleep() . "</p>";
    
    $robot = new RobotWorker();
    echo "<p>Robot: " . $robot->work() . "</p>";
    
    // This will throw an exception because robots don't eat
    echo "<p>Robot: " . $robot->eat() . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<h2>Good Example - Following ISP</h2>";
echo "<p>In this example, we have separate interfaces for different capabilities. Each class only implements the interfaces it needs.</p>";

$human = new HumanWorker();
echo "<p>Human: " . $human->work() . "</p>";
echo "<p>Human: " . $human->eat() . "</p>";
echo "<p>Human: " . $human->sleep() . "</p>";

$robot = new RobotWorker();
echo "<p>Robot: " . $robot->work() . "</p>";

$superWorker = new SuperWorker();
echo "<p>Super Worker: " . $superWorker->work() . "</p>";
echo "<p>Super Worker: " . $superWorker->eat() . "</p>";

echo "<h2>Summary</h2>";
echo "<p>The Interface Segregation Principle states that clients should not be forced to depend upon interfaces that they do not use.</p>";
echo "<p>By creating smaller, more specific interfaces, we allow classes to implement only the methods that are relevant to them.</p>";
echo "<p>This leads to more flexible and maintainable code.</p>";