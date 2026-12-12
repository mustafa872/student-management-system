# 📈 سجل التقدم الدراسي — PHP / Laravel

**آخر تحديث:** 2026-12-12 | **الإصدار:** 1.1.0  
**المشروع الجاري:** Student Management System — Laravel 12  
**نقطة الاستئناف الرسمية:** الغرفة 16 — API & JSON.

## خريطة الغرف التعليمية المعتمدة

| الغرفة | الموضوع | الحالة |
|---:|---|---|
| 01–11 | PHP، MySQL، PDO، أساسيات Laravel وبناء المشروع | ✅ مكتملة |
| 12 | Authorization — Policies / Gates | ✅ مكتملة بالكامل |
| 13 | File Storage | ✅ مكتملة |
| 14 | Query Builder | ✅ مكتملة بتاريخ 2026-12-12 |
| 15 | Automated Testing | ⏭️ متجاوزة بطلب المستخدم — لا نعيد فتحها |
| 16 | API & JSON | 🟡 الشرح النظري مكتمل؛ التطبيق العملي مستمر واختبار أول Endpoint غير محسوم |
| 17 | Service Container & Dependency Injection | ⬜ لم نبدأ كغرفة تعليمية متكاملة |
| 18 | Events & Listeners | ⬜ لم ندرسها كغرفة مستقلة |
| 19 | Jobs & Queues | ⬜ لم نبدأ |
| 20 | Notifications & Mail | ⬜ لم نبدأ |

قواعد اعتماد الحالة:
- لا نعتبر الغرفة مكتملة لمجرد وجود كود متعلق بها في المشروع.
- المراجعة النظرية القصيرة لا تعني إكمال غرفة تعليمية أو تطبيقها.
- لا نعيد الغرف المكتملة، ولا نعيد فتح Automated Testing.
- في كل غرفة جديدة: شرح المفهوم وسبب استخدامه ومكوناته وعلاقته بما سبق، ثم تطبيق عملي يكتبه المتعلم، ثم أسئلة وتقييم.
- نقطة الاستئناف الرسمية: **الغرفة 14 — Query Builder: تذكير ومراجعة**.



## نظام الحالات

- **✅ مُنجز عملياً:** يوجد كود أو تشغيل أو إجابات اختبار تثبت المهارة الأساسية، وليس معناه الاحتراف الكامل.
- **📘 دُرس:** شرحنا المفهوم أو تدربنا عليه لكن نحتاج مراجعة إضافية.
- **🟡 جاري:** في وسط الشرح أو المراجعة ولم يُعتمد بعد.
- **⏳ لاحقاً:** غير منجز.

لا نعتمد الموضوع إلا إذا تقدر تشرح: **ما هو؟ لماذا؟ كيف ينفذ؟ ما نتيجة الكود؟ كيف تختبره؟** بالإضافة إلى حل تمرين قصير مستقل.

## 1) مرحلة PHP

| المهارة | الحالة | الدليل/ملاحظة |
|---|---|---|
| المتغيرات وأنواع البيانات و`echo` و`var_dump` | ✅ | أول تدريبات تموز 2026 |
| المقارنات `==` و`===` والشروط | ✅ | تكررت بالـ Policies |
| Loops وArrays و`foreach` | ✅ | عرض بيانات |
| Functions وParameters و`return` | 📘 | مدروسة؛ يحتاج تثبيت كتابة دوال من الصفر |
| `$_GET`, `$_POST`, `$_SERVER` | ✅ | Forms في PHP |
| `isset()`, `empty()`, Validation | ✅ | إنشاء/تحرير مستخدم |
| Sessions وLogin/Logout في PHP | 📘 | مدروسة بالمشروع القديم |
| OOP عميق: inheritance / interfaces / traits | ⏳ | Trait لُمس في Laravel فقط |

## 2) مرحلة MySQL / PDO

| المهارة | الحالة | الدليل/ملاحظة |
|---|---|---|
| الاتصال MySQL عبر PDO | ✅ | `Connected Successfully` ومشروع User Management |
| `SELECT` / `fetch()` / `fetchAll()` | ✅ | استرجاع السجلات |
| `prepare()` و`execute()` | ✅ | SQL مع متغيرات |
| `INSERT/UPDATE/DELETE` وCRUD | ✅ | المشروع القديم |
| فهم Primary/Foreign/Unique Keys | 📘 | استخدمت عملياً؛ قيود DB تحتاج تعزيز |
| JOINs المتقدمة وTransactions | ⏳ | لم تثبت مراجعة شاملة |

## 3) مرحلة Laravel

| الدرس | الحالة | آخر دليل عملي |
|---|---|---|
| Composer وArtisan وبيئة Laravel 12 | ✅ | إنشاء وتشغيل المشروع |
| MVC وهيكل الملفات | ✅ | Model, Controller, Views |
| Routes/Resource Routes | ✅ | `Route::resource('students', ...)` |
| HTTP/Request وCSRF | ✅ | Forms |
| Blade و`old()`, `@error`, `@csrf` | ✅ | نماذج الطالب |
| `view()` مقابل `redirect()->route()` | ✅ | PRG بعد `store` |
| Validation وunique/in/nullable | ✅ | قواعد `store` و`update` |
| Migrations وModels و`$fillable` | ✅ | students + علاقات |
| Eloquent/CRUD | ✅ | StudentController |
| Pagination وQuery Builder Search | ✅/📘 | pagination مؤكد؛ تفاصيل Search تحتاج مطابقة الملف |
| File Upload, Public Disk, Image Cleanup | ✅ | `store`, `update`, `destroy` |
| علاقات Card/Book/User/Course | ✅ | أربع علاقات للـ Student |
| `with()`, `load()` وN+1 | ✅/📘 | استخدام `with('card')` و`load([...])` |
| `sync()` للدورات | ✅ | داخل `update()` |
| Authentication (`auth`, Login) | ✅ | مجموعة Routes محمية |
| `user_id` Ownership | ✅ | `Auth::id()` عند الإنشاء |
| Policy `update/delete` | ✅ | اختبار المالك وغير المالك |
| `$this->authorize()` + 403 | ✅ | حماية Controller |
| `@can` والفرق بين UI/Server | ✅ | مناقشة وتمارين |
| `Gate::forUser()->allows()` | ✅ | user 1 مقابل user 2 |
| Policy `viewAny/view/create` | ✅ | موثقة بالكود |
| `Policy::before()` (true/false/null) | ✅ | ضمن غرفة Authorization المكتملة بالكامل؛ لا توجد متابعة معلّقة |
| Automated Testing Feature/Unit | ⏭️ | متجاوزة بطلب المستخدم؛ لا نعيد فتحها ضمن مسار التدريس |
| Form Requests/Policies المتقدمة/Roles | ⏳ | حسب الخطة |
| REST APIs / Deployment | ⏳ | لاحقاً |

## 4) نتيجة مراجعة سابقة

- آخر تقييم رسمي متاح للصلاحيات: **20/24 (83.3%)**.
- نقاط التطوير: الأسئلة متعددة الاختيار، استقلال كل Ability، مخاطر `$request->all()` وMass Assignment، وفرق `Boolean false` وHTTP 403.
- هذه الدرجة لا تعني أن `before()` انتهى، ولا تغني عن التطبيق العملي.

## 5) إغلاق Authorization ونقطة الاستئناف

أكد المتعلم بتاريخ 2026-12-11 أن غرفة Authorization (الغرفة 12) مكتملة بالكامل، بما في ذلك `Policy::before()`. لذلك فإن قائمة التحقق القديمة الخاصة بـ `is_admin` و`is_blocked` أدناه لم تعد مهاماً مفتوحة، ولا نعيد فتح هذا الموضوع.

## 6) الخطوة التعليمية القادمة

**الغرفة 16 — API & JSON.**

نبدأ باسترجاع المعرفة بسؤال أو مثال قصير، ثم نحدد النواقص فقط. لا نعيد الدرس من الصفر دون حاجة. بعد إغلاق المراجعة ننتقل إلى الغرفة 16 — API & JSON. الغرفة 15 Automated Testing متجاوزة بطلب المتعلم.

## 7) أسلوب التدريس

- شرح عراقي، المصطلحات التقنية بالإنجليزية ومعانيها بالعربية.
- تعريف المصطلح أولاً، ثم **Concept → Why → Code → Run/Test → Questions**.
- فرصة للمحاولة قبل الحل الكامل، وتصحيح خطأ واحد كل مرة.
- أسئلة متكررة وكود تتبع وسيناريوهات.
- آخر أسلوب اتفقنا عليه: **6 أسئلة مختلطة بكل موضوع**، ويمكن تقييم تجميعي عند نهاية محور بدل امتحان ضخم عند كل خطوة صغيرة.
- المرجع هو مصدر الحقيقة عند الانتقال لمحادثة جديدة.

## 8) محطات تاريخية

| التاريخ | الدليل |
|---|---|
| 2026-07-05 | PHP fundamentals وPDO |
| 2026-07-06 | User Management CRUD والانتقال إلى Laravel |
| 2026-07-09 | Migration + Student Model |
| 2026-07-15 | Resource Forms وValidation للـ Stage |
| 2026-07-20 | CRUD وImages |
| 2026-09-21 | `user_id` وPolicy الملكية |
| 2026-09-26 | Owner/non-owner و`authorize()` |
| 2026-10-24 → 30 | اختبارات Policies؛ تقييم 20/24 |
| 2026-10-31 | شرح `before()`؛ شرطا blocked/admin قيد الإغلاق |

## 9) سجل دخول الدرس الجديد

| التاريخ | الموضوع | التطبيق المستقل | نتيجة المراجعة | الحالة | الملفات المحدثة |
|---|---|---|---|---|---|
| 2026-12-12 | API & JSON — إعداد Sanctum واختبار أول Endpoint | إنشاء API routes وToken وتجهيز Postman؛ استجابة HTML تحتاج تشخيصاً | لم يُحسم بعد | 🟡 جاري | `session-log.md`, `progress.md` |


## تحديث جلسة 2026-12-11 — تصحيح الحالة المعتمدة

- تمت مراجعة قصيرة لـ Service Providers وكانت النتيجة 9/10؛ هذه مراجعة تذكيرية فقط ولا تعني بدء أو إكمال الغرفة 17.
- الغرفة 12 Authorization مكتملة بالكامل، بما فيها `Policy::before()`. أي قوائم قديمة تصفها كدرس جارٍ أو نقطة توقف أصبحت سجلاً تاريخياً وليست مهاماً حالية.
- الغرفة 13 File Storage مكتملة.
- الغرفة 14 Query Builder: تذكير ومراجعة قبل الانتقال.
- الغرفة 15 Automated Testing متجاوزة بطلب المستخدم.
- الغرفة 16 API & JSON: الشرح النظري مكتمل، والتطبيق العملي مستمر؛ أول Endpoint لم يُعتمد نجاحه بعد.
- الغرفة 17 Service Container & Dependency Injection لم تبدأ كغرفة تعليمية متكاملة.
- الغرفة 18 Events & Listeners لم تُدرس كغرفة مستقلة، رغم وجود تطبيقات منها في المشروع.
- الغرفتان 19 Jobs & Queues و20 Notifications & Mail لم تبدآ.
- **نقطة الاستئناف الرسمية: الغرفة 16 — API & JSON؛ التطبيق العملي مستمر بعد شرح النظرية.**


## جلسة 2026-12-12 — إغلاق الغرفة 14: Query Builder

- الحالة: **✅ مكتملة**.
- المفاهيم التي تمت مراجعتها وتطبيقها: `where()`، `whereIn()`، `whereBetween()`، `select()`، `orderBy()`، `get()`، `first()`، `count()`، `avg()`، `min()`، `max()`، `groupBy()`، `having()`، `clone`، و`DB::transaction()`.
- تطبيقات Student Management System: جلب طلاب المستخدم الحالي، إحصائيات العمر والمرحلة، وتجميع الطلاب حسب المرحلة مع العدد ومتوسط العمر.
- الاختبار الختامي: **6/6**.
- الغرفة 15 Automated Testing: متجاوزة بطلب المتعلم ولا تُفتح مجدداً.
- **الخطوة التالية: الغرفة 16 — API & JSON (لم تبدأ بعد).**


## تحديث جلسة 2026-12-12 — الغرفة 16: API & JSON

- تم شرح API وJSON، HTTP Request/Response، HTTP Methods، Status Codes، وEndpoint.
- ثُبّت Postman للمرة الأولى، وتم شرح وظيفته ومصطلحات Request وHeaders وBearer Token وResponse.
- نفّذ المتعلم `php artisan install:api` وثُبّت Laravel Sanctum، وأنشأ `routes/api.php` وربطه في `bootstrap/app.php`.
- أُضيف Trait `HasApiTokens` إلى User model، ونُفّذ Migration الخاص بـ `personal_access_tokens` بنجاح.
- أُنشئ Personal Access Token عبر Tinker بنجاح؛ لا تُحفظ قيمة Token في ملفات التعلم.
- تم إعداد `GET /api/students` مع `auth:sanctum` و`not.blocked`، ويُفترض أن يرجع طلاب المستخدم الحالي بصيغة JSON مع Pagination.
- في Postman، بعد اختيار GET وإعداد Bearer Token، ظهرت حالة `200` لكن Body كان صفحة تسجيل الدخول HTML. هذا لا يثبت نجاح Endpoint؛ قد يكون Postman اتبع Redirect من مسار المصادقة وانتهى إلى صفحة Login.
- **الحالة:** 🟡 الغرفة 16 جارية. الشرح النظري مكتمل والتطبيق العملي قيد التشخيص.
- **الخطوة التالية:** التأكد من تفعيل `Accept: application/json` في Headers، ثم التحقق من إعداد Authorization والاستجابة الفعلية. لا نغير كود Laravel قبل معرفة نتيجة هذا الفحص.
- لا تُرسل Tokens أو Cookies أو Session secrets إلى المحادثة.
