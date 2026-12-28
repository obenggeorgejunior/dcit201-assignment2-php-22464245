# DCIT 201 – Assignment 2
## Object-Oriented Programming Principles in PHP

**Name:** Obeng George Junior  
**Student ID:** 22464245  
**Course:** DCIT 201  
**Language:** PHP 8.3

## Repository Information

**GitHub Repository:** [Insert your GitHub repository URL here]

## Project Overview

This assignment demonstrates the four major Object-Oriented Programming (OOP) principles using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is organised in its own folder and contains PHP source files and a test program.

## Requirements

- PHP 8.3 or later
- Visual Studio Code or another code editor
- PowerShell or a terminal

## How to Run the Programs

Open the terminal in the main assignment folder and run each question separately:

**Question 1 – Encapsulation**
```bash
php q1-encapsulation/index.php
```

**Question 2 – Inheritance**
```bash
php q2-inheritance/index.php
```

**Question 3 – Polymorphism**
```bash
php q3-polymorphism/index.php
```

**Question 4 – Abstraction**
```bash
php q4-abstraction/index.php
```

---

## Question 1: Encapsulation

### Overview
This question implements a `StudentRecord` class to demonstrate encapsulation.

The class uses private properties to protect student information and provides public methods to access and modify the information safely.

### Main Features
- Validates student ID and student name.
- Adds course scores.
- Prevents duplicate course entries.
- Validates course codes and scores.
- Calculates the average score.
- Determines grades using the grading scale.
- Prevents direct access to private properties.
- Uses a readonly student ID.

### Explanation

**1. Difference between private and readonly**

A private property can only be accessed directly within the class where it is declared. A readonly property can be assigned only once and cannot be changed after initialisation.

**2. Why is student ID public readonly while scores are private?**

The student ID is public readonly because it should be accessible but must not be changed after it is assigned. Scores are private to prevent direct modification and ensure that score validation is performed through the class methods.

### Testing
The program tests valid scores, invalid scores, duplicate courses, invalid course codes, empty names, private property access and readonly property modification.

The tests confirm that the class protects student information and performs the required calculations.

---

## Question 2: Inheritance

### Overview
This question demonstrates inheritance through a product management system.

The `Product` class serves as the parent class, while `FoodItem` and `ElectronicItem` inherit from it. `SmartPhone` further extends `ElectronicItem`.

### Main Features
- Uses a parent class to provide common product information.
- Uses inheritance to reuse properties and methods.
- Implements method overriding for additional product details.
- Applies discounts to products.
- Checks food expiry dates.
- Demonstrates the `instanceof` operator.
- Uses final methods to prevent overriding.

### Explanation

**1. Why can SmartPhone access name but not sku?**

The name property is protected, so it can be accessed by the child classes. The SKU property is private, so it can only be accessed directly inside the Product class. The child class can still retrieve the SKU through the public `getSku()` method.

**2. What happens when a child class overrides a final method?**

PHP produces a fatal error because a final method cannot be overridden by a child class. This prevents child classes from changing the implementation of that method.

### Testing
The program tests food expiry dates, product summaries, smartphone inheritance, discount application and parent-class relationships.

It also tests the restriction on overriding the final `getSku()` method.

---

## Question 3: Polymorphism

### Overview
This question demonstrates polymorphism using different payment methods.

The `PaymentMethod` interface defines a common structure that is implemented by four payment classes.

### Payment Classes
- `MobileMoney`
- `CardPayment`
- `CashPayment`
- `BankTransfer`

### Main Features
- Mobile Money charges a 1% fee.
- Card Payment charges a 2.5% fee.
- Cash Payment has no fee.
- Bank Transfer charges a fixed GHS 3.50 fee.
- Mobile Money validates phone numbers.
- Card Payment displays only the last four digits.
- A common `checkout()` function processes all payment types.

### Explanation

**1. How does polymorphism work in this program?**

Polymorphism allows objects from different classes to be treated through the same interface. The checkout function accepts any object implementing `PaymentMethod` and calls its methods without needing to know the specific payment class.

**2. How can a gift voucher payment method be added?**

A `GiftVoucher` class can be created that implements the `PaymentMethod` interface. It would provide its own `getName()` and `getFee()` methods. The existing checkout function could process it without needing to be rewritten.

### Testing
Each payment method is tested using a payment amount of GHS 200.

The total fees from all four payment methods are GHS 10.50.

An invalid mobile money phone number is also tested to demonstrate exception handling.

---

## Question 4: Abstraction, Interfaces and Traits

### Overview
This question demonstrates abstraction using a report generation system.

It uses an interface, a trait, an abstract parent class and two concrete exporter classes.

### Main Components

- `Exportable`: Defines the methods required by report exporters.
- `Timestampable`: Provides a reusable method for adding a generation date.
- `ReportExporter`: Abstract class containing the common report export process.
- `CsvExporter`: Generates CSV reports.
- `MarkdownExporter`: Generates Markdown reports.

### Main Features
- Generates CSV reports.
- Generates Markdown reports.
- Formats report headings and rows.
- Displays the number of records.
- Adds a generation date.
- Saves reports in an output folder.
- Prevents direct instantiation of the abstract class.

### Explanation

**1. Difference between final and abstract**

An abstract class or method is designed to be extended or implemented by child classes. A final method cannot be overridden by child classes.

**2. Difference between an interface, abstract class and trait**

- An interface defines methods that implementing classes must provide.
- An abstract class provides a common structure and can contain both implemented and abstract methods.
- A trait allows methods to be reused across different classes without requiring inheritance.

### Testing
The program generates reports using three student records and saves the files in the output folder:

- `student_results.csv`
- `student_results.md`

It also tests that the abstract `ReportExporter` class cannot be instantiated directly.

---

## AI Assistance Declaration

AI tools were used as learning and development support during this assignment. They assisted with understanding OOP concepts, suggesting code structures, explaining PHP syntax and helping identify and correct programming errors.

The code was reviewed, run and tested during development to understand how the different classes, methods and OOP principles work.

## Conclusion

This assignment demonstrates the application of Object-Oriented Programming principles in PHP. Through the four questions, it covers data protection, code reuse, flexible method implementation and abstraction. The practical tests demonstrate how these principles can be applied when developing organised and reusable software.

## Test Results Summary

### Question 1 – Encapsulation
- Successfully created a student record.
- Validated course codes and scores.
- Rejected duplicate courses and invalid scores.
- Calculated an average of 76.67.
- Confirmed private and readonly property restrictions.

### Question 2 – Inheritance
- Successfully tested FoodItem, ElectronicItem and SmartPhone.
- Confirmed food expiry-date checks.
- Applied a 10% smartphone discount.
- New smartphone price: GHS 4,050.
- Confirmed inheritance using instanceof.
- Confirmed that final methods cannot be overridden.

### Question 3 – Polymorphism
- Successfully tested all four payment methods.
- Mobile Money fee: GHS 2.00.
- Card Payment fee: GHS 5.00.
- Cash Payment fee: GHS 0.00.
- Bank Transfer fee: GHS 3.50.
- Total fees: GHS 10.50.
- Confirmed invalid phone number validation.

### Question 4 – Abstraction
- Successfully generated CSV and Markdown reports.
- Generated reports containing three student records.
- Confirmed the record count and generation date.
- Successfully saved both report files.
- Confirmed that an abstract class cannot be instantiated.