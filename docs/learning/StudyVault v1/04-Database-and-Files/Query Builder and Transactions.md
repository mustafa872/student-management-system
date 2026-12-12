---
source_pdf: MASTER-REFERENCE.md#ch15, progress.md#room-14, OUR-LEARNING-HISTORY.md#2026-12-12
part: 15
keywords: query builder, aggregates, group by having, clone, db transaction
---

# Query Builder وTransactions وRaw SQL (★★★)

#database #query-builder #concept

> **حالة الدراسة:** ✅ الغرفة 14 مكتملة 2026-12-12 (الاختبار الختامي 6/6)

## نظرة سريعة
| الدالة | مكافئ SQL | ترجع |
|---|---|---|
| `where('stage', 'Third')` | `WHERE stage = 'Third'` | Builder |
| `whereIn('stage', [...])` | `WHERE stage IN (...)` | Builder |
| `whereBetween('age', [18, 25])` | `WHERE age BETWEEN 18 AND 25` | Builder |
| `select('id', 'name')` | `SELECT id, name` | Builder |
| `orderBy('name')` | `ORDER BY name` | Builder |
| `get()` | تنفيذ | **Collection** (ممكن فارغة) |
| `first()` | `LIMIT 1` | سجل واحد أو **`null`** |
| `count()` / `avg()` / `min()` / `max()` | دوال تجميع | رقم |
| `groupBy('stage')` | `GROUP BY stage` | Builder |
| `having('total', '>', 1)` | `HAVING ...` | Builder |

## إحصائيات حسب المرحلة (التطبيق اللي سويته)
```php
$stats = DB::table('students')
    ->where('user_id', auth()->id())
    ->select('stage', DB::raw('COUNT(*) as total'), DB::raw('AVG(age) as avg_age'))
    ->groupBy('stage')
    ->having('total', '>', 0)
    ->get();
```
| | `WHERE` | `HAVING` |
|---|---|---|
| يفلتر | **الصفوف** قبل التجميع | **المجموعات** بعد `GROUP BY` |
| يستخدم دوال تجميع؟ | لا | نعم (`COUNT`, `AVG`) |

## `clone`: إعادة استخدام استعلام أساسي
```php
$base = Student::where('user_id', auth()->id());
$count   = (clone $base)->count();
$average = (clone $base)->avg('age');
$adults  = (clone $base)->where('age', '>=', 18)->get();
```
> [!warning] بدون `clone`
> الـ Builder **يتعدّل بمكانه**. إذا أضفت `where` على `$base` بدون clone، كل الاستعلامات اللي بعده تتأثر.

## Transactions
```php
DB::transaction(function () use ($student) {
    $student->update(['stage' => 'Fourth']);
    $student->card()->update(['status' => 'renewed']);
});
```
```
BEGIN ─► عملية 1 ─► عملية 2 ─┬─ كلها نجحت ─► COMMIT  (تنحفظ)
                             └─ Exception  ─► ROLLBACK (كلشي يرجع)
```
> [!important] الملفات خارج الـ Transaction
> `DB::transaction` يحمي عمليات **DB بس**. رفع وحذف الملفات ما يرجع بالـ Rollback → [[File Storage]].

## SQL Injection والأمان
```php
DB::select('select * from students where email = ?', [$email]);   // ✅ Binding
```
> [!danger] أسماء الأعمدة مو Values
> `orderBy($request->sort)` خطر لأن اسم العمود **ما يمر بـ Binding**. استخدم Allowlist:
> `in_array($sort, ['name', 'age'], true)`.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| `get()` مقابل `first()` | Collection / سجل أو null |
| فلترة على `COUNT(*)` | **`having`** |
| عمليتين لازم ينجحون سوية | **`DB::transaction`** |
| نفس الأساس لعدة استعلامات | **`clone`** |

## Related Notes
- [[Eloquent Models]] · [[SQL and PDO]] · [[Collections]] · [[Eager Loading and Performance]]
- تدريب: [[Database Practice]] · [[Exam Traps]]
