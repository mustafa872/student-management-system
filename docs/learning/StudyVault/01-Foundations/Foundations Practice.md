---
source_pdf: question-bank.md#A-B, MASTER-REFERENCE.md#ch01-05
part: 01-05
keywords: practice, http, php, oop, sql, pdo
---

# تدريب الأساسيات (10 أسئلة)

#practice #foundations

## Related Concepts
- [[HTTP and the Web]] · [[PHP Basics]] · [[PHP OOP]] · [[Composer and Git]] · [[SQL and PDO]]

> [!hint]- الأنماط الأساسية (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | مسجّل بس مو مالك | **403** |
> | القيمة والنوع | **`===`** |
> | مدخلات بالـ SQL | **`prepare` + `execute`** |
> | Methods جاهزة لكلاس | **Trait** |

---

## Question 1 - المقارنة [recall]
> شنو ناتج `var_dump(5 == '5'); var_dump(5 === '5');`؟ وليش؟

> [!answer]- اعرض الجواب
> `true` ثم `false`. الأولى تقارن القيمة بعد تحويل النوع، والثانية تقارن القيمة **والنوع**.

---

## Question 2 - foreach [recall]
> توقّع الناتج: `foreach (['Ali', 'Sara'] as $n) { echo strtoupper($n) . ' '; }`

> [!answer]- اعرض الجواب
> `ALI SARA ` (مع مسافة بالنهاية).

---

## Question 3 - Status Codes [recall]
> شنو الفرق بين 403 و404؟

> [!answer]- اعرض الجواب
> **403**: المورد موجود بس ما عندك صلاحية. **404**: المورد أو الرابط ما موجود.

---

## Question 4 - PDO fetch [recall]
> `$stmt->fetch(PDO::FETCH_ASSOC)` شنو يرجع إذا السجل موجود؟ وإذا ما موجود؟

> [!answer]- اعرض الجواب
> موجود: **Associative Array**. ما موجود: **`false`**.

---

## Question 5 - extends وimplements [recall]
> هل `extends` نفسها `implements`؟ وكم كلاس تقدر ترث بـ PHP؟

> [!answer]- اعرض الجواب
> لا. `extends` وراثة من **Class وحدة بس**، و`implements` تطبيق **Interface** (وتقدر عدة Interfaces). للمشاركة بين كلاسات نستخدم **Traits**.

---

## Question 6 - composer.lock [recall]
> ليش نحفظ `composer.lock` بـ Git؟ وهل `php artisan` يشتغل بدون `vendor/`؟

> [!answer]- اعرض الجواب
> حتى كل جهاز يثبت **نفس الإصدارات بالضبط** بـ `composer install`. وبدون `vendor/` ما يشتغل، لأن Laravel نفسه داخلها.

---

## Question 7 - دالة من الصفر [application]
> اكتب دالة `isAdult(int $age): bool` ترجع true لعمر 18 فما فوق.

> [!answer]- اعرض الجواب
> `function isAdult(int $age): bool { return $age >= 18; }`. استخدم `return` مو `echo`.

---

## Question 8 - Form آمن [application]
> مستخدم أرسل Form بحقل `name` فارغ. رتّب خطوات السيرفر الآمنة قبل الـ INSERT.

> [!answer]- اعرض الجواب
> افحص إن الطلب POST ← استلم القيمة ← `trim` وتحقق ← ارفض الفارغ مع رسالة ← نفّذ INSERT بـ `prepare` و`execute`.

---

## Question 9 - Validation مقابل UNIQUE [analysis]
> نريد كل Email فريد. هل Validation بالتطبيق وحدها كافية؟ قارن بينها وبين قيد DB.

> [!answer]- اعرض الجواب
> مو كافية. طلبين بنفس اللحظة ممكن يعبرون الفحص (Race Condition). Validation تعطي **رسالة واضحة**، و`UNIQUE` بالـ DB هو **الضمان النهائي**. نحتاج الاثنين.

---

## Question 10 - PHP الطرفية مقابل Apache [analysis]
> `php artisan` يشتكي من إصدار PHP، بس صفحات XAMPP تشتغل عادي. حلّل السبب المحتمل وخطوات الفحص.

> [!answer]- اعرض الجواب
> الطرفية تستخدم `php.exe` من الـ PATH (مثلاً 8.0.30)، وApache يستخدم نسخة XAMPP. افحص بـ `where.exe php` ثم `php -v` ثم `php --ini` و`php -m` (ERR-004/006).

---

> [!summary]- ملخص الأنماط (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | `fetch()` بدون نتيجة | `false` |
> | UPDATE بدون WHERE | يغيّر **كل** الصفوف |
> | تكرار متزامن | قيد `UNIQUE` |
> | إصدار PHP غلط | `where.exe php` |
