<?php

// ==========================================
// تمرین ۱: کلاس، شیء و ویژگی‌ها (Class & Object & Properties)
// ==========================================
// هدف: یک کلاس ساده برای «لپ‌تاپ» بساز، شیء بساز و مقادیر را چاپ کن.

class Laptop 
{
    public $brand;
    public $price;

    public function showDetails() 
    {
        // اینجا برند و قیمت را echo کن
        echo "لپ‌تاپ برند: " . $this->brand . " | قیمت: " . $this->price . " تومان<br>";
    }
}

// کار شما:
// ۱. با new یک شیء از Laptop بسازید:
$myLaptop = new Laptop();

// ۲. برند و قیمت دلخواه به آن بدهید:
$myLaptop->brand = "Asus";
$myLaptop->price = 50000000;

// ۳. متد showDetails را صدا بزنید:
$myLaptop->showDetails();

echo "<hr>";



// ==========================================
// تمرین ۲: تشخیص کلاس (get_class و ::class و instanceof)
// ==========================================
// هدف: بررسی کن آیا شیء متعلق به کلاس مورد نظر هست یا نه.

class Mobile 
{
    // کلاس خالی برای تست
}

$myPhone = new Mobile();

// کار شما:
// ۱. نام کلاس را با تابع get_class چاپ کن:
echo "نام کلاس: " . get_class($myPhone) . "<br>";

// ۲. با دستور if و instanceof بررسی کن آیا myPhone نمونه‌ای از Mobile هست یا خیر:
if ($myPhone instanceof Mobile) {
    echo "بله، این شیء نمونه‌ای از Mobile است.<br>";
} else {
    echo "خیر، از کلاس Mobile نیست.<br>";
}

echo "<hr>";



// ==========================================
// تمرین ۳: کلاس انتزاعی (Abstract Class)
// ==========================================
// هدف: کلاس پایه‌ای بساز که فرزندان را مجبور کند نحوه محاسبه تخفیف را بنویسند.

abstract class Product 
{
    public $price;

    public function __construct($price) 
    {
        $this->price = $price;
    }

    // متد عادی: همه محصولات قیمت پایه دارند
    public function getPrice() 
    {
        return $this->price;
    }

    // متد انتزاعی: هر محصول باید خودش تخفیفش را محاسبه کند!
    abstract public function calculateDiscount();
}

// کلاس فرزند: کتاب (۲۰ درصد تخفیف دارد)
class BookProduct extends Product 
{
    public function calculateDiscount() 
    {
        // ۲۰ درصد از قیمت را برمی‌گرداند
        return $this->price * 0.20;
    }
}

// کار شما:
// ۱. یک شیء از BookProduct با قیمت ۱۰۰ هزار بساز:
$book = new BookProduct(100000);

// ۲. مقدار تخفیف را با متد calculateDiscount چاپ کن:
echo "تخفیف کتاب: " . $book->calculateDiscount() . " تومان<br>";

echo "<hr>";



// ==========================================
// تمرین ۴: اینترفیس (Interface)
// ==========================================
// هدف: یک قرارداد بساز برای هر کلاسی که قابلیت پرواز یا حرکت دارد.

interface Movable 
{
    // فقط نام متد بدون بدنه
    public function move();
}

// کلاسی که این قرارداد را پیاده می‌کند (implements):
class Car implements Movable 
{
    public function move() 
    {
        echo "ماشین با ۴ چرخ روی جاده حرکت می‌کند.<br>";
    }
}

class Airplane implements Movable 
{
    public function move() 
    {
        echo "هواپیما روی هوا پرواز می‌کند.<br>";
    }
}

// کار شما:
// ۱. از Car و Airplane شیء بساز و متد move هر دو را اجرا کن:
$car = new Car();
$car->move();

$plane = new Airplane();
$plane->move();

echo "<hr>";



// ==========================================
// تمرین ۵: کار با JSON (تبدیل به JSON و برعکس)
// ==========================================
// هدف: تبدیل آرایه PHP به JSON و سپس باز کردن مجدد آن.

// بخش الف: json_encode
$studentData = [
    "name"   => "سارا",
    "course" => "PHP OOP",
    "score"  => 20
];

// کار شما: این آرایه را به متن JSON تبدیل کن و چاپ کن:
$jsonData = json_encode($studentData);
echo "متن JSON ساخته شده:<br>";
echo $jsonData . "<br><br>";


// بخش ب: json_decode
$receivedJson = '{"city":"Tehran","temp":25}';

// کار شما: این متن را با json_decode به یک آرایه PHP تبدیل کن و کلید city را چاپ کن:
$weatherArray = json_decode($receivedJson, true);
echo "نام شهر دریافتی از JSON: " . $weatherArray["city"] . "<br>";

?>
