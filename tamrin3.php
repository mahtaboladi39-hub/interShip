<?php

// ۱. تابعی می‌نویسیم که ورودی دوم آن، یک تابع (callable) است:
function processOrder($item, $callback) 
{
    echo "سفارش " . $item . " در حال آماده‌سازی است...<br>";
    
    // وقتی کار تمام شد، تابعی که فرستاده بودیم را صدا می‌زند:
    $callback();
}

// ۲. ساخت یک تابع بدون نام (Anonymous Function) به عنوان کال‌بک:
$sendSms = function() {
    echo "پیامک: سفارش شما آماده تحویل است! 🚀<br>";
};

// ۳. فرستادن تابع به عنوان ورودی:
processOrder("پیتزا", $sendSms);
