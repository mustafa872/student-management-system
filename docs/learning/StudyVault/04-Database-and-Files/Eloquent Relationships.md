---
source_pdf: MASTER-REFERENCE.md#ch17, OUR-LEARNING-HISTORY.md#10
part: 17
keywords: relationships, hasOne, hasMany, belongsToMany, pivot, sync
---

# Eloquent Relationships — One-to-One إلى Polymorphic (★★★)

#database #relationships #concept

> **حالة الدراسة:** ✅ العلاقات الأربع الأساسية · ⬜ Polymorphic وhasManyThrough

## نظرة سريعة (علاقات مشروعك)
| العلاقة | من Student | Foreign Key المفترض | مثال |
|---|---|---|---|
| **belongsTo** | `user()` | `students.user_id` | الطالب يتبع مستخدم |
| **hasOne** | `card()` | `cards.student_id` | بطاقة وحدة |
| **hasMany** | `books()` | `books.student_id` | عدة كتب |
| **belongsToMany** | `courses()` | Pivot `course_student` (`course_id`, `student_id`) | عدة دورات |

```php
public function user(): BelongsTo        { return $this->belongsTo(User::class); }
public function card(): HasOne           { return $this->hasOne(Card::class); }
public function books(): HasMany         { return $this->hasMany(Book::class); }
public function courses(): BelongsToMany { return $this->belongsToMany(Course::class); }
```
> [!tip] اسم الـ Pivot الافتراضي
> اسمين المودلين بالمفرد، **بترتيب أبجدي**، بينهم `_`: `course` + `student` = `course_student`.

## Pivot (Many-to-Many)
```
students            course_student             courses
┌────┐            ┌────────────┬───────────┐   ┌────┐
│ id │◄───────────│ student_id │ course_id │──►│ id │
└────┘            └────────────┴───────────┘   └────┘
```
الـ Pivot يحتاج **مفتاحين** لأن كل صف يربط طالب **واحد** بدورة **وحدة**.

## إدارة روابط الـ Pivot
| الدالة | التأثير |
|---|---|
| `attach(2)` | يضيف رابط (ممكن يكرر إذا ماكو unique) |
| `detach(3)` | يشيل رابط |
| `sync([1, 3])` | يخلي الروابط **بالضبط** = القائمة (يضيف وينقص) |
| `syncWithoutDetaching([4])` | يضيف بدون ما يشيل الموجود |
| `sync([])` | **يشيل كل** روابط الطالب |

> [!warning] `sync([])`
> ما يحذف الدورات نفسها من جدول `courses`، بس يفصل كل روابط الطالب. لا تجرّبه على بيانات حقيقية.

## `courses` مقابل `courses()`
| | `$student->courses` | `$student->courses()` |
|---|---|---|
| النوع | Collection (النتائج) | Relationship / Query Builder |
| استخدام | عرض | إضافة شروط أو `sync`/`attach` |

## علاقات متقدمة (مستقبلاً)
- **hasManyThrough**: وصول عبر جدول وسيط (User → Students → Books).
- **Polymorphic** (`morphMany`/`morphTo`): تعليق يتبع طالب **أو** كتاب عبر `commentable_type` + `commentable_id`.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| طالب عنده بطاقة وحدة | **hasOne** |
| طالب عنده كتب كثيرة | **hasMany** |
| طلاب ↔ دورات | **belongsToMany** + Pivot |
| خلي الدورات = [1,2] بالضبط | **`sync([1,2])`** |

## Related Notes
- [[Eloquent Models]] · [[Eager Loading and Performance]] · [[Migrations]]
- [[Student Management Project]] · تدريب: [[Database Practice]] · [[Exam Traps]]
