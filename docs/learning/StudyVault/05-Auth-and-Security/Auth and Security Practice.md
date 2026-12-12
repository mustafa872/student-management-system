---
source_pdf: question-bank.md#E-F, MASTER-REFERENCE.md#ch20-23, PRACTICE-LABS.md#LAB-06
part: 20-23
keywords: practice, authentication, policies, before, security
---

# تدريب الهوية والأمان (10 أسئلة)

#practice #auth-security

## Related Concepts
- [[Authentication]] · [[Policies and Gates]] · [[Policy before]] · [[Security Layers]] · [[Error Handling and Debugging]]

> [!hint]- الأنماط الأساسية (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | فحص بدون إيقاف | `allows()` |
> | فرض القرار | `authorize()` → 403 |
> | `null` بـ `before` | كمّل للـ Ability |
> | مصدر `user_id` | `$request->user()->id` |

---

## Question 1 - Gate::allows [recall]
> `$student->user_id = 1`، و`$user->id = 2`، و`update()` تقارن بـ `===`. شنو قيمة `Gate::forUser($user)->allows('update', $student)`؟

> [!answer]- اعرض الجواب
> **false**.

---

## Question 2 - allows و403 [recall]
> `allows()` رجعت false. هل انرسل HTTP 403؟ ومتى يظهر 403 عادةً؟

> [!answer]- اعرض الجواب
> لا. `allows` ترجع Boolean بس. الـ 403 يظهر لما **نفرض** القرار بـ `authorize()` أو `Gate::authorize()`.

---

## Question 3 - true/false/null [recall]
> فسّر الفرق بين `return true` و`false` و`null` داخل `StudentPolicy::before()`.

> [!answer]- اعرض الجواب
> `true` سماح مباشر، و`false` رفض مباشر، و`null` ما قررت فيكمل لدالة الـ Ability (`update`, `delete`...).

---

## Question 4 - Gate::before مقابل Policy::before [recall]
> شنو الفرق بالنطاق بين `Gate::before()` و`StudentPolicy::before()`؟

> [!answer]- اعرض الجواب
> `Gate::before` عام على **كل** فحوصات التطبيق (يتسجل بـ `boot()`). `Policy::before` خاص بالـ Policy مالته بس.

---

## Question 5 - Hash [recall]
> ممكن نرجّع الباسورد الأصلي من `Hash::make()`؟ شلون نتحقق منه؟

> [!answer]- اعرض الجواب
> لا، الـ Hash **أحادي الاتجاه**. نتحقق بـ `Hash::check($entered, $storedHash)`.

---

## Question 6 - Ability بدون Method [recall]
> Policy بيها `before()` بس ما بيها Method اسمها `export`. هل `before()` تنفّذ لـ `export`؟

> [!answer]- اعرض الجواب
> **لا**. حسب Laravel 12، `Policy::before()` ما تنستدعى إذا ماكو Method بنفس اسم الـ Ability.

---

## Question 7 - حماية رابط مباشر [application]
> شخص يفتح `/students/5/edit` لطالب يملكه المستخدم 1. شنو نقطتا الحماية؟ وأيهم الحقيقية؟

> [!answer]- اعرض الجواب
> `@can` يخفي الرابط بالواجهة، و`$this->authorize('update', $student)` بالـ Controller هو **الحماية الحقيقية**، وهو اللي يرجع 403.

---

## Question 8 - ترتيب before [application]
> قررنا إن الحظر يسبق صلاحية المشرف. اكتب ترتيب الشرطين بـ `before()`.

> [!answer]- اعرض الجواب
> `if ($user->is_blocked) return false;` أولاً، ثم `if ($user->is_admin) return true;`، ثم `return null;`.

---

## Question 9 - admin + blocked [analysis]
> بالكود اللي يفحص `is_admin` **أولاً**، مستخدم `is_admin=true` و`is_blocked=true`. شنو يصير؟ وهل يوصل للشرط الثاني؟ حلّل الخطر.

> [!answer]- اعرض الجواب
> يرجع `true` من الشرط الأول ويُسمح له، و**ما يوصل** لشرط الحظر. يعني المشرف المحظور يبقى يقدر يسوي كل شي، وهذا ثغرة إذا الحظر لازم يغلب.

---

## Question 10 - save قبل authorize [analysis]
> هل يصح كتابة `$student->save()` قبل `authorize('update', $student)`؟ وشنو علاقة هذا بـ Abilities المستقلة؟

> [!answer]- اعرض الجواب
> لا. البيانات **تنحفظ** قبل ما الرفض يوقف الطلب. التفويض أول خطوة دائماً. وكل فعل يفحص Ability مالته: `update=true` ما يعني إن `delete` مسموح.

---

> [!summary]- ملخص الأنماط (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | `@can` وحده | مو حماية |
> | ترتيب Controller | authorize → validate → save |
> | الحظر يغلب | blocked أولاً |
> | 403 لغير المالك | **سلوك صحيح** |
