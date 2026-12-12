---
source_pdf: MASTER-REFERENCE.md#ch08, PRACTICE-LABS.md#LAB-01
part: 08
keywords: routing, resource routes, named routes, route model binding
---

# Routing وResource Routes وRoute Model Binding (★★★)

#laravel-core #routing #concept

> **حالة الدراسة:** ✅

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Route** | يربط HTTP Method + URL بفعل |
| **Named Route** | اسم ثابت للرابط: `route('students.edit', $student)` |
| **Resource Route** | سطر واحد يولّد 7 مسارات CRUD |
| **Route Model Binding** | `{student}` بالرابط يتحوّل لـ `Student $student` |

## `Route::resource('students', StudentController::class)`
| Method | URL | Action | Route Name |
|---|---|---|---|
| GET | `/students` | `index` | `students.index` |
| GET | `/students/create` | `create` | `students.create` |
| POST | `/students` | `store` | `students.store` |
| GET | `/students/{student}` | `show` | `students.show` |
| GET | `/students/{student}/edit` | `edit` | `students.edit` |
| PUT/PATCH | `/students/{student}` | `update` | `students.update` |
| DELETE | `/students/{student}` | `destroy` | `students.destroy` |

> [!tip] `apiResource`
> `Route::apiResource(...)` نفس الشي **بدون** `create` و`edit`، لأن الـ API ما يحتاج صفحات Form → [[REST API and Resources]].

## مثال من مشروعك
```php
Route::middleware('auth')->group(function () {
    Route::resource('students', StudentController::class);
});
```

## Route Model Binding
```
GET /students/5/edit ─► Laravel يبحث Student::findOrFail(5)
                            ├─ موجود ─► edit(Student $student)
                            └─ ماكو   ─► 404
```
> [!important] اسم الـ Parameter
> `{student}` لازم يطابق اسم المتغير `$student` حتى يشتغل الـ implicit binding.

> [!danger] Binding ما يفحص الملكية
> Route Model Binding يجيب الطالب **بس**. ما يتأكد إنه ملكك. الحماية بالـ Policy → [[Policies and Gates]].

## أدوات إضافية
- `->whereNumber('student')` يقيّد الـ Parameter بأرقام.
- `php artisan route:list --path=students` يعرض المسارات المسجّلة.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| `students.create` مقابل `students.store` | الأولى **تعرض Form**، الثانية **تحفظ** (POST) |
| `GET /students/3/edit` | `edit()`، صفحة بس، ما تحفظ |
| `PUT /students/3` | `update()`، تحفظ |
| Binding يمنع غير المالك؟ | **لا** |

## Related Notes
- [[Middleware]] · [[Controllers and Responses]] · [[HTTP and the Web]]
- تدريب: [[Laravel Core Practice]] · [[Exam Traps]]
