<?php

// ۱. قرارداد (Interface): هر سرویسی باید بتواند پیام ارسال کند
interface Sendable 
{
    public function send($message);
}

// ۲. کلاس انتزاعی (Abstract Class): یک قالب کلی برای پیام‌رسان‌ها
abstract class BaseNotifier 
{
    // این کپسوله‌سازی است (private): فقط همین کلاس دسترسی دارد
    private $senderName;

    public function __construct($senderName) 
    {
        $this->senderName = $senderName;
    }

    // متد عادی برای دریافت نام فرستنده
    public function getSenderName() 
    {
        return $this->senderName;
    }

    // متد انتزاعی: هر کلاس فرزند باید فرمت پیام خودش را تعیین کند
    abstract public function formatMessage($message);
}

// ۳. کلاس پیامک (SMS): هم ارث‌بری دارد هم اینترفیس را پیاده می‌کند
class SmsNotifier extends BaseNotifier implements Sendable 
{
    public function formatMessage($message) 
    {
        return "[SMS از طرف " . $this->getSenderName() . "]: " . $message;
    }

    public function send($message) 
    {
        $formatted = $this->formatMessage($message);
        echo $formatted . "<br>";
    }
}

// ۴. کلاس ایمیل (Email)
class EmailNotifier extends BaseNotifier implements Sendable 
{
    public function formatMessage($message) 
    {
        return "[Email از طرف " . $this->getSenderName() . "]: " . $message;
    }

    public function send($message) 
    {
        $formatted = $this->formatMessage($message);
        echo $formatted . "<br>";
    }
}

// ==========================================
// اجرا و تست سناریو
// ==========================================

// ساخت شیء (Object & Instance)
$sms = new SmsNotifier("سامانه بانک");
$email = new EmailNotifier("پشتیبانی سایت");

// تست متدها
$sms->send("کد تأیید شما: 1234");
$email->send("فاکتور خرید شما صادر شد.");

echo "<hr>";

// ۵. استفاده از get_class و ::class
echo "نام کلاس شیء: " . get_class($sms) . "<br>";
echo "نام مستقیم کلاس: " . SmsNotifier::class . "<br>";

// ۶. بررسی با instanceof
if ($sms instanceof Sendable) {
    echo "بله! شیء sms قرارداد Sendable را رعایت کرده است.<br>";
}

if ($sms instanceof BaseNotifier) {
    echo "بله! شیء sms از BaseNotifier ارث برده است.<br>";
}

echo "<hr>";

// ۷. بخش JSON: تبدیل نتیجه به فرمت JSON برای ارسال به سایر سرویس‌ها
$report = [
    "status"    => "success",
    "service"   => get_class($sms),
    "sender"    => $sms->getSenderName(),
    "sent_at"   => date("Y-m-d H:i:s")
];

// تبدیل آرایه به متن JSON
$jsonReport = json_encode($report);
echo "گزارش نهایی به صورت JSON:<br>";
echo $jsonReport . "<br><br>";

// برگرداندن متن JSON به آرایه PHP با json_decode
$decodedReport = json_decode($jsonReport, true);
echo "وضعیت گزارش باز شده: " . $decodedReport["status"];
?>