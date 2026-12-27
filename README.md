# DCIT 201 Assignment 2: OOP in PHP

**Name:** Osei Derrick Mensah
**Student ID:** 22484814
**Repository:** (https://github.com/Derrick-Osei/dcit201-assignment2-php-22484814)

## How to run

I run each question from the main folder:

    php q1-encapsulation/index.php
    php q2-inheritance/index.php
    php q3-polymorphism/index.php
    php q4-abstraction/index.php

## Question 1: Encapsulation

### My output

```
Student: Osei Derrick Mensah (22484814)
Average with no scores: 0

-- Valid scores --
DCIT 201: added
MATH 223: added
STAT 111: added

-- Invalid scores --
Above 100: rejected
Below 0: rejected
Duplicate course: rejected
Bad course code: rejected

-- Results --
Score for DCIT 201: 85
Course count: 3
Average: 73.83
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for STAT 111: C
Grade for UGRC 210: N/A

-- Errors --
Student ID must be exactly 8 digits.
Name cannot be empty.
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId

```

### My answer

I used private for $scores so nothing outside my class can reach it. The only way to add a score is through addScore(), which checks it first. readonly is about changing a value, not seeing it. I made $studentId public and readonly because it is fine to read a student's ID, but it should never change.

## Question 2: Inheritance

### My output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
LED TV 43in (EL-001) - GHS 2,500.00, warranty 24 months
Galaxy A15 (SP-001) - GHS 1,800.00, warranty 12 months, 128 GB storage

Rice expired? No
Milk expired? Yes

After 10% discount:
Galaxy A15 (SP-001) - GHS 1,620.00, warranty 12 months, 128 GB storage

Phone is a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

Discount must be from 0 to 100.

```

### My answer

SmartPhone can use $this->name because I made it protected, so child classes get access to it. It cannot use $this->sku because that is private, so only Product can use it.

When I tried to override getSku() in FoodItem, I got this error:

```
Fatal error: Cannot override final method Product::getSku() in /Users/oseiderrickmensah/dcit201-assignment2-php-22484814/q2-inheritance/Products.php on line 40
```

This is because I marked getSku() as final in Product, so a child class is not allowed to replace it.

## Question 3: Polymorphism

### My output

```
Amount: GHS 200.00 | Mobile Money (MTN, 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50
Phone number must be 10 digits starting with 0.

```

### My answer

My checkout() function only calls getName() and getFee(). Each payment class answers these in its own way, so I get a different result without changing checkout(). To add a gift voucher, I would create a new class that implements PaymentMethod. I would not need to change checkout() or the other classes.

## Question 4: Abstraction

### My output

```
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,91
Records: 3. Generated on 2026-12-27

Saved to: /Users/oseiderrickmensah/dcit201-assignment2-php-22484814/q4-abstraction/output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 91 |

Records: 3. Generated on 2026-12-27

Saved to: /Users/oseiderrickmensah/dcit201-assignment2-php-22484814/q4-abstraction/output/lab-scores.md

Cannot instantiate abstract class ReportExporter

```

### My answer

I made export() final so the order stays the same: header, rows, then footer. formatHeader() and formatRow() are abstract because CSV and Markdown write them differently. The interface lists what an exporter must do, the abstract class holds the code both exporters share, and the trait adds the timestamp.

## Use of AI

I used Claude (an AI tool by Anthropic). It explained the assignment, helped me install PHP, guided me through the PHP code and test files, and also guided me through running and committing them. I created the files, ran the tests and made the commits
