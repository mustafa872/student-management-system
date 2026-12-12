---
source_pdf: question-bank.md#C, MASTER-REFERENCE.md#ch06-10, PRACTICE-LABS.md#LAB-01
part: 06-10
keywords: practice, routing, middleware, controllers, lifecycle
---

# تدريب Laravel الأساسي (10 أسئلة)

#practice #laravel-core

## Related Concepts
- [[Laravel Environment and Lifecycle]] · [[Routing]] · [[Middleware]] · [[Controllers and Responses]]

> [!hint]- الأنماط الأساسية (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | `GET .../edit` | `edit()` تعرض Form |
> | `PUT .../{id}` | `update()` تحفظ |
> | بعد الحفظ | `redirect()->route()` |
> | Middleware alias بـ Laravel 12 | `bootstrap/app.php` |

---

## Question 1 - edit مقابل update [recall]
> `GET /students/3/edit` و`PUT /students/3`: أي وحدة تستدعي `edit()` وأي وحدة `update()`؟

> [!answer]- اعرض الجواب
> GET edit تستدعي `edit()` وتعرض الصفحة. PUT تستدعي `update()` وتحفظ.

---

## Question 2 - Route names [recall]
> شنو اسم Route الإنشاء (POST) واسم Route الحذف بـ `Route::resource('students', ...)`؟

> [!answer]- اعرض الجواب
> `students.store` (POST `/students`) و`students.destroy` (DELETE `/students/{student}`).

---

## Question 3 - view مقابل redirect [recall]
> شنو الفرق بين `return view(...)` و`return redirect()->route(...)` بعد حفظ طالب؟

> [!answer]- اعرض الجواب
> `view` يعرض HTML فوراً بنفس الطلب. `redirect` يرجع **302** والمتصفح يطلب رابط جديد (نمط POST-Redirect-GET)، فالـ Refresh ما يعيد الإرسال.

---

## Question 4 - auth مقابل Policy [recall]
> ليش `auth` middleware وحده ما يحمي ملكية الطالب؟

> [!answer]- اعرض الجواب
> `auth` يتأكد إنك **مسجّل** بس. أي مستخدم مسجّل يعبره. قرار "هذا الطالب إلك؟" بالـ Policy.

---

## Question 5 - .env مقابل config [recall]
> شنو الفرق بين `.env` و`config/database.php`؟ وليش نستخدم `config()` بالكود؟

> [!answer]- اعرض الجواب
> `.env` قيم خاصة بالبيئة وما ينرفع لـ Git. `config/` هيكل يقرأ هذي القيم. بعد `config:cache` الدالة `env()` خارج config ترجع `null`، فنستخدم `config()`.

---

## Question 6 - Route Model Binding [recall]
> `GET /students/999/edit` والطالب 999 ما موجود. شنو يصير؟ وهل الـ Binding يفحص الملكية؟

> [!answer]- اعرض الجواب
> **404** تلقائياً. والـ Binding **ما يفحص** الملكية.

---

## Question 7 - تتبع طلب [application]
> ارسم مسار `GET /students` من المتصفح لحد الـ HTML بمشروعك.

> [!answer]- اعرض الجواب
> `public/index.php` ← `bootstrap/app.php` ← Middleware `auth` ← Route ← `StudentController@index` ← `Student::paginate(5)` ← `view('students.index')` ← HTML.

---

## Question 8 - Middleware مخصص [application]
> تريد تمنع المستخدم المحظور من كل الـ Routes. وين تسجّل الـ alias `not.blocked` بـ Laravel 12؟

> [!answer]- اعرض الجواب
> بـ `bootstrap/app.php` داخل `->withMiddleware(...)` عبر `$middleware->alias([...])`، مو بـ `Http/Kernel.php`.

---

## Question 9 - Middleware أم Policy [analysis]
> قارن: "المحظور ما يدخل أي صفحة" مقابل "المستخدم يعدّل طلابه بس". أيهم Middleware وأيهم Policy؟ وليش؟

> [!answer]- اعرض الجواب
> الحظر قاعدة **عامة** على كل الطلبات، فيناسبه Middleware (أو `before()`). الملكية تعتمد على **سجل محدد**، فتحتاج Policy لأنها تستلم `$student`.

---

## Question 10 - Controller متضخم [analysis]
> `store()` بيه Validation وحساب إحصائيات وإرسال بريد ورفع صورة. حلّل المشكلة.

> [!answer]- اعرض الجواب
> الـ Controller صار مسؤول عن أشياء كثيرة، وصعب يتختبر ويتعدّل. الأفضل: Form Request للتحقق، وService للمنطق المركّب، وEvent أو Job للبريد. بس لا تفصل بدون مكسب حقيقي.

---

> [!summary]- ملخص الأنماط (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | create / store | Form / حفظ |
> | Binding + ID غير موجود | 404 |
> | `env()` بالكود | استخدم `config()` |
> | قاعدة على كل الطلبات | Middleware |
