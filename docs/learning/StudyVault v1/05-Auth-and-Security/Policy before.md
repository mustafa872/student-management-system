---
source_pdf: MASTER-REFERENCE.md#ch21, OUR-LEARNING-HISTORY.md#12.7-12.9, question-bank.md#F
part: 21
keywords: policy before, true false null, admin, blocked, gate before
---

# `Policy::before()` — true / false / null (★★★)

#auth-security #policies #concept

> **حالة الدراسة:** ✅ ضمن الغرفة 12 المكتملة

## نظرة سريعة
| `before()` ترجع | النتيجة | تكمل للـ Ability؟ |
|---|---|---|
| `true` | **سماح** مباشر | لا |
| `false` | **رفض** مباشر | لا |
| `null` | ما قررت | **نعم**، تروح لـ `update()` / `delete()`… |

## المثال (blocked أولاً)
```php
public function before(User $user, string $ability): ?bool
{
    if ($user->is_blocked) {
        return false;   // رفض شامل
    }
    if ($user->is_admin) {
        return true;    // سماح شامل للمشرف غير المحظور
    }
    return null;        // كمّل لدالة الفعل
}
```
```
before()
  ├─ blocked? ──yes──► false ✋
  ├─ admin?   ──yes──► true  ✅
  └─ null ──► update(): $user->id === $student->user_id ?
```

## جدول الحالات
| المستخدم | `before` | القرار النهائي |
|---|---|---|
| Blocked | `false` | رفض |
| Admin (غير محظور) | `true` | سماح |
| عادي + مالك | `null` → `update` = true | سماح |
| عادي + غير مالك | `null` → `update` = false | رفض |
| **Admin + Blocked** | `false` (blocked أولاً) | **رفض** |

> [!danger] الترتيب يغيّر النتيجة
> إذا فحصت `is_admin` **أولاً**، المشرف المحظور ياخذ `true` وما يوصل لشرط الحظر أبداً. إذا الحظر لازم يغلب، افحصه أول.

## حالة حدّية: Ability بدون Method
> [!important] قاعدة Laravel 12
> `Policy::before()` **ما تنستدعى** إذا الـ Policy ما بيها Method بنفس اسم الـ Ability. مثلاً `export` بدون `export()`: وجود `before()` ما يضمن السماح.

## `Gate::before()` مقابل `Policy::before()`
| | `Gate::before()` | `Policy::before()` |
|---|---|---|
| المكان | `AppServiceProvider::boot()` | داخل Policy معيّنة |
| النطاق | **كل** الفحوصات بالتطبيق | Model واحد |

> [!warning] الحقول افتراضية
> `is_admin` و`is_blocked` بهذا المثال **لأغراض الدرس**. تأكد إنها موجودة بالـ Migrations قبل الاستخدام الفعلي.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| `null` من `before` | **كمّل** لفحص الـ Ability |
| admin + blocked، admin يتفحص أولاً | **سماح** (ما يوصل للشرط الثاني) |
| الحظر يغلب على المشرف | افحص **blocked أولاً** |
| Ability ما إلها Method | `before` **ما تنفّذ** |

## Related Notes
- [[Policies and Gates]] · [[Security Layers]] · [[Middleware]] (`not.blocked`)
- تدريب: [[Auth and Security Practice]] · [[Exam Traps]]
