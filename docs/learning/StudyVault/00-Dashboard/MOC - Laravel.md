---
source_pdf: MASTER-REFERENCE.md, CURRICULUM.md, progress.md, question-bank.md, error-log.md, quick-reference.md, PRACTICE-LABS.md, OUR-LEARNING-HISTORY.md, session-log.md
part: all
keywords: MOC, study map, laravel, php
---

# خريطة دراسة PHP وLaravel 12

#dashboard #laravel

## نظرة عامة
- **المسار:** PHP → SQL → Laravel → قواعد البيانات → الأمان → الخدمات → API → الإنتاج.
- **المشروع التطبيقي:** Student Management System.
- **نقطة الاستئناف:** **الغرفة 16 — API & JSON** 🟡 (تشخيص `GET /api/students` بـ Postman) → [[Sanctum]].
- **رموز الحالة:** ✅ مُتقن · 📘 دُرس ويحتاج ممارسة · 🟡 جاري · ⬜ لم يبدأ · ⏭️ متجاوز.
- **قاعدة:** وجود الملاحظة هنا **ما يعني** إنك درستها. الحالة الحقيقية بـ `CURRICULUM.md` و`progress.md`.

## Topic Map
| القسم | الفصول | الملاحظات | الحالة |
|---|---|---|---|
| 01 الأساسيات | 01–05 | [[HTTP and the Web]], [[PHP Basics]], [[PHP OOP]], [[Composer and Git]], [[SQL and PDO]] | ✅ (OOP ⬜، Composer 📘) |
| 02 Laravel الأساسي | 06–10 | [[Laravel Environment and Lifecycle]], [[Routing]], [[Middleware]], [[Controllers and Responses]] | ✅ |
| 03 الواجهات والنماذج | 11–13 | [[Blade]], [[Validation and Form Requests]], [[Sessions and CSRF]] | ✅ (Form Request ⬜) |
| 04 قواعد البيانات والملفات | 14–19 | [[Migrations]], [[Query Builder and Transactions]], [[Eloquent Models]], [[Eloquent Relationships]], [[Eager Loading and Performance]], [[File Storage]] | ✅ |
| 05 الهوية والأمان | 20–23 | [[Authentication]], [[Policies and Gates]], [[Policy before]], [[Security Layers]], [[Error Handling and Debugging]] | ✅ (Security 📘) |
| 06 الخدمات | 24–27 | [[Service Container and DI]], [[Service Providers and Facades]], [[Collections]], [[Cache and Rate Limiting]] | ⬜ |
| 07 المهام والتكاملات | 28–32 | [[Events and Listeners]], [[Jobs and Queues]], [[Scheduling and Commands]], [[Mail and Notifications]], [[HTTP Client]] | ⬜ |
| 08 API والاختبارات | 33–36 | [[REST API and Resources]], [[Sanctum]], [[Testing]], [[Factories and Seeders]] | 🟡 API · ⏭️ Testing · ⬜ Factories |
| 09 الإنتاج | 37–41 | [[Frontend and Vite]], [[Localization and Time]], [[Deployment]], [[Architecture and SOLID]], [[Advanced Ecosystem]] | ⬜ (Frontend ✅ جزئياً) |
| 10 المشروع والمراجعة | 42–43 | [[Student Management Project]], [[Confusing Pairs]] | ✅ / 📘 |

## Practice Notes
| مجموعة الأسئلة | العدد | الرابط |
|---|---|---|
| الأساسيات | 10 | [[Foundations Practice]] |
| Laravel الأساسي | 10 | [[Laravel Core Practice]] |
| الواجهات والنماذج | 10 | [[Views and Forms Practice]] |
| قواعد البيانات والملفات | 10 | [[Database Practice]] |
| الهوية والأمان | 10 | [[Auth and Security Practice]] |
| الخدمات | 10 | [[Services Practice]] |
| المهام والتكاملات | 10 | [[Async Practice]] |
| API والاختبارات | 10 | [[API and Testing Practice]] |
| الإنتاج | 10 | [[Production Practice]] |
| المشروع والمراجعة | 10 | [[Project Review Practice]] |

## Study Tools
| الأداة | الوصف | الرابط |
|---|---|---|
| Exam Traps | الفخاخ ونقاط الخطأ المتكررة | [[Exam Traps]] |
| Quick Reference | أوامر وصيغ ومعجم مختصر | [[Quick Reference]] |
| Confusing Pairs | جدول الأزواج المتشابهة | [[Confusing Pairs]] |

## Tag Index
| Tag | المستوى | الموضوع |
|---|---|---|
| `#laravel` | أعلى | الخريطة كلها |
| `#foundations` | مجال | القسم 01 |
| `#laravel-core` | مجال | القسم 02 |
| `#views-forms` | مجال | القسم 03 |
| `#database` | مجال | القسم 04 |
| `#auth-security` | مجال | القسم 05 |
| `#services` | مجال | القسم 06 |
| `#async` | مجال | القسم 07 |
| `#api-testing` | مجال | القسم 08 |
| `#production` | مجال | القسم 09 |
| `#project-review` | مجال | القسم 10 |
| `#http` `#php-basics` `#oop` `#composer-git` `#sql-pdo` | تفصيل | تحت `#foundations` |
| `#environment` `#routing` `#middleware` `#controllers` | تفصيل | تحت `#laravel-core` |
| `#blade` `#validation` `#sessions-csrf` | تفصيل | تحت `#views-forms` |
| `#migrations` `#query-builder` `#eloquent` `#relationships` `#performance` `#file-storage` | تفصيل | تحت `#database` |
| `#authentication` `#policies` `#security` `#error-handling` | تفصيل | تحت `#auth-security` |
| `#container` `#facades` `#collections` `#cache` | تفصيل | تحت `#services` |
| `#events` `#queues` `#scheduler` `#notifications` `#http-client` | تفصيل | تحت `#async` |
| `#rest-api` `#sanctum` `#testing` `#factories` | تفصيل | تحت `#api-testing` |
| `#frontend` `#localization` `#deployment` `#architecture` `#ecosystem` | تفصيل | تحت `#production` |
| `#project` `#comparisons` | تفصيل | تحت `#project-review` |
| `#concept` `#practice` `#dashboard` `#exam-traps` | نوع الملاحظة | لكل الملفات |

> **قاعدة التاكات:** كل ملاحظة تحمل **تاك المجال + تاك التفصيل + تاك النوع**. ما نستخدم تاك غير مسجّل بهذا الجدول.

## Weak Areas
من آخر تقييم للصلاحيات (20/24) وسجل الأخطاء:
- [ ] الأسئلة متعددة الإجابات: اختار **كل** البدائل الصحيحة → [[Policies and Gates]] → [[Exam Traps]]
- [ ] استقلال كل Ability (`update` ≠ `delete`) → [[Policies and Gates]] → [[Exam Traps]]
- [ ] خطر `$request->all()` والـ Mass Assignment → [[Eloquent Models]] → [[Exam Traps]]
- [ ] الفرق بين `false` من `allows()` وHTTP 403 → [[Policies and Gates]] → [[Exam Traps]]
- [ ] كتابة Functions من الصفر → [[PHP Basics]] → [[Exam Traps]]
- [ ] **الجاري:** 200 مع HTML بالـ API → [[Sanctum]] → [[Exam Traps]]

## طريقة الدراسة (من الفصل 44)
1. **تعريف** المصطلح بكلماتك → 2. **سبب** الاستخدام → 3. **تتبع** كود → 4. **تطبيق** بنفسك → 5. **اختبار** (فهم + Trace + سيناريو + خطأ + Edge Case) → 6. **توثيق** بـ `progress.md`.
- الاختبار القياسي: **6 أسئلة مختلطة** لكل موضوع. استخدم `/tutor` للاختبار مع تتبع التقدم.

## Non-core Topic Policy
| المصدر | المحتوى | المعالجة |
|---|---|---|
| `MASTER-REFERENCE.md#ch44` | منهج التعلم والاختبار | **مدمج** بقسم "طريقة الدراسة" أعلاه، بدون ملاحظة مستقلة |
| `MASTER-REFERENCE.md#ch45` | Glossary والروابط الرسمية | **مدمج** بـ [[Quick Reference]] |
| `README.md`, `UPDATE-PROTOCOL.md`, `CHANGELOG.md` | تعليمات تنظيم الملفات والإصدارات | **مستبعد**: إداري، مو محتوى تعليمي |
| `session-log.md`, `progress.md`, `CURRICULUM.md` | سجل الجلسات والحالة | **مستخدم** لحالة الدراسة بس |
| `OUR-LEARNING-HISTORY.md` | النسخة 1 من المرجع | **مصدر مساند**، والمحتوى مكرر بـ MASTER-REFERENCE |
| `prompt.txt` | تعليمات محادثة | **مستبعد**: مو محتوى دراسي |
| `pass.txt` | ملف خاص | **مستبعد بدون فتح**: الاسم يوحي ببيانات سرية |
