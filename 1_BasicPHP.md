# 🐘 1. พื้นฐานการเขียนโปรแกรมภาษา PHP และการเชื่อมต่อฐานข้อมูล MySQL  

## สารบัญ
1. [การเตรียมเครื่องมือสำหรับพัฒนา PHP](#-1-การเตรียมเครื่องมือสำหรับพัฒนา-php)
2. [พื้นฐานภาษา PHP (Basic PHP)](#-2--พื้นฐานภาษา-php-php-basic)
3. [ฟังก์ชันในภาษา PHP (PHP Functions)](#-3--ฟังก์ชันในภาษา-php-php-functions)
4. [พื้นฐาน PHP กับฐานข้อมูล MySQL](#-4-พื้นฐาน-php-กับฐานข้อมูล-mysql)
5. [พื้นฐาน RESTful API ด้วย PHP และ MySQL](#-5-พื้นฐาน-restful-api-ด้วย-php-และ-mysql)

---

## 📦 1. การเตรียมเครื่องมือสำหรับพัฒนา PHP
1. ติดตั้งโปรแกรม Visual Studio Code หรือ PHPStorm เป็น IDE สำหรับเขียนโค้ด PHP พร้อมส่วนขยายที่เกี่ยวข้อง
2. ติดตั้งโปรแกรม XAMPP / WAMP / MAMP เพื่อสร้าง Local Server ที่มี Apache, MySQL, PHP
3. ติดตั้ง Composer สำหรับจัดการ dependencies ของ PHP
4. ติดตั้ง Git สำหรับการจัดการเวอร์ชันของโค้ด
5. ติดตั้ง Postman สำหรับทดสอบ API (ถ้าจำเป็น)

### 1.1 การติดตั้ง IDE (Visual Studio Code)
- ดาวน์โหลด Visual Studio Code ได้ที่ https://code.visualstudio.com/
- ติดตั้งและเปิดโปรแกรม
- ติดตั้งส่วนขยายที่จำเป็น เช่น PHP Intelephense, PHP Debug, และอื่นๆ
> แนะนำส่วนขยาย:
> - Material Icon Theme by Philipp Kief
> - phpfmt by kokororin
> - PHP InteliSense by Damjan Cvetko
> - AutoFileName by JerryHong
> - One Dark Pro by binaryify 

### 1.2 การติดตั้ง XAMPP
- ดาวน์โหลด XAMPP ได้ที่ https://www.apachefriends.org/index.html
- เลือกเวอร์ชันที่รองรับ PHP 8.x หรือสูงกว่า
- ติดตั้งและตั้งค่า Apache และ MySQL ให้ทำงานอัตโนมัติ
- ทดสอบการทำงานโดยเปิดเบราว์เซอร์และเข้าไปที่ `http://localhost`

> กำหนดโฟลเดอร์สำหรับเก็บโปรเจกต์ PHP ของคุณในโฟลเดอร์ `htdocs` ภายในโฟลเดอร์ XAMPP
> กำหนด environment variables สำหรับ PHP (ถ้ายังไม่ได้ตั้งค่า):
> - Windows: เพิ่ม `C:\xampp\php` ใน PATH
> - macOS/Linux: เพิ่ม `export PATH="/Applications/XAMPP/xamppfiles/bin:$PATH"` ในไฟล์ `.bash_profile` หรือ `.zshrc`

> กำหนด environment variables สำหรับ MySQL (ถ้ายังไม่ได้ตั้งค่า):
> - Windows: เพิ่ม `C:\xampp\mysql\bin` ใน PATH
> - macOS/Linux: เพิ่ม `export PATH="/Applications/XAMPP/xamppfiles/bin:$PATH"` ในไฟล์ `.bash_profile` หรือ `.zshrc`

เช็คการติดตั้ง PHP และ MySQL โดยเปิด Command Prompt หรือ Terminal แล้วพิมพ์คำสั่ง:
```bash
php -v
mysql --version
```

### 1.3 การติดตั้ง Composer
- ดาวน์โหลด Composer ได้ที่ https://getcomposer.org/download/
- รันไฟล์ติดตั้งและทำตามขั้นตอน
- ทดสอบการติดตั้งโดยเปิด Command Prompt หรือ Terminal แล้วพิมพ์ `composer --version`

### 1.4 การติดตั้ง Git
- ดาวน์โหลด Git ได้ที่ https://git-scm.com/downloads
- ติดตั้งและตั้งค่า Git บนเครื่องของคุณ
- ทดสอบการติดตั้งโดยเปิด Command Prompt หรือ Terminal แล้วพิมพ์ `git --version`

### 1.5 การติดตั้ง Postman
- ดาวน์โหลด Postman ได้ที่ https://www.postman.com/downloads/
- ติดตั้งและเปิดโปรแกรม
- ใช้ Postman สำหรับทดสอบ API ในการพัฒนาเว็บแอปพลิเคชัน

---

## 📘 2 : พื้นฐานภาษา PHP (Basic PHP)

### 🔹 โครงสร้างของภาษา PHP (PHP Structure)

> PHP (Hypertext Preprocessor) เป็นภาษาโปรแกรมแบบ Open Source ที่นิยมใช้ในการพัฒนาเว็บแอปพลิเคชันแบบไดนามิก  
> โดยสามารถฝังโค้ด PHP ภายใน HTML ได้โดยตรง

#### องค์ประกอบสำคัญของภาษา PHP
- **ไวยากรณ์ (Syntax)** : คล้ายกับภาษา C  
- **ตัวแปร (Variable)** : ใช้สำหรับเก็บข้อมูล  
- **ประเภทข้อมูล (Datatype)** : รองรับ integer, float, string, array, object  
- **โครงสร้างควบคุม (Control Structure)** : เช่น if, else, for, while  
- **ฟังก์ชัน (Function)** : ใช้รวมคำสั่งที่ทำงานซ้ำกัน  
- **คลาส (Class)** : ใช้สำหรับสร้างวัตถุ (Object)  
- **โอเปอเรเตอร์ (Operator)** : เช่น +, -, *, /, ==, !=, &&, ||  
- **Namespaces** : สำหรับจัดระเบียบโค้ด  
- **Composer** : ตัวจัดการ dependencies  
- **Frameworks** : ช่วยให้พัฒนาเว็บแอปได้รวดเร็วและเป็นมาตรฐาน  

#### ตัวอย่างโค้ด PHP เบื้องต้น
สร้างโปรเจกต์ PHP ใหม่ในโฟลเดอร์ `htdocs` ของ XAMPP ชื่อโฟลเดอร์ว่า `php-basic` และสร้างไฟล์ `hello.php`

```php
<?php
    // แสดงข้อความ "Hello, World!" บนหน้าเว็บ
    echo "Hello, World!<br>";

    $name = "John Doe";
    $age = 30;

    echo "Hello, $name!, You are $age years old.<br>";

    if ($age >= 18) {
        echo "You are an adult.<br>";
    } else {
        echo "You are a minor.";
    }
?>
```

การรันโค้ด PHP ในคอมมานด์ไลน์:
```bash
php hello.php
```

การรันโค้ด PHP ผ่านเว็บเบราว์เซอร์:
```
php -S localhost:8000
```
เปิดเบราว์เซอร์และไปที่ URL: `http://localhost:8000/hello.php`

### 🔹 ตัวแปรในภาษา PHP (PHP Variable)

- การประกาศตัวแปรใน PHP ต้องขึ้นต้นด้วยเครื่องหมาย `$`  
- ชื่อตัวแปรต้องขึ้นต้นด้วยตัวอักษรหรือเครื่องหมายขีดล่าง `_`
- ชื่อตัวแปรไม่ควรขึ้นต้นด้วยตัวเลข และไม่ควรมีช่องว่าง

ตัวอย่างการประกาศตัวแปรใน PHP:
สร้างไฟล์ `variables.php` ในโฟลเดอร์ `php-basic` และเพิ่มโค้ดต่อไปนี้:

```php
<?php
    $name = "John Doe";
    $age = 30;
    $is_admin = true;

    echo "Name: " . $name . "<br>";
    echo "Age: " . $age . "<br>";
    echo "Is Admin: " . ($is_admin ? "Yes" : "No") . "<br>";
?>
```

### 🔹 ประเภทข้อมูลในภาษา PHP (PHP Data Types)

1. Integer (จำนวนเต็ม)
2. Float (จำนวนทศนิยม)
3. String (ข้อความ)
4. Boolean (ค่าความจริง: true/false)
5. Array (อาเรย์)
6. Object (วัตถุ)
7. NULL (ค่าที่ไม่มีค่า)

ตัวอย่างการใช้งานประเภทข้อมูลใน PHP:
สร้างไฟล์ `data_types.php` ในโฟลเดอร์ `php-basic` และเพิ่มโค้ดต่อไปนี้:

```php
<?php
    $boolean = true; // Boolean
    $integer = 42; // Integer
    $float = 3.14; // Float
    $string = "Hello, World!"; // String
    $array = array("apple", "banana", "cherry"); // Array
    class Car { // Object
        public $color;
        public function __construct($color) {
            $this->color = $color;
        }
    }
    $myCar = new Car("red");
    $nullValue = NULL; // NULL

    echo "Boolean: " . ($boolean ? "true" : "false") . "<br>";
    echo "Integer: " . $integer . "<br>";
    echo "Float: " . $float . "<br>";
    echo "String: " . $string . "<br>";
    echo "Array: " . implode(", ", $array) . "<br>";
    echo "Object: " . $myCar->color . "<br>";
    echo "NULL: " . ($nullValue === NULL ? "null" : "not null") . "<br>";
?>
```

### 🔹 ตัวดำเนินการ (Operators)
ตัวดำเนินการใน PHP แบ่งออกเป็นหลายประเภท ได้แก่:
| ประเภท | ตัวอย่าง | คำอธิบาย |
|--------|----------|-----------|
| คณิตศาสตร์ (Arithmetic Operators) | +, -, *, / | ใช้สำหรับการคำนวณทางคณิตศาสตร์ |
| เปรียบเทียบ (Comparison Operators) | ==, !=, >, < | ใช้สำหรับเปรียบเทียบค่าของตัวแปร |
| ตรรกะ (Logical Operators) | &&, ||, ! | ใช้สำหรับการดำเนินการทางตรรกะ |
| กำหนดค่า (Assignment Operators) | =, +=, -= | ใช้สำหรับกำหนดค่าให้กับตัวแปร |
| อื่นๆ (Other Operators) | . (concatenation) | ใช้สำหรับการเชื่อมต่อสตริง |

ตัวอย่างการใช้งานตัวดำเนินการใน PHP:
สร้างไฟล์ `operators.php` ในโฟลเดอร์ `php-basic` และเพิ่มโค้ดต่อไปนี้:

```php
<?php
    $a = 10;
    $b = 5;
    $name = "John Doe";
    $age = 30;
    $sum = $a + $b; // ผลลัพธ์: 15
    $isEqual = ($a == $b); // ผลลัพธ์: false
    $isAdult = ($age >= 18) && ($age <= 65); // ผลลัพธ์: true
    $greeting = "Hello, " . $name; // ผลลัพธ์: "Hello, John Doe"

    echo "Sum: " . $sum . "<br>";
    echo "Is Equal: " . ($isEqual ? "true" : "false") . "<br>";
    echo "Is Adult: " . ($isAdult ? "true" : "false") . "<br>";
    echo "Greeting: " . $greeting . "<br>";
?>
```

### 🔹 โครงสร้างควบคุม (Control Structures)
โครงสร้างควบคุมใน PHP ใช้สำหรับการควบคุมการไหลของโปรแกรม เช่น การตัดสินใจและการทำซ้ำ

#### 1. คำสั่งเงื่อนไข (Conditional Statements)
- if
- else
- elseif
- switch ตัวอย่างการใช้งานคำสั่งเงื่อนไข:

สร้างไฟล์ `control_structures.php` ในโฟลเดอร์ `php-basic` และเพิ่มโค้ดต่อไปนี้:

```php
<?php
    $age = 20;

    if ($age < 18) {
        echo "You are a minor.<br>";
    } elseif ($age >= 18 && $age <= 65) {
        echo "You are an adult.<br>";
    } else {
        echo "You are a senior citizen.<br>";
    }
?>
```
```php
<?php
    $day = "Monday";

    switch ($day) {
        case "Monday":
            echo "Start of the work week.<br>";
            break;
        case "Friday":
            echo "End of the work week.<br>";
            break;
        default:
            echo "It's just another day.<br>";
    }
?>
```
### 🔹 วนลูป (Loops)
- for
- while
- do...while
- foreach

ตัวอย่างการใช้งานลูป:

สร้างไฟล์ `loops.php` ในโฟลเดอร์ `php-basic` และเพิ่มโค้ดต่อไปนี้:

```php
<?php
    // for loop
    for ($i = 0; $i < 5; $i++) {
        echo "Iteration: $i<br>";
    }

    // while loop
    $j = 0;
    while ($j < 5) {
        echo "Iteration: $j<br>";
        $j++;
    }

    // do...while loop
    $k = 0;
    do {
        echo "Iteration: $k<br>";
        $k++;
    } while ($k < 5);

    // foreach loop
    $fruits = array("apple", "banana", "cherry");
    foreach ($fruits as $fruit) {
        echo "Fruit: $fruit<br>";
    }
?>
```

### 🔹 อาร์เรย์ (Arrays)

การสร้างอาร์เรย์ใน PHP มีสองประเภทหลัก:
1. อาร์เรย์แบบดัชนี (Indexed Array)
2. อาร์เรย์แบบเชิงสัมพันธ์ (Associative Array)

การสร้าง Array:
    - ใช้ฟังก์ชัน `array()`
    - ใช้การกำหนดค่าโดยตรง

ตัวอย่างการสร้างอาร์เรย์โดยใช้ฟังก์ชัน `array()`:
สร้างไฟล์ `arrays.php` ในโฟลเดอร์ `php-basic` และเพิ่มโค้ดต่อไปนี้:

```php
<?php
    // อาร์เรย์แบบดัชนี (Indexed Array)
    $fruits = array("apple", "banana", "cherry");
    $names = array("John", "Mary", "Peter");

    // การเข้าถึงค่าของอาร์เรย์
    echo "First fruit: " . $fruits[0] . "<br>"; // ผลลัพธ์: apple
    echo "Second name: " . $names[1] . "<br>"; // ผลลัพธ์: Mary

?>
```

ตัวอย่างการสร้างอาร์เรย์โดยใช้การกำหนดค่าโดยตรง:
```php
<?php
    // อาร์เรย์แบบดัชนี (Indexed Array)
    $fruits = ["apple", "banana", "cherry"];
    $names = ["John", "Mary", "Peter"];

    // การเข้าถึงค่าของอาร์เรย์
    echo "First fruit: " . $fruits[0] . "<br>"; // ผลลัพธ์: apple
    echo "Second name: " . $names[1] . "<br>"; // ผลลัพธ์: Mary
?>
```

การสร้างอาร์เรย์แบบเชิงสัมพันธ์ (Associative Array):
```php
<?php
    // อาร์เรย์แบบเชิงสัมพันธ์ (Associative Array)
    $person = array(
        "name" => "John Doe",
        "age" => 30,
        "city" => "New York"
    );

    // การเข้าถึงค่าของอาร์เรย์
    echo "Name: " . $person["name"] . "<br>";
    echo "Age: " . $person["age"] . "<br>";
    echo "City: " . $person["city"] . "<br>";
?>
```

ฟังก์ชันในการจัดการอาร์เรย์:
- `count()` : นับจำนวนสมาชิกในอาร์เรย์
- `array_push()` : เพิ่มสมาชิกใหม่เข้าไปในอาร์เรย์
- `array_pop()` : ลบสมาชิกตัวสุดท้ายออกจากอาร์เรย์
ตัวอย่างการใช้งานฟังก์ชันจัดการอาร์เรย์:
```php
<?php
    $fruits = array("apple", "banana", "cherry");
    // นับจำนวนสมาชิกในอาร์เรย์
    $count = count($fruits);
    echo "Number of fruits: $count<br>"; // ผลลัพธ์: 3
    // เพิ่มสมาชิกใหม่เข้าไปในอาร์เรย์
    array_push($fruits, "date");
    echo "Fruits after push: " . implode(", ", $fruits) . "<br>"; // ผลลัพธ์: apple, banana, cherry, date
    // ลบสมาชิกตัวสุดท้ายออกจากอาร์เรย์
    $removedFruit = array_pop($fruits);
    echo "Removed fruit: $removedFruit<br>"; // ผลลัพธ์: date
    echo "Fruits after pop: " . implode(", ", $fruits) . "<br>"; // ผลลัพธ์: apple, banana, cherry
?>
```
---

### 📗 3 : ฟังก์ชันในภาษา PHP (PHP Functions)

ฟังก์ชัน (Function) คือ กลุ่มของคำสั่งที่ถูกจัดกลุ่มไว้ด้วยกันเพื่อทำงานเฉพาะอย่างหนึ่ง ฟังก์ชันช่วยให้โค้ดมีความเป็นระเบียบและสามารถนำกลับมาใช้ใหม่ได้

#### การประกาศฟังก์ชัน
สร้างไฟล์ `functions.php` ในโฟลเดอร์ `php-basic` และเพิ่มโค้ดต่อไปนี้:

```php
<?php
    // ฟังก์ชันที่ไม่มีพารามิเตอร์
    function sayHello() {
        echo "Hello, World!<br>";
    }

    // ฟังก์ชันที่มีพารามิเตอร์
    function greet($name) {
        echo "Hello, $name!<br>";
    }

    // ฟังก์ชันที่มีค่าผลลัพธ์
    function add($a, $b) {
        return $a + $b;
    }

    // เรียกใช้งานฟังก์ชัน
    sayHello();
    greet("John");
    $sum = add(5, 10);
    echo "Sum: $sum<br>";
?>
```

```php
<?php
    // ฟังก์ชันแบบรีเคอร์ซีฟ (Recursive Function)
    function factorial($n) {
        if ($n <= 1) {
            return 1;
        } else {
            return $n * factorial($n - 1);
        }
    }

    // เรียกใช้งานฟังก์ชัน
    echo "Factorial of 5: " . factorial(5) . "<br>"; // ผลลัพธ์: 120
?>
```
> Recursive Function คือ ฟังก์ชันที่เรียกใช้งานตัวเองภายในฟังก์ชันนั้น ๆ ประโยชน์ของการใช้ฟังก์ชันแบบรีเคอร์ซีฟคือช่วยให้โค้ดดูเรียบง่ายและเข้าใจง่ายขึ้น โดยเฉพาะเมื่อแก้ปัญหาที่มีลักษณะซ้ำซ้อน เช่น การคำนวณแฟกทอเรียล (Factorial) หรือการค้นหาในโครงสร้างข้อมูลแบบต้นไม้ (Tree Structure)

```php
<?php
    // ฟังก์ชันแบบแอนนอนิมัส (Anonymous Function)
    $greet = function($name) {
        echo "Hello, $name!<br>";
    };

    // เรียกใช้งานฟังก์ชัน
    $greet("Jane");
?>
```
> ฟังก์ชันแบบแอนนอนิมัส (Anonymous Function) คือ ฟังก์ชันที่ไม่มีชื่อ ซึ่งสามารถกำหนดให้เป็นตัวแปรและส่งผ่านเป็นอาร์กิวเมนต์ให้กับฟังก์ชันอื่น ๆ ได้ ประโยชน์ของการใช้ฟังก์ชันแบบแอนนอนิมัสคือช่วยให้โค้ดมีความยืดหยุ่นมากขึ้น และสามารถสร้างฟังก์ชันที่ใช้งานเพียงครั้งเดียวได้อย่างง่ายดาย

```php
<?php
    // ฟังก์ชันแบบลูกศร (Arrow Function) - PHP 7.4 ขึ้นไป
    $add = fn($a, $b) => $a + $b;

    // เรียกใช้งานฟังก์ชัน
    $sum = $add(3, 7);
    echo "Sum: $sum<br>"; // ผลลัพธ์: 10
?>
```
> ฟังก์ชันแบบลูกศร (Arrow Function) คือ ฟังก์ชันที่มีรูปแบบย่อและสามารถเข้าถึงตัวแปรภายนอกได้โดยอัตโนมัติ ประโยชน์ของการใช้ฟังก์ชันแบบลูกศรคือช่วยให้โค้ดดูเรียบง่ายและกระชับมากขึ้น โดยเฉพาะเมื่อใช้ในบริบทของฟังก์ชันที่ต้องการส่งผ่านเป็นอาร์กิวเมนต์ให้กับฟังก์ชันอื่น ๆ เช่น การใช้งานร่วมกับฟังก์ชันจัดการอาร์เรย์ (array functions)

---

### 📗 4: พื้นฐาน PHP กับฐานข้อมูล MySQL

### 🔹 การสร้างฐานข้อมูลและตาราง
1. เข้าสู่ phpMyAdmin ผ่านเบราว์เซอร์ โดยไปที่ `http://localhost/phpmyadmin`
2. สร้างฐานข้อมูลใหม่โดยคลิกที่ "New" และกรอกชื่อ `sample_db`
3. สร้างตาราง `users` โดยใช้คำสั่ง SQL ดังนี้:
```sql
CREATE TABLE users (
    id INT NOT NULL AUTO_INCREMENT,
    firstname VARCHAR(128) NOT NULL,
    lastname VARCHAR(128) NOT NULL,
    email VARCHAR(128) UNIQUE NOT NULL,
    password VARCHAR(64) NOT NULL,
    role VARCHAR(32) NOT NULL DEFAULT 'user',
    avatar VARCHAR(128) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id)
);
```
โครงสร้างตาราง `users` ประกอบด้วย:
- `id` : รหัสผู้ใช้ (Primary Key)
- `firstname` : ชื่อผู้ใช้
- `lastname` : นามสกุลผู้ใช้
- `email` : อีเมลผู้ใช้ (ต้องไม่ซ้ำกัน)
- `password` : รหัสผ่านผู้ใช้
- `role` : บทบาทของผู้ใช้ (ค่าเริ่มต้นเป็น 'user')
- `avatar` : รูปโปรไฟล์ของผู้ใช้ (สามารถเป็นค่า NULL ได้)
- `created_at` : วันที่และเวลาที่สร้างข้อมูล
- `updated_at` : วันที่และเวลาที่แก้ไขข้อมูลล่าสุด
- `status` : สถานะของผู้ใช้ (1 = ใช้งานได้, 0 = ไม่ใช้งาน)

### 🔹 การเชื่อมต่อฐานข้อมูล (Database Connection)

ตัวอย่างการเชื่อมต่อฐานข้อมูล MySQL ด้วย PHP:
ไฟล์ `connect_db.php`
```php
<?php
    // กำหนดค่าการเชื่อมต่อฐานข้อมูล mysql
    $host = "localhost";
    $username = "root";
    $password = "your_password";
    $dbname = "your_database";
    $dbport = "3306";

    // สร้างตัวแปร PDO
    try {
        $conn = new PDO("mysql:host=$host;port=$dbport;dbname=$dbname;charset=utf8", $username, $password);
        // ตั้งค่าโหมดข้อผิดพลาด PDO เป็นข้อยกเว้น
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "เชื่อมต่อฐานข้อมูล MySQL เรียบร้อยแล้ว";
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล MySQL: " . $e->getMessage();
    }
?>
```

### 🔹 การดึงข้อมูล (Data Retrieval)
ตัวอย่างการดึงข้อมูลจากตาราง `users`:
ไฟล์ `fetch_users.php`
```php
<?php
    require 'connect_db.php';

    try {
        // เตรียมคำสั่ง SQL
        $stmt = $conn->prepare("SELECT * FROM users");

        // รันคำสั่ง SQL
        $stmt->execute();

        // ดึงข้อมูลทั้งหมด
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // แสดงข้อมูลผู้ใช้
        foreach ($users as $user) {
            echo "ID: " . $user['id'] . ", Name: " . $user['firstname'] . " " . $user['lastname'] . ", Email: " . $user['email'] . "<br>";
        }
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการดึงข้อมูล: " . $e->getMessage();
    }
?>
```

### 🔹 การเพิ่มข้อมูล (Data Insertion)
ตัวอย่างการเพิ่มข้อมูลลงในตาราง `users`:
ไฟล์ `insert_user.php`
```php
<?php
    require 'connect_db.php';

    try {
        // เตรียมคำสั่ง SQL
        $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email, password) VALUES (:firstname, :lastname, :email, :password)");

        // กำหนดค่าพารามิเตอร์
        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':lastname', $lastname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);

        // กำหนดค่าตัวแปร
        $firstname = "John";
        $lastname = "Doe";
        $email = "john.doe@example.com";
        $password = "securepassword";

        // รันคำสั่ง SQL
        $stmt->execute();
        echo "เพิ่มข้อมูลผู้ใช้เรียบร้อยแล้ว";
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการเพิ่มข้อมูล: " . $e->getMessage();
    }
?>
```

### 🔹 การอัปเดตข้อมูล (Data Update)
ตัวอย่างการอัปเดตข้อมูลในตาราง `users`:
ไฟล์ `update_user.php`
```php
<?php
    require 'connect_db.php';

    try {
        // เตรียมคำสั่ง SQL
        $stmt = $conn->prepare("UPDATE users SET firstname = :firstname, lastname = :lastname WHERE id = :id");

        // กำหนดค่าพารามิเตอร์
        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':lastname', $lastname);
        $stmt->bindParam(':id', $id);

        // กำหนดค่าตัวแปร
        $id = 1; // ID ของผู้ใช้ที่ต้องการอัปเดต
        $firstname = "Jane";
        $lastname = "Smith";

        // รันคำสั่ง SQL
        $stmt->execute();
        echo "อัปเดตข้อมูลผู้ใช้เรียบร้อยแล้ว";
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการอัปเดตข้อมูล: " . $e->getMessage();
    }
?>
```

### 🔹 การลบข้อมูล (Data Deletion)
ตัวอย่างการลบข้อมูลจากตาราง `users`:
ไฟล์ `delete_user.php`
```php
<?php
    require 'connect_db.php';
    try {
        // เตรียมคำสั่ง SQL
        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");

        // กำหนดค่าพารามิเตอร์
        $stmt->bindParam(':id', $id);

        // กำหนดค่าตัวแปร
        $id = 1; // ID ของผู้ใช้ที่ต้องการลบ

        // รันคำสั่ง SQL
        $stmt->execute();
        echo "ลบข้อมูลผู้ใช้เรียบร้อยแล้ว";
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล: " . $e->getMessage();
    }
?>
```
---
### 📗 5: พื้นฐาน RESTful API ด้วย PHP และ MySQL

ในบทนี้เราจะเรียนรู้เกี่ยวกับการสร้าง RESTful API ด้วย PHP และ MySQL โดยจะมีการสร้าง API สำหรับจัดการข้อมูลผู้ใช้ (User) ซึ่งประกอบไปด้วยการสร้าง อ่าน แก้ไข และลบข้อมูล (CRUD)

RESTful API คือการสื่อสารข้อมูลระหว่างระบบด้วยมาตรฐาน HTTP
และใช้ JSON เป็นรูปแบบการส่งข้อมูล

### แนวคิด REST API

**REST (Representational State Transfer)** คือสถาปัตยกรรมการออกแบบ Web Services ที่ใช้ HTTP Protocol

### หลักการพื้นฐานของ REST

1. **Stateless** - Server ไม่เก็บ state ของ client
2. **Client-Server** - แยกส่วน client และ server ออกจากกัน
3. **Cacheable** - Response สามารถ cache ได้
4. **Uniform Interface** - ใช้ HTTP methods มาตรฐาน
5. **Layered System** - สามารถมี layer กลางระหว่าง client-server

### ประโยชน์ของ REST API

- ✅ ใช้งานง่าย ตามมาตรฐาน HTTP
- ✅ รองรับหลายแพลตฟอร์ม (Web, Mobile, IoT)
- ✅ Scalable และ Flexible
- ✅ ส่งข้อมูลเป็น JSON (เบา, อ่านง่าย)

---

## HTTP Methods และการใช้งาน

### HTTP Methods ที่ใช้ใน REST API

| Method | การใช้งาน | ตัวอย่าง |
|--------|-----------|----------|
| **GET** | อ่านข้อมูล (Read) | `GET /api/products` - ดึงสินค้าทั้งหมด<br>`GET /api/products/1` - ดึงสินค้า ID 1 |
| **POST** | สร้างข้อมูลใหม่ (Create) | `POST /api/products` - สร้างสินค้าใหม่ |
| **PUT** | แก้ไขข้อมูลทั้งหมด (Update) | `PUT /api/products/1` - แก้ไขสินค้า ID 1 |
| **PATCH** | แก้ไขข้อมูลบางส่วน (Partial Update) | `PATCH /api/products/1` - แก้ไขบางฟิลด์ |
| **DELETE** | ลบข้อมูล (Delete) | `DELETE /api/products/1` - ลบสินค้า ID 1 |

### HTTP Status Codes

| Code | ความหมาย | เมื่อใช้ |
|------|----------|---------|
| **200** | OK | Request สำเร็จ |
| **201** | Created | สร้างข้อมูลสำเร็จ |
| **204** | No Content | ลบข้อมูลสำเร็จ (ไม่มี response body) |
| **400** | Bad Request | ข้อมูลที่ส่งมาไม่ถูกต้อง |
| **401** | Unauthorized | ไม่มีสิทธิ์เข้าถึง (ไม่ได้ login) |
| **403** | Forbidden | ห้ามเข้าถึง |
| **404** | Not Found | ไม่พบข้อมูล |
| **422** | Unprocessable Entity | Validation ไม่ผ่าน |
| **500** | Internal Server Error | เกิด error ที่ server |

ตัวอย่าง Response (JSON) เมื่อดึงข้อมูลสินค้า ID 1 สำเร็จ:
```json
{
    "status": "success",
    "data": {
        "id": 1,
        "name": "Product A",
        "price": 100
    }
}
``` 

### การตั้งค่าโครงสร้างโปรเจกต์

```
php-rest-basic/
├── api/
│   ├── products.php
├── config/
│   └── database.php
└── README.md
```

### เตรียมฐานข้อมูล
สร้างฐานข้อมูล `php_rest_basic` และตาราง `products` ด้วยคำสั่ง SQL:
```sql
CREATE DATABASE php_rest_basic;
USE php_rest_basic;

CREATE TABLE products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL
);
```

### ⚙️ ตัวอย่าง database.php
ไฟล์ config/database.php

```php
<?php
    // กำหนดค่าการเชื่อมต่อฐานข้อมูล mysql
    $host = "localhost";
    $username = "root";
    $password = "your_password";
    $dbname = "your_database";
    $dbport = "3306";

    // สร้างตัวแปร PDO
    try {
        $pdo = new PDO("mysql:host=$host;port=$dbport;dbname=$dbname;charset=utf8", $username, $password);
        // ตั้งค่าโหมดข้อผิดพลาด PDO เป็นข้อยกเว้น
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // echo "เชื่อมต่อฐานข้อมูล MySQL เรียบร้อยแล้ว";
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed', 'message' => $e->getMessage()]);
        exit();
    }
?>
```

### 🔹 ตัวอย่าง api/products.php (REST พื้นฐาน)
ไฟล์ api/products.php

> `$_SERVER['REQUEST_METHOD']` คือ ตัวแปรซุปเปอร์โกลบอลที่เก็บข้อมูลเกี่ยวกับคำขอ HTTP ที่ส่งมายังเซิร์ฟเวอร์
> `php://input` คือสตรีมที่ใช้ในการอ่านข้อมูลดิบที่ส่งมาจาก client ผ่าน HTTP request body
> `global $pdo;` ใช้เพื่อเข้าถึงตัวแปร $pdo ที่ถูกประกาศในไฟล์ database.php ซึ่งเป็นตัวแปรสำหรับเชื่อมต่อฐานข้อมูล MySQL ผ่าน PDO (PHP Data Objects)

```php
<?php
    require '../config/database.php';

    header("Content-Type: application/json; charset=UTF-8");

    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {

        case 'GET':
            if (isset($_GET['id'])) {
                getProduct($_GET['id']);
            } else {
                getAllProducts();
            }
            break;

        case 'POST':
            createProduct();
            break;

        case 'PUT':
            parse_str(file_get_contents("php://input"), $_PUT);
            updateProduct($_PUT);
            break;

        case 'DELETE':
            parse_str(file_get_contents("php://input"), $_DELETE);
            deleteProduct($_DELETE['id']);
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            break;
    }

    // ฟังก์ชันสำหรับจัดการ CRUD

    // ดึงสินค้าทั้งหมด
    function getAllProducts() {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM products");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
    }

    // ดึงสินค้าตาม ID
    function getProduct($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($data);
    }

    // สร้างสินค้าใหม่
    function createProduct() {
        global $pdo;
        $input = json_decode(file_get_contents("php://input"), true);
        $stmt = $pdo->prepare("INSERT INTO products (name, price) VALUES (?, ?)");
        $stmt->execute([$input['name'], $input['price']]);
        echo json_encode(['message' => 'Product created']);
    }

    // อัปเดตสินค้า
    function updateProduct($input) {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE products SET name=?, price=? WHERE id=?");
        $stmt->execute([$input['name'], $input['price'], $input['id']]);
        echo json_encode(['message' => 'Product updated']);
    }

    // ลบสินค้า
    function deleteProduct($id) {
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(['message' => 'Product deleted']);
    }

?>
```

### 📡 การทดสอบ RESTful API ด้วย Postman
| Method     | Endpoint                 | ตัวอย่าง Payload                    |
| ---------- | ------------------------ | ----------------------------------- |
| **GET**    | `/api/products.php`      | –                                   |
| **GET**    | `/api/products.php?id=1` | –                                   |
| **POST**   | `/api/products.php`      | `{ "name": "Mouse", "price": 299 }` |
| **PUT**    | `/api/products.php`      | `id=1&name=Keyboard&price=699`      |
| **DELETE** | `/api/products.php`      | `id=1`                              |

### 🔹 รัน php built-in server:
```bash
php -S localhost:8000
```

### 🔹 ตัวอย่างการทดสอบ API ด้วย Postman
1. เปิดโปรแกรม Postman
2. สร้าง Request ใหม่
3. เลือก HTTP Method ตามที่ต้องการ (GET, POST, PUT, DELETE)
4. กรอก URL เป็น `http://localhost:8000/api/products.php`
5. สำหรับ POST และ PUT ให้ไปที่แท็บ "Body" เลือก "raw" และตั้งค่าเป็น "JSON" หรือ "x-www-form-urlencoded" ตามที่ต้องการ
6. กดปุ่ม "Send" เพื่อส่งคำขอและดูผลลัพธ์ที่ได้

### ทดสอบ API ด้วย cURL

คุณสามารถทดสอบ RESTful API ด้วยคำสั่ง cURL ใน Command Prompt หรือ Terminal ดังนี้:
- **GET ทั้งหมด**
```bash
curl -X GET http://localhost:8000/api/products.php
```
- **GET ตาม ID**
```bash
curl -X GET http://localhost:8000/api/products.php?id=1
```
- **POST สร้างสินค้าใหม่**
```bash
# Mac/Linux
curl -X POST http://localhost:8000/api/products.php \
-H "Content-Type: application/json" \
-d '{"name": "Mouse", "price": 299}'

curl -X POST http://localhost:8000/api/products.php \
-H "Content-Type: application/json" ^
-d "{\"name\": \"Keyboard\", \"price\": 399}"

# Windows (Command Prompt)
curl -X POST http://localhost:8000/api/products.php ^
-H "Content-Type: application/json" ^
-d "{\"name\": \"Mouse\", \"price\": 299}"

curl -X POST http://localhost:8000/api/products.php ^
-H "Content-Type: application/json" ^
-d "{\"name\": \"Keyboard\", \"price\": 399}"
```
- **PUT อัปเดตสินค้า**
```bash
# Mac/Linux
curl -X PUT http://localhost:8000/api/products.php \
-H "Content-Type: application/x-www-form-urlencoded" \
-d "id=1&name=Keyboard&price=699"

# Windows (Command Prompt)
curl -X PUT http://localhost:8000/api/products.php ^
-H "Content-Type: application/x-www-form-urlencoded" ^
-d "id=1&name=Keyboard&price=699"
```
- **DELETE ลบสินค้า**
```bash
# Mac/Linux
curl -X DELETE http://localhost:8000/api/products.php \
-H "Content-Type: application/x-www-form-urlencoded" \
-d "id=1"

# Windows (Command Prompt)
curl -X DELETE http://localhost:8000/api/products.php ^
-H "Content-Type: application/x-www-form-urlencoded" ^
-d "id=1"
```

---

## 📚 สรุป

ในบทนี้เราได้เรียนรู้พื้นฐานการเขียนโปรแกรมภาษา PHP รวมถึงการเชื่อมต่อและจัดการฐานข้อมูล MySQL ผ่าน PHP และการสร้าง RESTful API ด้วย PHP และ MySQL ซึ่งเป็นพื้นฐานสำคัญสำหรับการพัฒนาเว็บแอปพลิเคชันในอนาคต

---
## 📖 แหล่งข้อมูลเพิ่มเติม
- [PHP Manual](https://www.php.net/manual/en/)
- [PDO Documentation](https://www.php.net/manual/en/book.pdo.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [W3Schools PHP Tutorial](https://www.w3schools.com/php/)
- [TutorialsPoint PHP Tutorial](https://www.tutorialspoint.com/php/index.htm)
- [PHP The Right Way](https://phptherightway.com/)
- [Laracasts PHP Tutorials](https://laracasts.com/series/php-for-beginners)
- [YouTube: The Net Ninja - PHP Tutorials for Beginners](https://www.youtube.com/playlist?list=PL4cUxeGkcC9gZD-Tvwfod2gaISzfRiP9d)

---

ขอให้สนุกกับการเขียนโปรแกรม PHP นะครับ! 🐘🚀