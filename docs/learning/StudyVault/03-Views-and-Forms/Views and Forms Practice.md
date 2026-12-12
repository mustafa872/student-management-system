---
source_pdf: question-bank.md#C, MASTER-REFERENCE.md#ch11-13, PRACTICE-LABS.md#LAB-02
part: 11-13
keywords: practice, blade, validation, csrf, sessions
---

# تدريب الواجهات والنماذج (10 أسئلة)

#practice #views-forms

## Related Concepts
- [[Blade]] · [[Validation and Form Requests]] · [[Sessions and CSRF]]

> [!hint]- الأنماط الأساسية (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | Form بدون Token | **419** |
> | تحديث بنفس البريد | `ignore($student->id)` |
> | طباعة آمنة | `{{ }}` |
> | فشل Validation بالـ API | **422** |

---

## Question 1 - @csrf [recall]
> ليش `@csrf` لازم بـ Form الويب؟ وشنو يصير بدونه؟

> [!answer]- اعرض الجواب
> يضيف Token يثبت إن الـ Form جاي من موقعك ويحمي من CSRF. بدونه Laravel يرجع **419 Page Expired**.

---

## Question 2 - Escape [recall]
> اسم طالب `<b>Ali</b>`. شلون يظهر بـ `{{ $name }}` وبـ `{!! $name !!}`؟

> [!answer]- اعرض الجواب
> `{{ }}` يعرضه **كنص** حرفياً. `{!! !!}` يطبّقه HTML ويطلع الاسم عريض، وهذا خطر XSS مع مدخلات المستخدم.

---

## Question 3 - unique ignore [recall]
> ليش نستخدم `Rule::unique('students','email')->ignore($student->id)` بالتحديث؟

> [!answer]- اعرض الجواب
> حتى الطالب يقدر يحتفظ ببريده نفسه. بدونها، بريده هو يحسب "مكرر".

---

## Question 4 - old() [recall]
> شنو وظيفة `old('name', $student->name)`؟

> [!answer]- اعرض الجواب
> بعد فشل Validation ترجع اللي كتبه المستخدم. إذا ماكو قيمة سابقة، ترجع القيمة الحالية `$student->name`.

---

## Question 5 - required مقابل nullable [recall]
> شنو الفرق بين `required` و`nullable` لحقل الصورة؟

> [!answer]- اعرض الجواب
> `required`: لازم يرسل صورة. `nullable`: الغياب مقبول، وإذا انرسلت تتطبق باقي القواعد (`image`, `max`).

---

## Question 6 - $slot [recall]
> شنو سبب خطأ `Undefined variable $slot`؟

> [!answer]- اعرض الجواب
> Layout مكتوب كـ Component (`{{ $slot }}`) واستدعيته بـ `@extends`. اختار نمط واحد: `<x-app-layout>` أو `@extends` مع `@yield`.

---

## Question 7 - Form تحديث [application]
> اكتب فكرة Form يوجّه لـ `students.update` (بدون نسخ).

> [!answer]- اعرض الجواب
> `<form method="POST" action="{{ route('students.update', $student) }}">` + `@csrf` + `@method('PUT')` + الحقول مع `old()` و`@error`.

---

## Question 8 - flash [application]
> بعد إنشاء طالب، تريد رسالة "تمت الإضافة" تظهر بصفحة القائمة. شلون؟

> [!answer]- اعرض الجواب
> `return redirect()->route('students.index')->with('status', 'تمت الإضافة');`، وبالـ Blade: `@if (session('status')) {{ session('status') }} @endif`.

---

## Question 9 - Validation وAuthorization [analysis]
> طلب تحديث بيه بريد صالح وكل القواعد ناجحة، بس المستخدم مو مالك الطالب. حلّل شنو المفروض يصير وليش.

> [!answer]- اعرض الجواب
> المفروض **403**. Validation تفحص **شكل** البيانات وما تعرف مَن يملك السجل. الـ Policy تقرر الصلاحية، و`authorize` يجي **قبل** الـ Validation والحفظ.

---

## Question 10 - CSRF وToken [analysis]
> ليش الـ Web Form يحتاج CSRF Token، بس طلب API بـ Bearer Token ما يحتاجه؟

> [!answer]- اعرض الجواب
> المتصفح يرسل الـ Cookie **تلقائياً** مع أي طلب، حتى من موقع خبيث، فنحتاج Token يثبت المصدر. الـ Bearer Token **ما ينرسل تلقائياً**، لازم يتحط يدوياً بالـ Header، فالموقع الخبيث ما يقدر يضيفه.

---

> [!summary]- ملخص الأنماط (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | 419 | `@csrf` ناقص |
> | XSS | `{{ }}` |
> | `validated()` مقابل `all()` | المتحقق منه / كل شي |
> | رسالة لطلب واحد | flash |
