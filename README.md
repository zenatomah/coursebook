# Coursly — موقع شراء كورسات (CS-3821)

## طريقة التشغيل (XAMPP)
1. انسخي مجلد `coursebook` كاملاً إلى: `C:\xampp\htdocs\`
2. شغّلي **Apache** و **MySQL** من XAMPP Control Panel.
3. افتحي `http://localhost/phpmyadmin` ← تبويب **Import** ← اختاري `database/coursebook.sql` ← **Go**.
   (الملف ينشئ قاعدة البيانات `coursebook` والجداول ويضيف 6 كورسات).
4. افتحي الموقع: `http://localhost/coursebook/`
5. أنشئي حساباً من **Sign in ← Create an account** ثم جرّبي الشراء.

> إذا كان لـ MySQL كلمة مرور عندكم، غيّريها في `includes/db.php`.

## الصفحات
| الملف | ماذا يفعل |
|---|---|
| `index.php` | صفحة الكورسات + فلترة حسب التصنيف (JS) |
| `course.php?id=1` | صفحة تفاصيل لكل كورس، ويظهر فيها فيديو يوتيوب بعد الشراء |
| `cart.php` | السلة: جدول + ملخص + حذف كورس / حذف السلة |
| `pay.php` | الدفع: تحقق من الحقول بـ JS و PHP |
| `enrolled.php` | رسالة نجاح بعد الدفع |
| `purchases.php` | مشترياتي + زر Mark as complete |
| `certificates/certificate1.html` ... `certificate6.html` | صفحة فيها صورة شهادة الإتمام لكل كورس (تفتح بعد Mark as complete) |
| `login.php` / `register.php` / `logout.php` | الدخول وإنشاء حساب والخروج |
| `add_to_cart.php`, `remove_from_cart.php`, `clear_cart.php`, `complete_course.php` | ملفات تنفّذ العمليات على قاعدة البيانات ثم ترجع للصفحة |
| `includes/db.php` | الاتصال بقاعدة البيانات (يُضمَّن في كل صفحة) |
| `includes/header.php`, `includes/footer.php` | الناف بار (أعلى كل صفحة) + النافذة المنبثقة والسكربت (أسفل كل صفحة) |
| `css/style.css` | ملف تنسيق واحد لكل الصفحات |
| `js/script.js` | كل الجافاسكربت |

## عمليات قاعدة البيانات (للعرض أمام اللجنة)
| العملية | أين | الكود |
|---|---|---|
| **Display** | Courses, details, cart, purchases | `SELECT ... FROM courses` / `JOIN` |
| **Insert** | إنشاء حساب، Add to cart، الدفع | `INSERT INTO users / cart / purchases` |
| **Update** | زر "Mark as complete" في My purchases | `UPDATE purchases SET completed = 1` |
| **Delete** | كلمة Delete و "Delete cart"، وتفريغ السلة بعد الدفع | `DELETE FROM cart` |

## الجافاسكربت
- فلترة الكورسات حسب التصنيف بدون تحديث الصفحة.
- نافذة منبثقة (Pop-up) لتأكيد الحذف.
- التحقق من نماذج الدخول والتسجيل والدفع مع رسائل خطأ تحت الحقل.
- تنسيق رقم البطاقة تلقائياً (4242 4242 ...).

## ترتيب مقترح للعرض
1. فكرة الموقع ← صفحة Courses (الفلترة).
2. View details ← صفحة الكورس.
3. إنشاء حساب ← تسجيل دخول (Insert).
4. Add to cart ← السلة ← حذف كورس مع النافذة المنبثقة (Delete).
5. Checkout ← خطأ في الحقول (JS) ← دفع صحيح (Insert).
6. My purchases ← Watch video ← Mark as complete (Update) ← صفحة الشهادة.
7. افتحي phpMyAdmin وأريهم أن الجداول تغيّرت.

> الدفع تجريبي لمشروع جامعي: بيانات البطاقة لا تُحفظ في قاعدة البيانات.
