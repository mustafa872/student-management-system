---
source_pdf: MASTER-REFERENCE.md#ch21, OUR-LEARNING-HISTORY.md#12, quick-reference.md#Policy
part: 21
keywords: policy, gate, authorize, can, abilities, 403
---

# Policies وGate وOwnership — الدرس المحوري (★★★)

#auth-security #policies #concept

> **حالة الدراسة:** ✅ الغرفة 12 مكتملة بالكامل (2026-12-11) · آخر تقييم 20/24

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Policy** | كلاس قواعد السماح لـ Model معيّن (`StudentPolicy`) |
| **Ability** | اسم الفعل: `viewAny`, `view`, `create`, `update`, `delete` |
| **Gate** | واجهة التحقق من القرار |
| القاعدة | الـ Policy **تقرر بس**، ما تحفظ ولا تعدّل |

## قاعدة الملكية
```php
public function update(User $user, Student $student): bool
{
    return $user->id === $student->user_id;
}
public function delete(User $user, Student $student): bool
{
    return $user->id === $student->user_id;
}
```

## Abilities
| Ability | يستقبل | يحمي |
|---|---|---|
| `viewAny(User $user)` | المستخدم بس | `index` (القائمة) |
| `view(User $user, Student $s)` | + السجل | `show` |
| `create(User $user)` | المستخدم بس | `create` / `store` |
| `update(User $user, Student $s)` | + السجل | `edit` / `update` |
| `delete(User $user, Student $s)` | + السجل | `destroy` |

> [!important] كل Ability مستقلة
> `update = true` و`delete = false` يعني المستخدم يعدّل بس **ما يحذف**. كل فعل ينفحص بالـ Ability مالته.

## ثلاث أدوات، ثلاث وظائف
| الأداة | ترجع | عند الرفض | الاستخدام |
|---|---|---|---|
| `Gate::forUser($u)->allows('update', $s)` | **Boolean** | `false`، ماكو 403 | فحص/تجربة بـ Tinker |
| `$this->authorize('update', $s)` / `Gate::authorize()` | ما ترجع شي | **AuthorizationException → 403** | **الحماية الحقيقية** بالـ Controller |
| `@can('update', $s)` | يعرض/يخفي HTML | يخفي العنصر | **واجهة بس** |

```
@can (Blade) ─► يخفي الزر         ← تجربة مستخدم
authorize()  ─► يوقف الطلب 403    ← أمان حقيقي
```

## الترتيب الصحيح بالـ Controller
```php
public function update(Request $request, Student $student)
{
    $this->authorize('update', $student);        // 1. أول شي
    $validated = $request->validate([...]);      // 2.
    $student->update($validated);                // 3.
    return redirect()->route('students.index');  // 4.
}
```
> [!danger] `save()` قبل `authorize()`
> البيانات تنحفظ **قبل** الرفض. التفويض دائماً بالبداية.

> [!warning] ERR-007
> `$this->authorize()` يحتاج Trait **`AuthorizesRequests`** بالـ Base Controller.

> [!tip] ERR-009: 403 مو عطل
> `This action is unauthorized` لغير المالك هو **سلوك حماية صحيح**.

## `false` مقابل 403
`allows()` رجعت `false` ≠ انرسل 403. الـ 403 يصير بس لما **نفرض** القرار (`authorize`).

## فحص بـ Tinker (بدون حذف)
```php
Gate::forUser(User::findOrFail(1))->allows('update', Student::findOrFail(5));
Gate::forUser(User::findOrFail(2))->allows('update', Student::findOrFail(5));
```

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| `user_id=1`, `$user->id=2`, `update` بـ `===` | **false** |
| إخفاء زر Delete يكفي؟ | **لا**، لازم `authorize` بالسيرفر |
| `allows()` = false، انرسل 403؟ | **لا** |
| حماية `/students/5/edit` | Policy بالـ Controller (+ `@can` للواجهة) |

## Related Notes
- [[Policy before]] · [[Authentication]] · [[Security Layers]] · [[Blade]]
- [[Sanctum]] (نفس الـ Policy بالـ API) · تدريب: [[Auth and Security Practice]] · [[Exam Traps]]
