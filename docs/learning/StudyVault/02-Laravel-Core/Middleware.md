---
source_pdf: MASTER-REFERENCE.md#ch09
part: 09
keywords: middleware, auth, verified, bootstrap app, request filter
---

# Middleware — بوابات الطلب (★★★)

#laravel-core #middleware #concept

> **حالة الدراسة:** ✅

## نظرة سريعة
| Middleware | يفحص | عند الفشل |
|---|---|---|
| `auth` | هل أنت مسجّل دخول؟ | Web: Redirect لـ login · API (JSON): **401** |
| `verified` | هل البريد مؤكد؟ | Redirect لصفحة التأكيد |
| `auth:sanctum` | Token أو Session صالح؟ | 401 أو Redirect (حسب `Accept`) → [[Sanctum]] |
| `throttle` | عدد الطلبات بالدقيقة | **429** → [[Cache and Rate Limiting]] |
| `not.blocked` | Middleware مخصص بمشروعك | رفض المستخدم المحظور |

## الفكرة
```
Request ─► [auth] ─► [verified] ─► [custom] ─► Controller
              │           │            │
              └──── أي وحدة ممكن توقف الطلب وترجع Response
```
Middleware يشتغل **قبل** (أو بعد) الوصول للـ Controller، على **مجموعة طلبات**.

## Middleware مقابل Policy
| | Middleware | Policy |
|---|---|---|
| السؤال | "مسموح لك تدخل هذي المنطقة؟" | "مسموح لك تسوي هذا الفعل على **هذا السجل**؟" |
| النطاق | مجموعة Routes | سجل واحد (Student رقم 5) |
| مثال | `auth` | `update` يقارن `user_id` |

> [!important] `auth` وحده ما يحمي الملكية
> المستخدم المسجّل ممكن يفتح `/students/5/edit` لطالب غيره. لازم Policy → [[Policies and Gates]].

> [!warning] `verified` مو تلقائي
> يشتغل بس على المسارات اللي تحطه عليها. مسار عليه `auth` بس يقبل مستخدم `email_verified_at = null`.

## Laravel 12: التسجيل بـ `bootstrap/app.php`
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'not.blocked' => \App\Http\Middleware\EnsureUserIsNotBlocked::class,
    ]);
})
```
> [!warning] شروحات Laravel 9 القديمة
> تستخدم `app/Http/Kernel.php`، وهذا الملف **ما موجود** بالهيكل الجديد.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| ضيف يفتح `/students` | **Redirect لـ login** (302) |
| مسجّل يعدّل طالب غيره | `auth` يمرّره، **Policy ترفض 403** |
| متى Middleware بدل Policy؟ | قاعدة **عامة** على طلبات كثيرة (محظور، throttle) |

## Related Notes
- [[Routing]] · [[Authentication]] · [[Policies and Gates]]
- [[Laravel Environment and Lifecycle]] · تدريب: [[Laravel Core Practice]] · [[Exam Traps]]
