---
source_pdf: MASTER-REFERENCE.md#ch18, PRACTICE-LABS.md#LAB-04
part: 18
keywords: n+1, eager loading, with, load, withCount, pagination
---

# N+1 وEager Loading وPagination والأداء (★★★)

#database #performance #concept

> **حالة الدراسة:** ✅ `with`/`load` · 📘 قياس N+1 قبل/بعد

## مشكلة N+1
```blade
@foreach (Student::paginate(100) as $student)
    {{ $student->user->name }}   {{-- كل لفّة = Query جديد --}}
@endforeach
```
```
Query 1:    SELECT * FROM students LIMIT 100
Query 2:    SELECT * FROM users WHERE id = 1
Query 3:    SELECT * FROM users WHERE id = 2
...
Query 101:  SELECT * FROM users WHERE id = ...
            ───────────────────────────────── = 1 + N
```

## الحل: Eager Loading
```php
$students = Student::with(['user', 'card'])->paginate(5);
// Query 1: students   Query 2: users WHERE id IN (...)   Query 3: cards WHERE student_id IN (...)
```

## الأدوات
| الدالة | متى | النتيجة |
|---|---|---|
| `with(['user'])` | **قبل** جلب Models (على Query) | يحمّل العلاقة مقدماً |
| `load(['books'])` | **بعد** ما جبت Model | يحمّل على الموجود |
| `withCount('books')` | تحتاج العدد بس | يضيف `books_count` بدون تحميل الكتب |
| `paginate(5)` | صفحات مع العدد الكلي | Query للصفحة + Query `COUNT` |
| `simplePaginate(5)` | بس "التالي/السابق" | بدون `COUNT`، أخف |

> [!tip] حماية مسبقة
> `Model::preventLazyLoading(! app()->isProduction());` بـ `AppServiceProvider::boot()` يطلّع Exception عند أي Lazy Loading أثناء التطوير، فتكشف الـ N+1 بسرعة.

> [!warning] `@can` داخل Loop
> إذا الـ Policy تستخدم علاقة غير محمّلة، كل `@can` ممكن يسوي Query إضافي.

## الأداء مو بس عدد Queries
| العامل | الإجراء |
|---|---|
| حجم البيانات | لا تستخدم `all()` على جدول كبير |
| الأعمدة | `select('id','name')` إذا ما تحتاج الكل |
| Indexes | على الأعمدة اللي تبحث بيها |
| قياس | `DB::listen` أو Debugbar، **لا تفترض بدون قياس** |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| جدول طلاب يعرض اسم المالك | **`with('user')`** |
| عندي `$student` جاهز وأحتاج كتبه | **`load('books')`** |
| أحتاج عدد الكتب بس | **`withCount('books')`** |
| 100 طالب بدون Eager | **101** Query |

## Related Notes
- [[Eloquent Relationships]] · [[Query Builder and Transactions]] · [[Cache and Rate Limiting]]
- تدريب: [[Database Practice]] · [[Exam Traps]]
