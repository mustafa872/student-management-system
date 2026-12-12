---
source_pdf: MASTER-REFERENCE.md#ch26
part: 26
keywords: collections, map, filter, pluck, groupBy
---

# Collections وHelpers — التعامل المنظم مع البيانات (★★)

#services #collections #concept

> **حالة الدراسة:** ⬜

## نظرة سريعة
| الدالة | شنو تسوي | مثال النتيجة |
|---|---|---|
| `pluck('name')` | تستخرج حقل واحد | `['Ali', 'Sara']` |
| `map(fn)` | **تحوّل** كل عنصر | أسماء بحروف كبيرة |
| `filter(fn)` | **تختار** العناصر اللي تطابق | الأعمار ≥ 18 |
| `where('stage', 'First')` | فلترة حسب حقل | طلاب First |
| `groupBy('stage')` | تجميع حسب حقل | `['First' => [...], ...]` |
| `sum('age')` / `avg('age')` | حساب | رقم |
| `each(fn)` | تنفّذ إجراء على كل عنصر | (ما ترجع Collection جديدة مفيدة) |
| `first()` / `count()` | أول عنصر / العدد | |
| `sortBy('name')` | ترتيب | |

## مثال
```php
$students = collect([
    ['name' => 'Ali',  'stage' => 'First',  'age' => 20],
    ['name' => 'Sara', 'stage' => 'Second', 'age' => 17],
]);

$names  = $students->pluck('name');                       // ['Ali','Sara']
$upper  = $names->map(fn ($n) => strtoupper($n));         // ['ALI','SARA']
$adults = $students->filter(fn ($s) => $s['age'] >= 18);  // Ali بس
```
> [!tip] Chaining
> كل دالة ترجع Collection **جديدة**، والأصلية ما تتغير. تقدر تسلسلها: `->filter()->pluck()->sort()`.

## Collection مقابل Query (الأهم!)
```
Student::where('stage','First')->paginate(20)    ─► الفلترة بالـ DB      ✅ سريع
Student::all()->where('stage','First')           ─► يسحب **كل** الجدول للذاكرة ثم يفلتر ❌
```
| | `Student::where(...)` | `$collection->where(...)` |
|---|---|---|
| ينفّذ بـ | **SQL** | **PHP بالذاكرة** |
| مع آلاف الصفوف | مناسب | بطيء ويستهلك ذاكرة |

> [!important] Eloquent Collection
> `Student::get()` يرجع **Eloquent Collection** فيها Models، وتقدر تسوي عليها `load()`. الـ `collect([...])` عادية وما إلها علاقة بالـ DB.

> [!tip] LazyCollection
> لملايين الصفوف: `Student::cursor()` أو `lazy()` تجيب صف صف بدل ما تحمّل الكل بالذاكرة.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| أسماء بس من قائمة | **`pluck('name')`** |
| تحويل كل قيمة | **`map`** |
| اختيار حسب شرط | **`filter`** |
| آلاف الطلاب، فلترة | **بالـ Query** مو بالـ Collection |

## Related Notes
- [[Eloquent Models]] · [[Query Builder and Transactions]] · [[Eager Loading and Performance]]
- تدريب: [[Services Practice]] · [[Exam Traps]]
