---
source_pdf: MASTER-REFERENCE.md#ch43, OUR-LEARNING-HISTORY.md#14
part: 43
keywords: comparisons, confusing pairs, differences, review
---

# المقارنات اللي يسهل الخلط بينها (★★★)

#project-review #comparisons #concept

> **حالة الدراسة:** 📘 مرجع مراجعة. اختار 5 أزواج واشرحها كأنك مدرّس

## Controllers وRoutes
| A | B | الفرق | الملاحظة |
|---|---|---|---|
| `edit()` | `update()` | صفحة التعديل / حفظ التعديل | [[Routing]] |
| `create()` | `store()` | Form جديد / حفظ | [[Routing]] |
| `show()` | `index()` | سجل واحد / مجموعة | [[Routing]] |
| `view()` | `redirect()` | HTML مباشر / 302 لرابط جديد | [[Controllers and Responses]] |
| `resource` | `apiResource` | 7 مسارات / بدون create وedit | [[REST API and Resources]] |

## Authorization
| A | B | الفرق | الملاحظة |
|---|---|---|---|
| `viewAny()` | `view()` | قائمة / سجل واحد | [[Policies and Gates]] |
| `@can` | `authorize()` | واجهة / فرض بالسيرفر | [[Policies and Gates]] |
| `Gate::allows()` | `Gate::authorize()` | Boolean / Exception 403 | [[Policies and Gates]] |
| `Auth::id()` | `$student->user_id` | المستخدم الحالي / مالك السجل | [[Authentication]] |
| `null` | `false` بـ `before()` | كمّل الفحص / رفض | [[Policy before]] |
| `Gate::before` | `Policy::before` | كل التطبيق / Policy وحدة | [[Policy before]] |
| Authentication | Authorization | مَن أنت / شنو مسموح | [[Authentication]] |
| `auth` | `auth:sanctum` | Session ويب / Token أو Session | [[Sanctum]] |

## Eloquent وDB
| A | B | الفرق | الملاحظة |
|---|---|---|---|
| `with()` | `load()` | قبل الجلب / بعد الجلب | [[Eager Loading and Performance]] |
| `$student->courses` | `$student->courses()` | Collection / Query علاقة | [[Eloquent Relationships]] |
| `attach()` | `sync()` | إضافة / مطابقة القائمة | [[Eloquent Relationships]] |
| `get()` | `first()` | Collection / سجل أو null | [[Query Builder and Transactions]] |
| `find()` | `findOrFail()` | null / 404 | [[Eloquent Models]] |
| `where` | `having` | قبل التجميع / بعد التجميع | [[Query Builder and Transactions]] |
| Query `where` | Collection `where` | SQL / ذاكرة PHP | [[Collections]] |
| `$request->all()` | `validated()` | كل المدخلات / المتحقق منها | [[Validation and Form Requests]] |
| `migrate` | `migrate:fresh` | الجديد بس / حذف كل الجداول | [[Migrations]] |

## الخدمات والتشغيل
| A | B | الفرق | الملاحظة |
|---|---|---|---|
| `bind` | `singleton` | نسخة جديدة / نفس النسخة | [[Service Container and DI]] |
| `register()` | `boot()` | تسجيل / تهيئة | [[Service Providers and Facades]] |
| Event | Job | "صار شي" / "سوِّ مهمة" | [[Events and Listeners]] |
| Scheduler | Queue Worker | متى / مَن ينفّذ | [[Scheduling and Commands]] |
| `Hash::make` | Encryption | أحادي / قابل للفك | [[Authentication]] |
| `config()` | `env()` | بالكود / داخل config بس | [[Deployment]] |
| `npm run dev` | `npm run build` | تطوير / إنتاج | [[Frontend and Vite]] |
| `{{ }}` | `{!! !!}` | Escape / HTML خام | [[Blade]] |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| "هل `allows` false يعني 403؟" | **لا** |
| "`with` أو `load`؟" | حسب: Model **موجود** أو لا |

## Related Notes
- [[Student Management Project]] · [[Quick Reference]] · [[Exam Traps]]
- تدريب: [[Project Review Practice]]
