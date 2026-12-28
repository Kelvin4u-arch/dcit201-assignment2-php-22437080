# DCIT 201 Assignment 2 - PHP

**Name:** Agyapong Kelvin Agyei
**Student ID:** 22437080
**Repository:** https://github.com/kelvin4u-arch/dcit201-assignment2-php-22437080

## How to run

Needs PHP 8.1 or later. From the top folder:

```
cd q1-encapsulation && php index.php
cd ../q2-inheritance && php index.php
cd ../q3-polymorphism && php index.php
cd ../q4-abstraction && php index.php
```

## Question 1: Encapsulation

### Output

```
Record: 22437080, Agyapong Kelvin Agyei 
Average with no scores: 0

-- Adding scores --
DCIT 201, 85: added
DCIT 203, 72.5: added
MATH 223, 44: added
DCIT 205, 120 (above 100): rejected
DCIT 205, -5 (below 0): rejected
DCIT 201, 90 (duplicate): rejected
dcit201, 60 (bad format): rejected

-- Results --
Courses: 3
Score for DCIT 201: 85
Average: 67.17
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: F
Grade for STAT 111: N/A

-- Cases that should fail --
Empty name: Name cannot be empty.
Short ID: Student ID must be exactly 8 digits.
Reading $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId
```

### private and readonly

`private` controls **who can access** a property: only code inside the class that declares it. That code can still change the value.

`readonly` controls **how often it can be written**: it is set once and can never be changed, even by the class itself.

`$studentId` is public and readonly because other code needs to read it, but it must never change. `$scores` is private because it does change (scores get added), and every change must go through `addScore()`, which checks it. If `$scores` were public, anyone could put in a score of 500.

## Question 2: Inheritance

### Output

```
-- Summaries --
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 18.50, expires 2026-11-15
Electric Kettle (EL-001) - GHS 150.00, 12 months warranty
TECNO Spark (PH-001) - GHS 1,800.00, 12 months warranty, 128GB storage

-- Expiry check on 2026-12-27 --
FD-001: not expired
FD-002: expired

-- 10% discount on the phone --
TECNO Spark (PH-001) - GHS 1,620.00, 12 months warranty, 128GB storage
SKU: PH-001, price: 1,620.00

-- Class relationships --
Phone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

-- Cases that should fail --
150% discount: Discount must be from 0 to 100.
Reading $sku: Cannot access private property Product::$sku
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected`, so the class and all its subclasses can use it, including `SmartPhone`, which is two levels below `Product`. `$sku` is `private`, so only code written inside `Product` can use it. `SmartPhone` gets the SKU through `getSku()`.

### Overriding getSku() in FoodItem

I added a `getSku()` method to `FoodItem` and ran `php index.php`:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 29
```

`getSku()` is declared `final` in `Product`, which means no subclass may replace it. PHP stops before running the program. This guarantees that every product returns its SKU the same way.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50

-- Cases that should fail --
12345: Phone number must be 10 digits starting with 0.
1241234567: Phone number must be 10 digits starting with 0.
02412345678: Phone number must be 10 digits starting with 0.
```

### How checkout() gives different results

`checkout()` accepts any object that implements `PaymentMethod`. It only calls `getName()` and `getFee()`. Each class has its own version of those methods, and PHP runs the version belonging to the object that was passed in. So the code in `checkout()` stays the same while the result changes.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod` with its own `getName()` and `getFee()`, then create an object of it where payments are chosen (and `require_once` its file). I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```
Student ID,Name,Score
10000001,Ama Mensah,88
10000002,Kofi Boateng,74
10000003,Esi Owusu,91
Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 88 |
| 10000002 | Kofi Boateng | 74 |
| 10000003 | Esi Owusu | 91 |

Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.md

-- Case that should fail --
Cannot instantiate abstract class ReportExporter
```

### Why export() is final but formatHeader() and formatRow() are abstract

`export()` holds the order of the steps: header, rows, footer. That order is the same for every report, so it is `final` to stop a subclass changing it. The formatting of the header and rows differs between CSV and Markdown, so those methods are `abstract`: the parent does not implement them, and every concrete subclass must.

### Interface, abstract class and trait

- **Interface (`Exportable`)**: a contract that says what an exporter can do, with no code. `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`)**: a shared base with properties and common code, leaving the differences to subclasses. It cannot be instantiated.
- **Trait (`Timestampable`)**: a reusable piece of code (`stamp()`) that any class can include, without needing to share a parent.

## Use of AI

I used Claude and Gemini for this assignment. Both AI tools helped me throughout the assignment by explaining errors, some terms and also helped me understand some concepts in php.
