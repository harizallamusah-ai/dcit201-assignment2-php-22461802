# DCIT 201 – Programming I
## Assignment 2: Object-Oriented Programming Principles in PHP

**Name:** Musah Harizalla Bansua  
**Student ID:** 22461802  
**Repository:** https://github.com/YOUR-GITHUB-USERNAME/dcit201-assignment2-php-22461802

> Replace `YOUR-GITHUB-USERNAME` with your actual GitHub username after creating the public repository.

## Requirements

- PHP 8.1 or later (PHP 8.1 is required for the backed enum in Question 3).
- Run the commands from the project root folder.

## How to run each question

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1 – Encapsulation

### Output

```text
Student: Musah Harizalla Bansua
Student ID: 22461802

Adding scores:
bool(true)
bool(true)
bool(true)

Rejected entries:
bool(false)
bool(false)
bool(false)

Course count: 3
Average: 76.33
DCIT 201 grade: A
MATH 121 grade: B+
Unknown course grade: N/A

Testing empty name:
Caught: Name cannot be empty.

Testing private scores:
Caught: Cannot access private property StudentRecord::$scores

Testing readonly student ID:
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### In your README: private vs readonly

`private` is an access modifier. It means a property or method can only be accessed directly from inside the class where it is declared. The private `$scores` property protects the student's scores from being changed directly outside the class. Scores must be added through `addScore()`, which validates the course code, score and duplicate entries.

`readonly` means that a property can be initialized once and cannot be reassigned after initialization. The public readonly `$studentId` can be read from outside the class, but it cannot be changed after the object is created.

The student ID is public and readonly because other parts of the program need to read it, but it must remain unchanged. The scores are private because they must be protected and controlled through validation methods.

## Question 2 – Inheritance

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-12-01
Milk 1L (FD-002) - GHS 18.50 | Expires: 2027-06-30
Bluetooth Speaker (EL-001) - GHS 250.00 | Warranty: 12 months
Samsung Galaxy (PH-001) - GHS 3500.00 | Warranty: 24 months | Storage: 256GB

Is first food item expired? Yes
Is second food item expired? No

Phone before discount: Samsung Galaxy (PH-001) - GHS 3500.00 | Warranty: 24 months | Storage: 256GB
Phone after 10% discount: Samsung Galaxy (PH-001) - GHS 3150.00 | Warranty: 24 months | Storage: 256GB

Is SmartPhone a Product? Yes
SmartPhone parent class: ElectronicItem
```

### In your README: why SmartPhone can use `$this->name` but not `$this->sku`

`$name` is protected in the Product class. A protected property can be accessed inside the class and its child classes. SmartPhone inherits through ElectronicItem from Product, so it can access `$this->name`.

`$sku` is private in Product. A private property can only be accessed directly inside Product, not inside child classes such as SmartPhone. A child class can obtain the SKU through the public `getSku()` method instead.

### Overriding the final getSku() method

The separate file `override-error.php` intentionally attempts to override `getSku()`. Run it separately:

```bash
php q2-inheritance/override-error.php
```

Expected error (wording can vary slightly by PHP version):

```text
Fatal error: Cannot override final method Product::getSku()
```

The error occurs because `getSku()` is declared `final` in Product. A final method cannot be overridden by a child class. This protects the method's implementation and ensures that subclasses use the original method.

**Implementation note:** `getSku()` and `getPrice()` are final. `getSummary()` is deliberately not final because the question also requires FoodItem, ElectronicItem and SmartPhone to extend the summary. Declaring `getSummary()` final would contradict those subclass requirements.

## Question 3 – Polymorphism

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Testing invalid mobile money number:
Caught: Phone number must be 10 digits and start with 0.
```

### In your README: how checkout() supports different objects

The `checkout()` function accepts any object that implements the `PaymentMethod` interface. Each payment class provides its own implementation of `getName()` and `getFee()`. When `checkout()` calls these methods, PHP runs the implementation belonging to the actual object supplied. This is polymorphism: one common interface allows different objects to respond in their own way.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod` and defines `getName()` and `getFee()`. I would add a GiftVoucher object to the payments array. I would not need to change the existing `checkout()` function because it already accepts every valid `PaymentMethod` object.

## Question 4 – Abstraction

### Output

```text
CSV REPORT
"Student","DCIT 201","MATH 121"
"Ama Mensah","85","78"
"Kojo Asare","72","81"
"Esi Owusu","90","88"
Records: 3
Generated on 2026-12-28

MARKDOWN REPORT
# Student Lab Scores

| Student | DCIT 201 | MATH 121 |
| --- | --- | --- |
| Ama Mensah | 85 | 78 |
| Kojo Asare | 72 | 81 |
| Esi Owusu | 90 | 88 |

**Records:** 3
Generated on 2026-12-28

Saved CSV: [path to q4-abstraction/output/student_scores.csv]
Saved Markdown: [path to q4-abstraction/output/student_scores.md]

Testing abstract class:
Caught: Cannot instantiate abstract class ReportExporter
```

The exact saved file paths depend on the computer and folder location.

### In your README: final and abstract methods

The `export()` method is final because the main export process must remain consistent. It always obtains the column names, formats the header, processes each row and adds the footer. Subclasses should not replace this overall process.

The `formatHeader()` and `formatRow()` methods are abstract because different exporters need different formatting. CsvExporter uses comma-separated values, while MarkdownExporter uses Markdown table formatting. Each concrete subclass must provide its own implementation.

### Interface, abstract class and trait

- **Interface (`Exportable`):** Defines the methods that every exportable class must provide: `export()` and `getFileExtension()`. It establishes a common contract.
- **Abstract class (`ReportExporter`):** Provides shared report-exporting structure and common functionality. It also declares abstract formatting methods that child classes must implement. It cannot be instantiated directly.
- **Trait (`Timestampable`):** Provides reusable functionality through the `stamp()` method. It allows classes to reuse the timestamp logic without needing to inherit from another class.

## AI tool declaration

I used ChatGPT to help prepare an initial version of the PHP code, explain OOP concepts, clarify the assignment requirements and understand possible error messages. I reviewed and tested the code, and I am responsible for understanding and demonstrating the submitted work.

## Git commit record

The repository should contain at least five commits. Suggested commit sequence:

1. `Initial commit: add assignment structure and README`
2. `Q1: implement StudentRecord encapsulation`
3. `Q2: implement product inheritance hierarchy`
4. `Q3: implement polymorphic payment methods`
5. `Q4: implement report exporters and output files`
6. `README: add test outputs and OOP explanations`

