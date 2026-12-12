---
source_pdf: MASTER-REFERENCE.md#ch37-41, PRACTICE-LABS.md#LAB-10
part: 37-41
keywords: practice, vite, localization, deployment, architecture, ecosystem
---

# تدريب الإنتاج والاحتراف (10 أسئلة)

#practice #production

## Related Concepts
- [[Frontend and Vite]] · [[Localization and Time]] · [[Deployment]] · [[Architecture and SOLID]] · [[Advanced Ecosystem]]

> [!hint]- الأنماط الأساسية (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | Assets للإنتاج | `npm run build` |
> | الإنتاج | `APP_DEBUG=false` |
> | Login بـ Google | Socialite |
> | تخزين الوقت | UTC |

---

## Question 1 - dev مقابل build [recall]
> شنو الفرق بين `npm run dev` و`npm run build`؟ وهل `build` ينشئ جداول؟

> [!answer]- اعرض الجواب
> `dev` يراقب التعديلات بالتطوير، و`build` ينتج Assets للإنتاج. و`build` **ما يلمس** قاعدة البيانات.

---

## Question 2 - APP_DEBUG [recall]
> ليش `APP_DEBUG=true` خطر بالإنتاج؟

> [!answer]- اعرض الجواب
> يعرض للزائر **Stack Trace** ومسارات وأحياناً قيم إعدادات، وهذي معلومات تساعد المهاجم.

---

## Question 3 - APP_KEY [recall]
> ليش ما نعيد توليد `APP_KEY` بالإنتاج؟

> [!answer]- اعرض الجواب
> تغييره **يكسر** الجلسات الحالية والبيانات المشفّرة، لأنها انشفرت بالمفتاح القديم.

---

## Question 4 - الترجمة [recall]
> شلون تعرض نص "تم إنشاء الطالب" بلغتين بدون نص ثابت؟

> [!answer]- اعرض الجواب
> ملفات `lang/ar/students.php` و`lang/en/students.php` بنفس الـ Key، والعرض بـ `{{ __('students.created') }}`. إذا مجلد `lang` ما موجود: `php artisan lang:publish`.

---

## Question 5 - SOLID [recall]
> شنو معنى حرف **S** وحرف **D** بـ SOLID؟

> [!answer]- اعرض الجواب
> **S**: Single Responsibility، كل وحدة إلها مسؤولية وحدة. **D**: Dependency Inversion، اعتمد على Interface مو على كلاس محدد.

---

## Question 6 - Sanctum مقابل Passport [recall]
> متى تحتاج Passport بدل Sanctum؟

> [!answer]- اعرض الجواب
> لما تحتاج **OAuth2 Server** كامل، يعني تطبيقات طرف ثالث تطلب صلاحية من مستخدميك. لـ API تطبيقك وSPA وMobile يكفي Sanctum.

---

## Question 7 - Checklist [application]
> رتّب 5 خطوات أساسية قبل نشر المشروع.

> [!answer]- اعرض الجواب
> 1) Backup للـ DB والملفات. 2) `APP_DEBUG=false` وأسرار آمنة. 3) مراجعة الـ Migrations وخطة Rollback، ثم `migrate --force`. 4) `npm run build` و`storage:link` و`optimize`. 5) Cron للـ Scheduler، وWorker للـ Queue مع `queue:restart`، وHTTPS.

---

## Question 8 - تسجيل مركّب [application]
> تسجيل طالب يحتاج: إنشاء بطاقة، ربط دورات، إيميل، Audit. شلون توزعها على الطبقات؟

> [!answer]- اعرض الجواب
> Controller يسوي authorize + validate (أو Form Request). عمليات DB (طالب + بطاقة + دورات) داخل `DB::transaction`، وممكن بـ Service. بعد الـ Commit: Event، وListeners بالطابور للإيميل والـ Audit.

---

## Question 9 - env بعد config:cache [analysis]
> بعد النشر و`php artisan config:cache`، كود بالـ Controller يستخدم `env('STAGES_API_KEY')` صار يرجع null. حلّل السبب والحل.

> [!answer]- اعرض الجواب
> بعد كاش الإعدادات، Laravel **ما يقرأ** `.env`، فـ `env()` خارج ملفات config ترجع null. الحل: انقل القيمة لـ `config/services.php` (`'key' => env('STAGES_API_KEY')`) واستخدم `config('services.stages.key')`.

---

## Question 10 - Octane أولاً؟ [analysis]
> طالب يريد يضيف Octane وRedis وHorizon لمشروعه الحالي قبل ما يكمل الـ Policies والاختبارات. حلّل هذا القرار.

> [!answer]- اعرض الجواب
> قرار غلط بالترتيب. هذي الأدوات تحل مشاكل **حمل عالي** مو موجودة حالياً، وتضيف تعقيد تشغيلي. الأولوية: تثبيت Controllers وPolicies وTests، وبعدين **القياس**، ثم إضافة أداة إذا ظهرت حاجة حقيقية.

---

> [!summary]- ملخص الأنماط (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | `env()` null بالإنتاج | استخدم `config()` |
> | Jobs بكود قديم | `queue:restart` |
> | Debug محلي | Telescope |
> | Interface لكل CRUD | مبالغة |
