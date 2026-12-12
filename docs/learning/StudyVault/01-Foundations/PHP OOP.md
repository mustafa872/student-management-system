---
source_pdf: MASTER-REFERENCE.md#ch03
part: 03
keywords: oop, class, interface, trait, inheritance
---

# OOP في PHP — Class, Object, Interface, Trait (★★★)

#foundations #oop #concept

> **حالة الدراسة:** ⬜ لم تُدرس كغرفة (Trait لمسناه بـ Laravel بس)

## نظرة سريعة
| المصطلح | المعنى | مثال من Laravel |
|---|---|---|
| **Class** | قالب يجمع بيانات وسلوك | `Student` |
| **Object** | نسخة من الـ Class | `new StudentProfile(...)` |
| **Property** | خاصية | `$name` |
| **Method** | دالة داخل الـ Class | `isAdult()` |
| **Constructor** | يجهّز الكائن عند إنشائه | `__construct()` |
| **Inheritance** | وراثة بـ `extends` | `StudentController extends Controller` |
| **Interface** | عقد Methods لازم تنفّذ بـ `implements` | `ShouldQueue` |
| **Abstract Class** | ما ينشأ مباشرة، يعرّف سلوك مشترك | `abstract class Controller` |
| **Trait** | Methods تنضاف بـ `use` | `AuthorizesRequests`, `HasApiTokens` |
| **Namespace** | اسم كامل للكلاس يمنع التعارض | `App\Models\Student` |

## مثال
```php
class StudentProfile
{
    public function __construct(
        public string $name,
        private int $age
    ) {}

    public function isAdult(): bool
    {
        return $this->age >= 18;
    }
}

$student = new StudentProfile('Ali', 20);
echo $student->name;       // يشتغل: public
// echo $student->age;     // خطأ: private
```
- `new` تنشئ Object، و`$this` يشير للكائن الحالي.
- **Constructor Property Promotion** (PHP 8): كتابة `public string $name` داخل الـ constructor تعرّف الخاصية وتعيّنها بنفس الوقت.

## Visibility
| الكلمة | مَن يوصل لها؟ |
|---|---|
| `public` | الكل |
| `protected` | الكلاس نفسه والكلاسات اللي ترث منه |
| `private` | الكلاس نفسه بس |

## `extends` مقابل `implements` مقابل `use`
| الكلمة | مع | العدد المسموح |
|---|---|---|
| `extends` | Class (وراثة) | **واحد** بس |
| `implements` | Interface (عقد) | عدة Interfaces |
| `use` (داخل الكلاس) | Trait (نسخ Methods) | عدة Traits |

> [!tip] ربط بمشروعك
> خطأ ERR-007: `$this->authorize()` ما اشتغلت لأن الـ Base Controller ما بيه `use AuthorizesRequests;`. الـ Trait هو اللي يضيف الـ Method → [[Error Handling and Debugging]].

> [!warning] `use` إلها معنيين
> `use App\Models\Student;` **فوق الملف** = استيراد Namespace. و`use HasApiTokens;` **داخل الكلاس** = إضافة Trait.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| "Class ترث من كلاسين؟" | **لا**، PHP تسمح `extends` واحد؛ للمشاركة نستخدم Traits |
| "عقد بدون تنفيذ" | **Interface** |
| "إضافة Methods جاهزة لكلاس" | **Trait** |

## Related Notes
- [[PHP Basics]] · [[Service Container and DI]] (Interfaces وDI)
- [[Controllers and Responses]] · تدريب: [[Foundations Practice]]
