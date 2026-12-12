---
source_pdf: MASTER-REFERENCE.md#ch05, OUR-LEARNING-HISTORY.md#4
part: 05
keywords: sql, pdo, prepared statements, primary key, foreign key
---

# SQL وقواعد البيانات وPDO (★★★)

#foundations #sql-pdo #concept

> **حالة الدراسة:** ✅ (JOINs المتقدمة وTransactions بـ PDO ⏳)

## نظرة سريعة
| المصطلح | المعنى | مثال |
|---|---|---|
| **Primary Key** | يميّز كل سجل | `students.id` |
| **Foreign Key** | يربط جدول بجدول | `students.user_id → users.id` |
| **Constraint** | قيد يمنع بيانات غلط | `UNIQUE` على email |
| **Index** | يسرّع البحث، يكلّف بالكتابة | index على `email` |
| **JOIN** | يجمع بيانات جدولين | students + users |
| **Transaction** | عمليات تنجح كلها أو تفشل كلها | نقل طالب |

## CRUD بـ SQL
```sql
SELECT id, name FROM students WHERE stage = 'First';          -- Read
INSERT INTO students (name, email, age, stage)
  VALUES ('Ali', 'ali@example.test', 20, 'First');             -- Create
UPDATE students SET age = 21 WHERE id = 1;                     -- Update
DELETE FROM students WHERE id = 1;                             -- Delete
```

> [!danger] بدون `WHERE`
> `UPDATE students SET stage = 'Fourth';` يغيّر **كل** الطلاب. ونفس الشي مع `DELETE`.

## PDO و Prepared Statements
```php
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$stmt->execute(['id' => 7]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
```
```
prepare() ── SQL بيه مكان فارغ (:id)
execute() ── القيمة تنرسل لوحدها ──► ما تنخلط بنص SQL ──► حماية من SQL Injection
```
| الدالة | ترجع |
|---|---|
| `fetch()` | صف واحد (Array) أو **`false`** إذا ماكو |
| `fetchAll()` | كل الصفوف (Array of arrays)، أو `[]` إذا ماكو |

## Validation مقابل `UNIQUE`
| الطبقة | تحمي من |
|---|---|
| Validation بالتطبيق | رسالة واضحة للمستخدم |
| `UNIQUE` بقاعدة البيانات | التكرار حتى لو طلبين وصلوا **بنفس اللحظة** (Race Condition) |

> [!important] نحتاج الاثنين
> Validation وحدها ما تمنع طلبين متزامنين. القيد بالـ DB هو الضمان النهائي → [[Migrations]].

> [!warning] قبل إضافة `UNIQUE`
> افحص البيانات الموجودة. إذا بيها تكرار، الـ Migration راح تفشل (من التنبيهات الوقائية بسجل الأخطاء).

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| إدخال المستخدم بنص SQL | **`prepare()` + `execute()`** |
| `fetch()` والسجل ما موجود | **`false`** |
| نريد email فريد 100% | Validation **+** `UNIQUE` بالـ DB |

## Related Notes
- [[Query Builder and Transactions]] · [[Migrations]] · [[Eloquent Models]]
- [[Security Layers]] · تدريب: [[Foundations Practice]] · [[Exam Traps]]
