---
source_pdf: MASTER-REFERENCE.md#ch02, OUR-LEARNING-HISTORY.md#2
part: 02
keywords: php variables, types, arrays, functions, comparison
---

# PHP الأساسية — Variables, Types, Arrays, Functions (★★★)

#foundations #php-basics #concept

> **حالة الدراسة:** ✅ (Functions من الصفر 📘 تحتاج تثبيت — progress.md)

## نظرة سريعة
| المفهوم | مثال | ملاحظة |
|---|---|---|
| Variable | `$name = 'Ali';` | يبدأ بـ `$` |
| Types | `string`, `int`, `bool`, `array`, `null` | `null` = غياب قيمة، مو `false` |
| Indexed Array | `['First', 'Second']` | المفاتيح أرقام 0، 1… |
| Associative Array | `['name' => 'Ali']` | المفاتيح نصوص |
| Function | `function f(int $a): bool` | نوع الوسيط + نوع النتيجة |

## Functions
```php
function canEnroll(int $age, bool $active): bool
{
    return $age >= 6 && $active;
}
echo canEnroll(20, true) ? 'Allowed' : 'Denied';
```
- `int $age` → **Type Declaration** للوسيط، و`: bool` → نوع الـ **return**.
- `&&` = الشرطين لازم يتحققون، و`?:` شرط مختصر (Ternary).
- داخل منطق الأعمال نستخدم **`return` مو `echo`** حتى نقدر نعيد استخدام النتيجة.

## Loops وArrays
```php
$students = [['name' => 'Ali'], ['name' => 'Sara']];
foreach ($students as $student) {
    echo $student['name'];
}
```

## المقارنة: `==` مقابل `===`
| التعبير | النتيجة | السبب |
|---|---|---|
| `5 == '5'` | `true` | مقارنة مرنة، تحوّل النوع |
| `5 === '5'` | `false` | القيمة **والنوع** |
| `null == false` | `true` | تحويل مرن |
| `null === false` | `false` | نوعين مختلفين |

> [!warning] فخ `empty()`
> `empty('0')` ترجع **true**. إذا القيمة `0` مقبولة بنظامك (مثل درجة صفر)، `empty` راح ترفضها بالغلط. استخدم `isset()` أو `=== ''`.

## `isset()` و`empty()`
| الدالة | ترجع true لما… |
|---|---|
| `isset($x)` | المتغير موجود وقيمته مو `null` |
| `empty($x)` | المتغير مو موجود أو قيمته "فارغة": `''`, `0`, `'0'`, `null`, `false`, `[]` |

## Superglobals
`$_GET` (بيانات URL)، `$_POST` (بيانات Form)، `$_SERVER['REQUEST_METHOD']` (نوع الطلب). الترتيب الصحيح لمعالجة Form:
```
if (POST) → استلم → trim/validate → ارفض الفارغ → INSERT محضّر (prepare)
```
(من ERR-002 بسجل الأخطاء.)

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| ناتج `var_dump(5 === '5')` | **false** |
| تحقق إن قيمة ضمن قائمة بدقة | `in_array($v, $list, true)` (الوسيط الثالث = strict) |
| دالة ترجع نتيجة قابلة للاستخدام | **`return`** مو `echo` |

## Related Notes
- [[PHP OOP]] · [[SQL and PDO]] · [[Policies and Gates]] (`===` بقاعدة الملكية)
- تدريب: [[Foundations Practice]] · [[Exam Traps]]
