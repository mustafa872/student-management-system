---
source_pdf: MASTER-REFERENCE.md#ch14, OUR-LEARNING-HISTORY.md#7.2
part: 14
keywords: migrations, schema, foreign key, index, rollback
---

# Migrations وSchema وIndexes (★★★)

#database #migrations #concept

> **حالة الدراسة:** ✅

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Migration** | ملف PHP يوصف تغيير على بنية DB، قابل للتشغيل والتراجع |
| **Schema** | بنية الجداول والأعمدة |
| `up()` | ينفّذ التغيير |
| `down()` | يعكس التغيير (Rollback) |
| **Foreign Key** | ربط مرجعي يحافظ على سلامة البيانات |
| **Index** | يسرّع البحث، يكلّف بالكتابة والتخزين |

## مثال
```php
return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->unique();
            $table->unsignedTinyInteger('age');
            $table->string('stage');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('students'); }
};
```
| السطر | المعنى |
|---|---|
| `foreignId('user_id')->constrained()` | `user_id` يشير لـ `users.id` |
| `cascadeOnDelete()` | حذف المستخدم **يحذف طلابه** (قرار تصميم!) |
| `->unique()` | Index فريد بالـ DB |
| `->nullable()` | يقبل `null` |
| `timestamps()` | `created_at` و`updated_at` |

> [!warning] `cascadeOnDelete` مو دائماً صح
> بدائل: `restrictOnDelete()` (يمنع الحذف) أو `nullOnDelete()` (يخلي القيمة null). فكّر بالنتيجة قبل ما تختار.

## الأوامر وخطورتها
| الأمر | شنو يسوي | الخطورة |
|---|---|---|
| `migrate:status` | يعرض الحالة | آمن |
| `make:migration add_phone_to_students_table --table=students` | ينشئ ملف | آمن |
| `migrate` | ينفّذ الـ Migrations الجديدة | يغيّر DB |
| `migrate:rollback` | يرجع آخر دفعة (`down()`) | ممكن يحذف أعمدة وبيانات |
| `migrate:fresh` | **يحذف كل الجداول** ويعيد بناءها | ☠️ يمسح كل البيانات |

> [!danger] `migrate:fresh`
> لا تشغّله على قاعدة مشروعك الحقيقية أبداً. خذ Backup وراجع الـ Migration قبل التشغيل.

## Schema مشروعك
```
users 1───* students 1───1 cards
               │ 1
               *
             books
students *───* courses   (عبر Pivot: course_student)
```

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| Model ينشئ الجدول بنفسه؟ | **لا**، الـ Migration هي اللي تنشئه |
| `unique` بالـ Validation يعوّض الـ Index؟ | **لا**، نحتاج الاثنين → [[SQL and PDO]] |
| إضافة عمود لجدول موجود | `make:migration ... --table=students` |

## Related Notes
- [[Eloquent Models]] · [[Eloquent Relationships]] · [[SQL and PDO]]
- [[Factories and Seeders]] · تدريب: [[Database Practice]] · [[Exam Traps]]
