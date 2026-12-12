---
source_pdf: MASTER-REFERENCE.md#ch16, OUR-LEARNING-HISTORY.md#7.3, OUR-LEARNING-HISTORY.md#8
part: 16
keywords: eloquent, orm, fillable, mass assignment, scopes, casts
---

# Eloquent — Models, CRUD, Scopes, Casting (★★★)

#database #eloquent #concept

> **حالة الدراسة:** ✅ CRUD · ⬜ Scopes وCasts

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **ORM** | يمثل صفوف DB ككائنات PHP |
| **Model** | كلاس مربوط بجدول (`Student` ↔ `students`) |
| **Mass Assignment** | تعيين حقول كثيرة دفعة وحدة بـ `create()`/`update()` |
| `$fillable` | الحقول **المسموح** بيها بالـ Mass Assignment |
| **Scope** | منطق استعلام مكرر بدالة |
| **Cast** | تحويل نوع القيمة عند القراءة/الحفظ |

## CRUD
```php
Student::all();                          // كل السجلات (خطر مع جداول كبيرة)
Student::find(5);                        // Model أو null
Student::findOrFail(5);                  // Model أو 404
Student::where('stage', 'Third')->latest()->paginate(5);
Student::create($validated);             // إنشاء
$student->update(['stage' => 'Fourth']); // تعديل
$student->delete();                      // حذف (الصورة ما تنحذف!)
```

## Mass Assignment والملكية
```php
protected $fillable = ['name', 'email', 'age', 'stage', 'image', 'user_id'];

// ✅ الصحيح:
$validated['user_id'] = $request->user()->id;
Student::create($validated);

// ❌ الخطر:
Student::create($request->all());   // المستخدم يقدر يرسل user_id=1
```
> [!danger] تزوير الملكية
> إذا `user_id` ضمن `$fillable` ومرّرت `$request->all()`، أي مستخدم يقدر يسجّل طالب **باسم شخص ثاني**.

## Scopes وCasts
```php
protected function casts(): array { return ['age' => 'integer']; }

public function scopeInStage($query, string $stage)
{
    return $query->where('stage', $stage);
}
// Student::inStage('Third')->get();
```
> [!tip] Laravel 12
> تقدر تكتب Scope بـ Attribute `#[Scope]` على دالة protected بدل البادئة `scope`، والطريقتين تشتغلن.

## Query مقابل Collection
```
Student::where(...)   ─► Builder (ما نُفّذ)  ─► الفلترة بالـ DB ✅
        ->get()       ─► Collection بالذاكرة ─► الفلترة بـ PHP (أبطأ مع آلاف الصفوف)
```

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| `find(99)` وما موجود | **`null`** |
| `findOrFail(99)` | **404** (ModelNotFoundException) |
| `delete()` يحذف الصورة؟ | **لا** → [[File Storage]] |
| آلاف الطلاب بصفحة | **`paginate()`** مو `all()` |

## Related Notes
- [[Eloquent Relationships]] · [[Query Builder and Transactions]] · [[Validation and Form Requests]]
- [[Collections]] · [[Authentication]] · تدريب: [[Database Practice]] · [[Exam Traps]]
