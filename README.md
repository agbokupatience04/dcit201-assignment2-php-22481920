# DCIT 201 Assignment 2 – PHP Object-Oriented Programming

## Student Information

- *Full Name:* Agboku Patience
- *Student ID:* 22481920
- *Programme:* Mathematics and Computer Science
- *Repository:* https://github.com/agbokupatience04/dcit201-assignment2-php-22481920

## Project Description

This project demonstrates the four major object-oriented programming concepts in PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in its own folder, with a separate test program.

## Requirements

- PHP 8.2 or later
- Git
- PhpStorm or another PHP development environment

## How to Run the Programs

Open the terminal in the project root directory and run the following commands.

### Question 1 – Encapsulation

bash
php q1-encapsulation/index.php


### Question 2 – Inheritance

bash
php q2-inheritance/index.php


### Question 3 – Polymorphism

bash
php q3-polymorphism/index.php


### Question 4 – Abstraction

bash
php q4-abstraction/index.php

## Program Outputs

### Question 1 – Encapsulation

text
STUDENT ACADEMIC RECORD
----------------------
Student ID: 22481920
Student Name: Patience Agboku

ADDING COURSE SCORES
DCIT 201: bool(true)
MATH 121: bool(true)
STAT 111: bool(true)

TESTING INVALID SCORES AND COURSES
Score above 100: bool(false)
Duplicate course: bool(false)
Invalid course code: bool(false)

ACADEMIC SUMMARY
Number of courses: 3
Average score: 85
DCIT 201 Grade: A
MATH 121 Grade: B+
STAT 111 Grade: A
Unregistered course Grade: N/A

TESTING EMPTY NAME
Empty name rejected: Name cannot be empty.

TESTING PRIVATE PROPERTY
Private scores cannot be accessed externally.

TESTING READONLY PROPERTY
Student ID cannot be changed.


### Question 2 – Inheritance

text
CAMPUS SHOP PRODUCT RECORDS
===========================

FOOD ITEMS
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-06-30
Milk Powder 1kg (FD-002) - GHS 85.00 | Expiry Date: 2027-12-31

EXPIRY CHECK
Jasmine Rice expired: bool(true)
Milk Powder expired: bool(false)

ELECTRONIC ITEMS
Samsung Smart TV (EL-001) - GHS 2500.00 | Warranty: 12 months
Samsung Galaxy A55 (EL-002) - GHS 3500.00 | Warranty: 24 months | Storage: 256 GB

APPLYING SMARTPHONE DISCOUNT
Before discount:
Samsung Galaxy A55 (EL-002) - GHS 3500.00 | Warranty: 24 months | Storage: 256 GB
After 10% discount:
Samsung Galaxy A55 (EL-002) - GHS 3150.00 | Warranty: 24 months | Storage: 256 GB

INHERITANCE CHECK
Is SmartPhone a Product? bool(true)
Is SmartPhone an ElectronicItem? bool(true)
SmartPhone direct parent class: ElectronicItem


### Question 3 – Polymorphism

text
CAMPUS SHOP PAYMENT CHECKOUT
============================

PAYMENT DETAILS
Payment Method: Mobile Money (MTN) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Payment Method: Card Payment (****3456) | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Payment Method: Cash Payment | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Payment Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL FEES COLLECTED: GHS 10.50

TESTING INVALID MOBILE MONEY NUMBER
Invalid phone number rejected: Phone number must contain exactly 10 digits and start with 0.


### Question 4 – Abstraction

text
REPORT EXPORT SYSTEM
====================

CSV REPORT
Name,Course,Score
Patience,DCIT 201,85
John,MATH 121,78
Mary,STAT 111,92
Total Records: 3
Generated on [actual date]

MARKDOWN REPORT
# Student Academic Report

| Name | Course | Score |
| --- | --- | --- |
| Patience | DCIT 201 | 85 |
| John | MATH 121 | 78 |
| Mary | STAT 111 | 92 |
Total Records: 3
Generated on [actual date]

SAVING REPORTS
CSV saved to: output/student-report.csv
Markdown saved to: output/student-report.md

TESTING ABSTRACT CLASS
Abstract class cannot be instantiated.

## Theoretical Questions and Explanations

### Question 1 – Encapsulation

*1. What is the difference between private and readonly properties?*

A private property can only be accessed directly within the class where it is declared. A readonly property can be initialized once and cannot be changed after initialization.

*2. Why is studentId public readonly while scores are private?*

The student ID is public readonly because it should be accessible outside the class but should not be changed after it has been assigned. The scores are private because they should only be managed through the class methods. This protects the academic records from unauthorized changes.

### Question 2 – Inheritance

*1. Why can SmartPhone access $this->name but not $this->sku?*

The name property is protected, so it can be accessed by the Product class and its child classes, including SmartPhone. However, sku is private, meaning it can only be accessed directly within the Product class. Child classes must use the public getSku() method to obtain the SKU.

*2. What happens when you try to override getSku() in FoodItem?*

PHP produces a fatal error because getSku() is declared final in Product. A final method cannot be overridden by a child class. This prevents subclasses from changing the original implementation.

### Question 3 – Polymorphism

*1. Explain polymorphism in your checkout system.*

Polymorphism allows different classes to respond to the same method calls in different ways. In my checkout system, MobileMoney, CardPayment, CashPayment and BankTransfer all implement the PaymentMethod interface. Each class provides its own getName() and getFee() methods. The same checkout() function can therefore process all four payment methods without checking their individual class types.

*2. How would you add a new GiftVoucher payment method?*

I would create a new GiftVoucher class that implements the PaymentMethod interface. The class would provide its own getName() and getFee() methods. The existing checkout() function would not need to be changed because it already accepts any object that implements PaymentMethod.

### Question 4 – Abstraction

*1. Why is export() final while formatHeader() and formatRow() are abstract?*

The export() method is final to ensure that all report exporters follow the same export process. The formatHeader() and formatRow() methods are abstract because different exporters need different ways of formatting their headings and records. Each child class must provide its own implementation.

*2. Explain the difference between an interface, an abstract class and a trait.*

An interface defines a contract that implementing classes must follow by providing the required methods.

An abstract class provides a common foundation for related classes. It can contain implemented methods, properties and abstract methods that child classes must complete.

A trait provides reusable methods that can be included in different classes without requiring inheritance.

In this project, Exportable defines the required export methods, ReportExporter provides the common export process, and Timestampable provides the reusable stamp() method.

## AI Use Statement

I used ChatGPT as a learning and support tool while working on this assignment. It helped me understand PHP object-oriented programming concepts, identify errors, and improve my understanding of encapsulation, inheritance, polymorphism and abstraction.

I reviewed, tested and worked through the code as part of my learning process.

