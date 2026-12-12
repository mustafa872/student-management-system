---
source_pdf: MASTER-REFERENCE.md#ch42-43, question-bank.md
part: 42-43
keywords: practice, project flow, comparisons, review
---

# تدريب المشروع والمراجعة الشاملة (10 أسئلة)

#practice #project-review

## Related Concepts
- [[Student Management Project]] · [[Confusing Pairs]] · [[Exam Traps]]

> [!hint]- الأنماط الأساسية (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | ترتيب `update()` | authorize → validate → save → redirect |
> | ID المستخدم مقابل المالك | `Auth::id()` / `$student->user_id` |
> | قائمة مقابل سجل | `viewAny` / `view` |
> | Collection مقابل Query | `courses` / `courses()` |

---

## Question 1 - viewAny مقابل view [recall]
> شنو الفرق بين `viewAny()` و`view()` بالـ Policy؟ وكل وحدة تحمي أي Action؟

> [!answer]- اعرض الجواب
> `viewAny(User)` للـ **قائمة** وتحمي `index`. و`view(User, Student)` لـ **سجل واحد** وتحمي `show`.

---

## Question 2 - Auth::id مقابل user_id [recall]
> شنو الفرق بين `Auth::id()` و`$student->user_id`؟

> [!answer]- اعرض الجواب
> `Auth::id()` هو ID **المستخدم الحالي**، و`$student->user_id` هو ID **مالك السجل**. الـ Policy تقارنهم.

---

## Question 3 - courses مقابل courses() [recall]
> شنو الفرق بين `$student->courses` و`$student->courses()`؟

> [!answer]- اعرض الجواب
> بدون أقواس: **Collection** النتائج المحمّلة. مع أقواس: **Relationship Query**، تقدر تضيف شروط أو تسوي `sync` و`attach`.

---

## Question 4 - attach مقابل sync [recall]
> شنو الفرق بين `attach(2)` و`sync([2])`؟

> [!answer]- اعرض الجواب
> `attach(2)` **يضيف** رابط والباقي يبقى. `sync([2])` يخلي الروابط **بالضبط** `[2]` ويشيل الباقي.

---

## Question 5 - with مقابل load [recall]
> متى تستخدم `with()` ومتى `load()`؟

> [!answer]- اعرض الجواب
> `with()` على الـ Query **قبل** الجلب. و`load()` على Model **موجود** بعد الجلب.

---

## Question 6 - غرفتك الحالية [recall]
> شنو نقطة الاستئناف الرسمية بمسار تعلمك؟ وشنو الخطوة التشخيصية التالية؟

> [!answer]- اعرض الجواب
> **الغرفة 16 — API & JSON**، وتطبيقها العملي جاري. الخطوة التالية: تفعيل `Accept: application/json` بـ Postman ثم فحص إعداد الـ Authorization، قبل أي تغيير بكود Laravel.

---

## Question 7 - مسار الإنشاء [application]
> رتّب خطوات `store()` المحمي من الطلب لحد الـ Redirect.

> [!answer]- اعرض الجواب
> Middleware `auth` ← `authorize('create')` إذا قررنا ← Validation ← `user_id = $request->user()->id` ← تخزين الصورة ← `Student::create` + العلاقات ← Redirect + Flash.

---

## Question 8 - Test Matrix [application]
> املأ النتيجة المتوقعة لـ `GET /students/5/edit` (الطالب يملكه المستخدم 1) لكل من: Guest، المستخدم 1، المستخدم 2، وID 999 غير موجود.

> [!answer]- اعرض الجواب
> Guest: **302 → login**. المستخدم 1: **200**. المستخدم 2: **403**. ID 999: **404**.

---

## Question 9 - مراجعة كود [analysis]
> حلّل الكود: `public function update(Request $r, Student $s) { $s->update($r->all()); $this->authorize('update', $s); return view('students.index'); }`. اذكر 3 مشاكل.

> [!answer]- اعرض الجواب
> 1) الحفظ **قبل** `authorize`، فالبيانات تنحفظ حتى لو انرفض. 2) `$r->all()` بدون Validation، فيصير Mass Assignment وممكن تزوير `user_id`. 3) `view()` بعد التعديل بدل `redirect()`، والـ Refresh يعيد الإرسال (وصفحة index ما عندها `$students`).

---

## Question 10 - ثلاث طبقات [analysis]
> قارن دور الطبقات الثلاث لحماية حذف طالب: `@can` بالـ Blade، `auth` middleware، `authorize('delete')` بالـ Controller. لو حذفنا وحدة، شنو يصير؟

> [!answer]- اعرض الجواب
> `@can` **تجربة مستخدم** بس، وحذفه يظهر الزر لغير المالك بس الحذف يبقى ممنوع. `auth` يمنع **الضيوف**، وحذفه يخلي الضيف يوصل للـ Controller (وممكن `authorize` يرفضه لأن ماكو مستخدم). `authorize` هو **الحماية الحقيقية**، وحذفه يخلي أي مستخدم مسجّل يحذف طلاب غيره.

---

> [!summary]- ملخص الأنماط (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | تجاوز الزر بالرابط | `authorize` بالـ Controller |
> | الحفظ قبل التفويض | ثغرة |
> | `all()` بدون Validation | Mass Assignment |
> | جدول المقارنات | [[Confusing Pairs]] |
