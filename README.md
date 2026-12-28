# dcit201-assignment2-php--22488710-
Assignment 2: Object-Oriented Programming in PHP

Agyemang Raphael Duah
22488710
https://github.com/RaphGee/dcit201-assignment2-php--22488710-

PHP 8.1 or newer is needed. Run each question's commands from the repository's top folder.

Question 1: Student Academic Record
How to run
cd Q1
php index.php
Output
Student: Ama Mensah (11012345)
DCIT 201, 85: added
DCIT 203, 77: added
MATH 223, 62: added
DCIT 205, 120 (above 100): rejected
DCIT 201, 90 (duplicate): rejected
dcit201, 70 (bad code): rejected
Courses: 3
Average: 74.67
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for STAT 111: N/A
Empty name: Name cannot be empty.
Reading scores: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
In your README

private controls who can access a property: only code inside the class. readonly controls whether it can change: once it has a value, it cannot be changed. The class's own methods can still change a private property, but not a readonly one.

$studentId is public readonly because other code needs to read it, but a student's ID should never change after the record is created. $scores is private so that outside code cannot add or edit scores directly and skip the checks in addScore(). It is not readonly because the class needs to add new scores to the array.

Question 2: Campus Shop Products
How to run
cd Q2
php index.php
Output
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-12-31
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-30
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2,000.00 | Warranty: 24 months | Storage: 128 GB

Today: 2026-12-28
Rice expired? No
Milk expired? Yes

After 10% discount:
Galaxy A15 (PH-001) - GHS 1,800.00 | Warranty: 24 months | Storage: 128 GB

SmartPhone instanceof Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
In your README

SmartPhone can use $this->name because $name is protected in Product, so subclasses can access it. It cannot use $this->sku to read the SKU because $sku is private, so only code inside Product can access it. SmartPhone can still get the value by calling getSku().

I tried to override getSku() by adding this to FoodItem:

php
public function getSku(): string
{
    return "TEST";
}

Error:

PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 28

getSku() is declared final in Product, so no subclass is allowed to override it. This ensures every product returns its real SKU.

Question 3: Checkout Payment Methods
How to run
cd Q3
php index.php
Output
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
In your README

checkout() accepts any object that implements PaymentMethod and calls its getName() and getFee() methods. Each class has its own version of these methods, and PHP chooses which one to run from the object passed in while the program is running. The code in checkout() stays the same, but the name, fee and total differ. This is run-time polymorphism.

To support a gift voucher, I would add a new class, GiftVoucher, that implements PaymentMethod with its own getName() and getFee(). In index.php, I would include its file and create a GiftVoucher object. I would not need to change checkout(), the PaymentMethod interface or the other payment classes.

Question 4: Report Exporters
How to run
cd Q4
php index.php
Output
Student ID,Name,Score
11012345,Ama Mensah,85
11023456,Kofi Boateng,72
11034567,Esi Owusu,64
Records: 3 | Generated on 2026-12-28

Saved: output/lab_scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 11012345 | Ama Mensah | 85 |
| 11023456 | Kofi Boateng | 72 |
| 11034567 | Esi Owusu | 64 |

Records: 3 | Generated on 2026-12-28

Saved: output/lab_scores.md

Cannot instantiate abstract class ReportExporter
 
In your README
export() is final because every report must follow the same steps: header, rows, then footer. A subclass cannot override it and change that order. formatHeader() and formatRow() are abstract because CSV and Markdown format these differently, so each concrete subclass must write its own.

The interface, Exportable, states what an exporter can do: export() and getFileExtension(). It lets saveReport() work with any class that provides them. The abstract class, ReportExporter, holds what the exporters share: the title, the date, the footer and the export steps. It cannot be instantiated. The trait, Timestampable, provides the reusable stamp() method and can be added to unrelated classes without making them share a parent.

