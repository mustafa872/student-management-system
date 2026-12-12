---
source_pdf: MASTER-REFERENCE.md#ch12, quick-reference.md#Validation
part: 12
keywords: validation, form request, unique ignore, validated, rules
---

# Validation وForm Request (★★★)

#views-forms #validation #concept

> **حالة الدراسة:** ✅ Validation · ⬜ Form Request (مستقبلي)

## نظرة سريعة: القواعد
| القاعدة | المعنى |
|---|---|
| `required` | لازم موجودة ومو فارغة |
| `nullable` | الغياب أو `null` مقبول |
| `string` / `integer` / `email` | نوع القيمة |
| `min:3` / `max:255` | للنص: عدد أحرف · للرقم: القيمة · للملف: KB |
| `between:1,100` | بين حدّين |
| `in:First,Second` أو `Rule::in([...])` | ضمن قائمة |
| `unique:students,email` | ما مكرر بالجدول |
| `image` / `max:2048` | صورة، وأقصى حجم 2MB |

## مثال التحديث (من مشروعك)
```php
$validated = $request->validate([
    'name'  => ['required', 'string', 'min:3', 'max:255'],
    'age'   => ['required', 'integer', 'between:1,100'],
    'stage' => ['required', Rule::in(['First','Second','Third','Fourth'])],
    'email' => ['required', 'email',
                Rule::unique('students', 'email')->ignore($student->id)],
    'image' => ['nullable', 'image', 'max:2048'],
]);
```
> [!important] `ignore($student->id)`
> بالتحديث، الطالب يحتفظ ببريده نفسه. بدون `ignore` تطلع رسالة "email مستخدم" على بريده هو. خذ الـ ID من **Route Model Binding** مو من Input المستخدم.

## شنو يصير عند الفشل؟
```
validate() فشل
   ├─ طلب Web ─► Redirect back + errors + old input ─► @error / old()
   └─ طلب API (Accept: application/json) ─► 422 JSON بالأخطاء
```

## `$request->all()` مقابل `validated()`
| | `all()` | `validated()` / ناتج `validate()` |
|---|---|---|
| يحتوي | **كل** اللي أرسله المستخدم | الحقول اللي عليها قواعد ونجحت بس |
| خطر | ممكن يحتوي `user_id` مزوّر | آمن نسبياً |

> [!danger] Mass Assignment
> `Student::create($request->all())` و`user_id` ضمن `$fillable` يعني المستخدم يقدر **يزوّر الملكية**. خذ `user_id` من `$request->user()->id` → [[Eloquent Models]].

## Form Request (مستقبلي)
```bash
php artisan make:request UpdateStudentRequest
```
```php
public function authorize(): bool
{
    return $this->user()?->can('update', $this->route('student')) ?? false;
}
public function rules(): array
{
    return ['name' => ['required', 'string', 'min:3']];
}
```
يجمع **التحقق + التفويض** بملف واحد ويخلي الـ Controller خفيف. إذا `authorize()` رجعت false → **403**.

> [!warning] Validation ≠ Authorization
> البريد ممكن يكون صحيح والمستخدم **مو** مالك السجل.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| تحديث بنفس البريد يرفض | أضف **`ignore($student->id)`** |
| فشل Validation بالـ API | **422** |
| `required` مقابل `nullable` | لازم موجود / مقبول غيابه |

## Related Notes
- [[Blade]] · [[Eloquent Models]] · [[Policies and Gates]] · [[File Storage]]
- تدريب: [[Views and Forms Practice]] · [[Exam Traps]]
