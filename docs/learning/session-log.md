# 🗓️ سجل جلسات تعلّمنا

**إصدار السجل:** 1.0.0 — مستخلص من ملخصات سابقة وملفات مشروع، وليس نسخاً حرفياً لكل محادثة.

## سجل ما قبل إنشاء المرجع

### 2026-07-05 — تأسيس PHP

- نقطة الانطلاق: دراسة PHP سابقة لم تترك شعوراً بإتقان الأساسيات، ورغبة في الوصول إلى Laravel باحتراف.
- راجعنا Variables وData Types و`echo` و`var_dump`، ثم شروطاً ومصفوفات ودوال بالتدرج.
- **مبدأ تربوي اتفقنا عليه:** لا ننسخ الحل قبل ما نفهمه ونجرّب بأنفسنا.
- **المصدر المتاح:** ملخصات محادثات قديمة.

### 2026-07-06 — PHP + PDO + CRUD

- تعاملنا مع `$_GET`, `$_POST`, `$_SERVER`, `isset`, `empty`, `foreach`, Sessions.
- مشروع User Management System على XAMPP.
- PDO: الاتصال عبر `$pdo`, `SELECT`, `fetch`, `fetchAll`, `prepare`, `execute`، ثم CRUD.
- خطآن مهمان: رابط Apache Not Found، وترتيب `if/else` عند POST.
- انتقلنا تدريجياً لفكرة MVC وLaravel.

### 2026-07-08 إلى 2026-07-15 — Laravel الأولى

- Routes وControllers وBlade و`Request` وCSRF.
- Forms مع `@error` و`old()` وValidation.
- إنشاء Model/Migration Student، Eloquent، `$fillable`.
- Resource Controller: `index/create/store` ثم التدرج نحو باقي CRUD.
- `stage`: القيم `First, Second, Third, Fourth`.
- فهم `return view()` مقابل `redirect()->route()`.

### نحو 2026-07-20 — CRUD والتخزين

- عمليات CRUD لطلاب النظام، Pagination وبحث، رفع الصور بـ Public Storage.
- فهم أن حذف الطالب من DB لا يحذف الصورة من Storage تلقائياً.
- بناء الواجهة وعرض السجلات.

### أيلول 2026 — العلاقات وملكية السجلات

- Student مع Card `hasOne`, Book `hasMany`, Course `belongsToMany`, User `belongsTo`.
- Eager Loading وAdded By و`user_id`.
- بدأ بناء `StudentPolicy` بحيث `update/delete` يسمحان للمالك فقط.
- اختبار الفرق بين الطالب الذي يملك `user_id` وآخر قديم له `user_id=null`.

### 2026-09-26 وما بعدها — فرض الصلاحية

- إضافة `$this->authorize('update', $student)` إلى `edit/update`، ثم `delete` داخل `destroy`.
- تعلمنا Trait `AuthorizesRequests` وتصحيح خطأ Syntax في Controller.
- استخدمنا Tinker/`Gate::forUser` لفحص مالك وغير مالك.
- شاهدنا رفض 403 وتأكدنا أنه حماية مقصودة.

### 2026-10-24 إلى 2026-10-30 — مراجعات معمّقة لـ Authorization

- `@can` لا يحمي Direct URL وحده؛ `allows` Boolean؛ `authorize` يفرض الفحص.
- تمييز `update()` في Controller عن `update()` في Policy.
- الاستقلال بين `viewAny`, `view`, `create`, `update`, `delete`.
- اختبار متقدم سجّل **20/24**، مع نقاط مراجعة حول Mass Assignment والأسئلة متعددة الإجابات.
- راجعنا كود StudentController وبقية Models/Policy أواخر أكتوبر؛ كانت DB تظهر `mysql` بتاريخ 30-10.

### 2026-10-31 — المرجع ومراجعة `before()`

- ناقشنا `Policy::before()` وقرارات `true`, `false`, `null`.
- شرح المستخدم أن `null` يسمح باستكمال فحص `update/delete`، وهي نقطة فهم مهمة.
- الحالة المفتوحة: **ترتيب فحص `is_admin` و`is_blocked`** عندما المستخدم يحمل الصفتين؛ هذه ليست حالة مثبتة ضمن Schema الحالي.
- تم تجهيز حزمة توثيق مرجعية قابلة للتحديث داخل المشروع **ولم نعتبر الدرس مغلقاً دون اختبار**.

---

## قالب كل جلسة لاحقة

### YYYY-MM-DD — اسم الدرس

- **حالة البداية:** ما الذي كان مفهوماً وما الذي كان عالقاً؟
- **تعريف المصطلحات الجديدة:** ...
- **ما تعلمناه:** ...
- **التطبيق الذي نفّذه المتعلّم:** أسماء ملفات ووصف الفعل وليس أسراراً.
- **اختبار السلوك:** الأمر/النتيجة المتوقعة/النتيجة الفعلية.
- **المراجعة:** 6 أسئلة مختلطة؛ النتيجة ونقاط الضعف.
- **الأخطاء إن وجدت:** رابط إلى `ERR-XXX`.
- **قرار الإغلاق:** ✅ أُتقن / 🟡 يستمر / 📘 مراجعة.
- **نقطة الاستئناف:** ...
- **الملفات المحدّثة:** `MASTER-REFERENCE.md`, `progress.md`, ...

### 2026-12-12 — الغرفة 16: API & JSON (التطبيق العملي — مستمر)

- **المفاهيم النظرية التي شُرحت:** معنى API وJSON، الفرق بين Web Application وAPI، HTTP Request/Response، Methods (GET/POST/PUT/PATCH/DELETE)، Status Codes، وEndpoint.
- **أدوات ومصطلحات جديدة:** تم شرح Postman بوصفه أداة خارجية لإرسال HTTP Requests وفحص Responses، وشرح Request وHeaders وBearer Token وStatus Code.
- **إعداد Laravel API:** نفّذ المتعلم `php artisan install:api`؛ تم تثبيت Laravel Sanctum وإنشاء `routes/api.php)، ثم ربط ملف API routes يدوياً في `bootstrap/app.php`.
- **المصادقة:** أُضيف `HasApiTokens` إلى User model بعد إزالة تكرار Traits، ونُفّذ Migration الخاص بجدول `personal_access_tokens` بنجاح.
- **Endpoint الجاري:** `GET /api/students` محمي بـ `auth:sanctum` و`not.blocked`، ويستخدم `Api\\StudentController@index` لجلب سجلات المستخدم الحالي بصيغة JSON مع Pagination، مع فحص `viewAny`.
- **Token:** تم إنشاء Personal Access Token عبر Tinker بنجاح. لم تُسجل قيمة التوكن في هذا الملف حفاظاً على السرية.
- **اختبار Postman:** ثُبّت Postman وتعرّف المتعلم على إنشاء HTTP Request واختيار GET. بعد إعداد Bearer Token ظهر Status Code بقيمة `200`، لكن محتوى Body الذي أرسله المتعلم كان صفحة تسجيل الدخول HTML، وليس JSON الخاص بالطلاب.
- **التشخيص:** لا نعدّ Endpoint ناجحاً بعد؛ ظهور HTML لصفحة تسجيل الدخول يشير إلى أن الطلب لا يزال يسلك مسار إعادة التوجيه/تسجيل الدخول أو أن إعدادات الطلب تحتاج فحصاً. قيمة 200 قد تكون نتيجة اتباع Postman لإعادة توجيه انتهت بصفحة تسجيل الدخول، لذلك لا تكفي وحدها لإثبات نجاح API.
- **الخطوة التشخيصية التالية:** التأكد من وجود وتفعيل Header `Accept: application/json` في Postman، ثم فحص إعداد Authorization ونتيجة الاستجابة/سجل الطلب قبل تغيير كود Laravel. لا يرسل المتعلم Token أو Cookies أو Session values إلى المحادثة.
- **قرار الإغلاق:** 🟡 الغرفة 16 مستمرة؛ الشرح النظري أُنجز والتطبيق العملي قيد الاختبار. لم يُعتمد نجاح أول Endpoint بعد.
- **نقطة الاستئناف:** متابعة تشخيص استجابة `GET /api/students` حتى تظهر JSON فعلية، ثم شرح بنية Pagination Response والانتقال إلى Endpoint التالي.

### 2026-12-13 — الغرفة 16: عرض طالب واحد

- أضفت: `GET /api/students/{student}` ودالة `show`.
- تعلمت: Route Model Binding و`authorize` والفرق بين 403 و404.
- الاختبار: طالب 8 رجع 200، وطالب 999 رجع 404.
- الأسئلة: 9/10.
- ملاحظة مفتوحة: قانون `view` يسمح لكل مستخدم يشوف أي طالب.
- الخطوة التالية: إضافة طالب (POST).

### 2026-12-13 — الغرفة 16: إضافة طالب

- أضفت: `POST /api/students` ودالة `store`، مع `StoreStudentRequest` للفحص.
- تعلمت: Validation وحفظ الصورة و`DB::transaction` والفرق عن `store` بالموقع.
- الاختبار: الإضافة رجعت 201 (الطالب رقم 13)، وتكرار الإيميل انرفض برسالة خطأ.
- الأسئلة: 8/10.
- للمراجعة: منو يسوي الفحص (`StoreStudentRequest` مو `api.php`)، وشنو يرجع بعد الحفظ (الموقع صفحة، وAPI بيانات JSON).
- ملاحظة مفتوحة: قانون `view` يسمح لكل مستخدم يشوف أي طالب.
- الكود بعده على الحاسبة وما مرفوع.
- الخطوة التالية: تعديل طالب.

### 2026-12-14 — الغرفة 16: تعديل طالب

- أضفت: `PUT /api/students/{student}` ودالة `update`، مع `UpdateStudentRequest` للفحص.
- تعلمت: `_method = PUT` ويه `form-data`، و`ignore($student)`، ومسح الصورة القديمة بعد نجاح الحفظ.
- الاختبار: تعديل عمر الطالب 13 إلى 21 رجع 200، والصورة بقت مثل ما هي.
- الأسئلة: 10/10.
- ملاحظة مفتوحة: قانون `view` يسمح لكل مستخدم يشوف أي طالب.
- الخطوة التالية: مسح طالب، وبعدها API Resources.
