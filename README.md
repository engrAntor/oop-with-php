# PHP Object-Oriented Design Patterns & Algorithms

A curated collection of PHP implementations demonstrating core Object-Oriented Programming (OOP) principles and algorithmic problem-solving. This repository serves as a practical reference for designing scalable, maintainable, and robust PHP applications using modern software design methodologies.

## 🚀 Features

- **Algorithmic Validation**: Efficient stack-based parsing algorithm for sequential data validation.
- **Architectural Patterns**: Practical implementations of Inheritance, Abstraction, and Polymorphism.
- **Data Integrity**: Demonstration of strict encapsulation techniques for state protection.
- **Contract-Driven Design**: Interface implementations ensuring consistent API behavior across discrete components.

## 📂 Core Implementations

### Algorithmic Processing (`0_Parentheses.php`)
Implements a robust validation engine (`ParenthesesValidator`) to evaluate the structural integrity of bracket pairs (`()`, `{}`, `[]`) within strings. Utilizes a Last-In-First-Out (LIFO) stack mechanism to ensure optimal time complexity ($O(n)$) for sequence verification.

### Abstraction & Inheritance (`1_Inheritance.php`)
Showcases structural hierarchy by defining an abstract `Shape` entity, inherited by concrete components (`Circle`, `Rectangle`). Demonstrates how common behavioral signatures are defined centrally while specialized execution logic is delegated to child classes.

### Contract-Based Architecture (`2_Interface.php`)
Highlights the enforcement of architectural contracts via PHP Interfaces. Ensures decoupled components adhere to a guaranteed set of method signatures, promoting interoperability and highly scalable codebase design.

### Encapsulation & Access Control (`3_Encapsulation.php`)
Focuses on state protection through rigorous encapsulation. Demonstrates the strategic use of `private`, `protected`, and `public` visibility markers, exposing controlled data mutability exclusively through well-defined getter and setter accessors.

### Polymorphic Behavior (`4_Polymorphism.php`)
Illustrates dynamic method binding and polymorphic execution. Demonstrates how discrete object instances can seamlessly interchange under a unified interface or base class, executing highly specialized logic dynamically.

## 🛠️ Technology Stack
- **Language**: PHP 7.x / 8.x
- **Paradigm**: Object-Oriented Programming (OOP)
- **Execution Environment**: PHP CLI

## ⚙️ Quick Start

Clone the repository and execute the individual PHP modules directly via the command-line interface:

```bash
# Clone the repository
git clone https://github.com/engrAntor/oop-with-php.git
cd oop-with-php

# Execute an implementation module
php 0_Parentheses.php
```
