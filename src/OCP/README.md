# Open/Closed Principle (OCP)

The Open/Closed Principle states that software entities (classes, modules, functions, etc.) should be open for extension but closed for modification.

## The Problem

In the example, we have different shapes (Rectangle, Circle) that need to have their areas calculated. Without OCP, whenever we want to add a new shape, we would need to modify the AreaCalculator class to handle the new shape type, violating the "closed for modification" part of OCP.

## The Solution

In the good example, we create a ShapeInterface that all shapes implement. The AreaCalculator class depends on this interface rather than concrete implementations, allowing us to add new shapes without modifying existing code.

- `ShapeInterface.php` - Defines the contract that all shapes must follow
- `Rectangle.php` and `Circle.php` - Implement the ShapeInterface
- `AreaCalculator.php` - Calculates total area without knowing specific shape implementations
- `index.php` - Entry point to run the examples
- `output.html` - HTML output showing the results

## Key Benefits

1. **Extensibility**: New shapes can be added without modifying existing code
2. **Maintainability**: Changes to one shape don't affect others
3. **Flexibility**: The system can accommodate new requirements easily
4. **Reduced Risk**: Adding new functionality doesn't break existing code