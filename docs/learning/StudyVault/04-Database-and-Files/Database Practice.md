---
source_pdf: question-bank.md#C-D, MASTER-REFERENCE.md#ch14-19, progress.md#room-14
part: 14-19
keywords: practice, migrations, query builder, eloquent, relationships, storage
---

# تدريب قواعد البيانات والملفات (10 أسئلة)

#practice #database

## Related Concepts
- [[Migrations]] · [[Query Builder and Transactions]] · [[Eloquent Models]] · [[Eloquent Relationships]]
- [[Eager Loading and Performance]] · [[File Storage]]

> [!hint]- الأنماط الأساسية (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | فلترة بعد التجميع | `having` |
> | العلاقة قبل الجلب / بعده | `with` / `load` |
> | طالب ↔ دورات | `belongsToMany` + Pivot |
> | عدة عمليات سوية | `DB::transaction` |

---

## Question 1 - find مقابل findOrFail [recall]
> شنو الفرق بين `Student::find(99)` و`Student::findOrFail(99)` إذا ID ما موجود؟

> [!answer]- اعرض الجواب
> `find` يرجع **null**. `findOrFail` يطلّع Exception يتحول لـ **404**.

---

## Question 2 - العلاقات [recall]
> طالبة عندها بطاقة وحدة وثلاث كتب. شنو علاقات `Student`؟

> [!answer]- اعرض الجواب
> `hasOne(Card::class)` و`hasMany(Book::class)`.

---

## Question 3 - sync([]) [recall]
> شنو تسوي `$student->courses()->sync([])`؟ هل تحذف الدورات نفسها؟

> [!answer]- اعرض الجواب
> تفصل **كل روابط** الطالب بجدول الـ Pivot. الدورات تبقى بجدول `courses`.

---

## Question 4 - where مقابل having [recall]
> شنو الفرق بين `WHERE` و`HAVING`؟

> [!answer]- اعرض الجواب
> `WHERE` يفلتر **الصفوف قبل** التجميع. `HAVING` يفلتر **المجموعات بعد** `GROUP BY`، ويقدر يستخدم `COUNT` و`AVG`.

---

## Question 5 - delete والصورة [recall]
> بعد `$student->delete()`، هل الصورة تنحذف من `storage/app/public`؟

> [!answer]- اعرض الجواب
> **لا**. يحذف سجل DB بس. لازم `Storage::disk('public')->delete($student->image)` بشكل منفصل.

---

## Question 6 - migrate:fresh [recall]
> شنو الفرق بين `migrate` و`migrate:fresh`؟

> [!answer]- اعرض الجواب
> `migrate` ينفّذ الـ Migrations الجديدة بس. `migrate:fresh` **يحذف كل الجداول** ويعيد بناءها، وتروح كل البيانات.

---

## Question 7 - إحصائيات [application]
> اكتب فكرة استعلام: عدد الطلاب ومتوسط أعمارهم لكل مرحلة، للمستخدم الحالي بس، والمراحل اللي بيها أكثر من طالب واحد.

> [!answer]- اعرض الجواب
> `DB::table('students')->where('user_id', auth()->id())->select('stage', DB::raw('COUNT(*) as total'), DB::raw('AVG(age) as avg_age'))->groupBy('stage')->having('total', '>', 1)->get();`

---

## Question 8 - N+1 [application]
> جدول طلاب يعرض اسم المالك لكل طالب. اشرح المشكلة واكتب الحل.

> [!answer]- اعرض الجواب
> بدون Eager Loading: استعلام للطلاب + استعلام لكل طالب (1+N). الحل: `Student::with('user')->paginate(5)`، فيصيرون استعلامين بس.

---

## Question 9 - clone [analysis]
> `$base = Student::where('user_id', 1); $a = $base->count(); $b = $base->where('age','>=',18)->get(); $c = $base->avg('age');`
> حلّل شنو الغلط بـ `$c`.

> [!answer]- اعرض الجواب
> `$base->where(...)` عدّلت نفس الكائن، فصار `$c` متوسط **البالغين بس** مو كل الطلاب. الحل: `(clone $base)` لكل استعلام.

---

## Question 10 - تحديث الصورة [analysis]
> قارن ترتيبين: (أ) احذف القديمة ← خزّن الجديدة ← حدّث DB. (ب) خزّن الجديدة ← حدّث DB ← احذف القديمة. أيهم أأمن وليش؟

> [!answer]- اعرض الجواب
> **(ب)**. بـ (أ)، إذا فشل التخزين أو التحديث تضيع الصورة القديمة والطالب يبقى بلا صورة. بـ (ب) القديمة تبقى لحد ما ينجح كل شي، وإذا فشل DB تحذف الجديدة حتى ما يبقى ملف يتيم. والـ Transaction ما يحمي الملفات.

---

> [!summary]- ملخص الأنماط (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | عدد الكتب بس | `withCount('books')` |
> | نفس الأساس لعدة استعلامات | `clone` |
> | الصور ما تظهر | `storage:link` |
> | `cascadeOnDelete` | حذف المستخدم يحذف طلابه |
