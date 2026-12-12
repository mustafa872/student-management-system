---
source_pdf: progress.md#4, error-log.md, question-bank.md, MASTER-REFERENCE.md
part: all
keywords: exam traps, weak areas, common mistakes
---

# Exam Traps — فخاخ الاختبار

#dashboard #exam-traps

> [!warning] هدف هذي الملاحظة
> تجمع النقاط اللي **تتكرر بيها الأخطاء** أو تلخبط. كل فخ يرتبط بملاحظته الأصلية.

## الأساسيات

> [!danger]- Trap: `==` مقابل `===`
> - `5 == '5'` = true، و`5 === '5'` = false.
> - قاعدة الملكية تستخدم `===`، فإذا الأنواع اختلفت ترجع false.
> - → [[PHP Basics]]

> [!danger]- Trap: `empty('0')`
> - ترجع **true**، فإذا الصفر قيمة مقبولة تنرفض بالغلط.
> - → [[PHP Basics]]

> [!danger]- Trap: 302 ثم 200
> - Postman والمتصفح يتبعون الـ Redirect، فالـ 200 ممكن يكون مال الصفحة **الأخيرة**.
> - → [[HTTP and the Web]] · [[Sanctum]]

> [!danger]- Trap: Validation وحدها لمنع التكرار
> - طلبين متزامنين يعبرون الـ Validation. لازم `UNIQUE` بالـ DB.
> - → [[SQL and PDO]] · [[Migrations]]

## Laravel الأساسي

> [!danger]- Trap: Route Model Binding يحمي الملكية
> - **لا**، يجيب السجل بس (أو 404).
> - → [[Routing]]

> [!danger]- Trap: `auth` يكفي للحماية
> - `auth` يثبت إنك مسجّل بس. الملكية بالـ Policy.
> - → [[Middleware]] · [[Policies and Gates]]

> [!danger]- Trap: `view()` بعد POST
> - F5 يعيد الإرسال. استخدم `redirect()->route()` (PRG).
> - → [[Controllers and Responses]]

## الواجهات والنماذج

> [!danger]- Trap: `@can` حماية
> - يخفي الزر بس. الرابط المباشر يشتغل بدون `authorize`.
> - → [[Blade]] · [[Policies and Gates]]

> [!danger]- Trap: `$slot` مع `@extends`
> - خلط نمط Component مع الوراثة يطلّع `Undefined variable $slot` (ERR-010).
> - → [[Blade]]

> [!danger]- Trap: `unique` بالتحديث بدون `ignore`
> - الطالب ما يقدر يحتفظ ببريده.
> - → [[Validation and Form Requests]]

> [!danger]- Trap: `@csrf` يقرر الصلاحية
> - CSRF يثبت مصدر الـ Form بس.
> - → [[Sessions and CSRF]]

## قواعد البيانات

> [!danger]- Trap: `$request->all()` و`user_id` بـ `$fillable`
> - تزوير الملكية. خذ `user_id` من `$request->user()->id`.
> - → [[Eloquent Models]] · [[Validation and Form Requests]]

> [!danger]- Trap: `delete()` يحذف الصورة
> - لا، يحذف سجل DB بس.
> - → [[File Storage]] · [[Eloquent Models]]

> [!danger]- Trap: `sync([])` يحذف الدورات
> - يفصل **روابط** الطالب بس، والدورات تبقى بجدولها.
> - → [[Eloquent Relationships]]

> [!danger]- Trap: الـ Builder بدون `clone`
> - كل `where` تنضاف على نفس الكائن وتأثر على اللي بعده.
> - → [[Query Builder and Transactions]]

> [!danger]- Trap: `WHERE` على `COUNT(*)`
> - الفلترة على نتائج التجميع تكون بـ `HAVING`.
> - → [[Query Builder and Transactions]]

> [!danger]- Trap: Transaction يرجع الملفات
> - Rollback يرجع DB بس، والملف المرفوع يبقى.
> - → [[Query Builder and Transactions]] · [[File Storage]]

> [!danger]- Trap: N+1 داخل `@foreach`
> - `$student->user` بلا `with('user')` = استعلام لكل طالب.
> - → [[Eager Loading and Performance]]

## الهوية والأمان

> [!danger]- Trap: `allows()` = false يعني 403
> - **لا**. الـ 403 يصير بس مع `authorize()`.
> - → [[Policies and Gates]]

> [!danger]- Trap: `update=true` يعني يقدر يحذف
> - كل Ability **مستقلة**، و`delete` تنفحص لوحدها.
> - → [[Policies and Gates]]

> [!danger]- Trap: `save()` قبل `authorize()`
> - البيانات تنحفظ قبل الرفض.
> - → [[Policies and Gates]]

> [!danger]- Trap: ترتيب admin/blocked بـ `before()`
> - admin أولاً = المشرف المحظور ياخذ سماح.
> - → [[Policy before]]

> [!danger]- Trap: `before()` لـ Ability بدون Method
> - ما تنستدعى أصلاً.
> - → [[Policy before]]

> [!danger]- Trap: الأسئلة متعددة الإجابات
> - التصحيح يحتاج **كل** البدائل الصحيحة، مو بعضها.
> - → [[Policies and Gates]]

> [!danger]- Trap: 403 بـ `edit` يعني كل شي محمي
> - افحص `show` و`index` كمان.
> - → [[Security Layers]]

## الخدمات والمهام

> [!danger]- Trap: Facade = Static
> - Proxy للـ Container، وقابل للاستبدال بالاختبار.
> - → [[Service Providers and Facades]]

> [!danger]- Trap: binding بـ `boot()`
> - الـ Bindings مكانها `register()`.
> - → [[Service Providers and Facades]]

> [!danger]- Trap: فلترة Collection بآلاف الصفوف
> - `all()->where()` يسحب الجدول كله. فلتر بالـ Query.
> - → [[Collections]]

> [!danger]- Trap: `dispatch()` = المهمة خلصت
> - بس انحطت بالطابور. بدون Worker ما تنفّذ.
> - → [[Jobs and Queues]]

> [!danger]- Trap: إيميل داخل Transaction
> - Rollback والإيميل انرسل. استخدم after commit.
> - → [[Events and Listeners]] · [[Jobs and Queues]]

## API والإنتاج

> [!danger]- Trap: `auth:sanctum` يكفي
> - يثبت الهوية بس. Policy + فلترة `user_id`.
> - → [[Sanctum]]

> [!danger]- Trap: API Resource يحمي البيانات
> - يغيّر **الشكل** بس، مو الصلاحية.
> - → [[REST API and Resources]]

> [!danger]- Trap: بدون `Accept: application/json`
> - فشل المصادقة يصير Redirect لـ login بدل 401 JSON.
> - → [[Sanctum]]

> [!danger]- Trap: `env()` بعد `config:cache`
> - يرجع null خارج ملفات config.
> - → [[Deployment]]

> [!danger]- Trap: `APP_DEBUG=true` بالإنتاج
> - يكشف Stack Trace وأسرار.
> - → [[Deployment]] · [[Security Layers]]

---

## Related
- [[MOC - Laravel]] → قسم Weak Areas
- [[Quick Reference]] · [[Confusing Pairs]]
