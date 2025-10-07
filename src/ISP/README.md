# Interface Segregation Principle (ISP)

The Interface Segregation Principle states that "Clients should not be forced to depend upon interfaces that they do not use."

This means that instead of having large, monolithic interfaces that contain many methods, we should create smaller, more specific interfaces that serve a particular purpose. This allows classes to implement only the interfaces that are relevant to them, rather than being forced to implement methods they don't need.