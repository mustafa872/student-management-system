---
source_pdf: MASTER-REFERENCE.md#ch24-27, PRACTICE-LABS.md#LAB-09
part: 24-27
keywords: practice, container, di, facades, collections, cache
---

# تدريب الخدمات (10 أسئلة)

#practice #services

## Related Concepts
- [[Service Container and DI]] · [[Service Providers and Facades]] · [[Collections]] · [[Cache and Rate Limiting]]

> [!hint]- الأنماط الأساسية (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | نسخة جديدة / نفس النسخة | `bind` / `singleton` |
> | تسجيل / تهيئة | `register` / `boot` |
> | خزّن إذا ماكو | `Cache::remember` |
> | استخراج حقل | `pluck` |

---

## Question 1 - DI [recall]
> شنو معنى Dependency Injection بجملة؟

> [!answer]- اعرض الجواب
> الكلاس **يستلم** الكائنات اللي يحتاجها من برّا (عادةً بالـ constructor) بدل ما ينشئها بنفسه بـ `new`.

---

## Question 2 - bind مقابل singleton [recall]
> شنو الفرق بين `$this->app->bind()` و`$this->app->singleton()`؟

> [!answer]- اعرض الجواب
> `bind`: **نسخة جديدة** بكل طلب للخدمة. `singleton`: **نفس النسخة** طول عمر التطبيق.

---

## Question 3 - register مقابل boot [recall]
> وين تحط `$this->app->bind(...)`؟ ووين تحط `Gate::before(...)`؟

> [!answer]- اعرض الجواب
> الـ binding بـ `register()`. أما `Gate::before` وRateLimiter وأي شي يعتمد على خدمات ثانية فمكانها `boot()`.

---

## Question 4 - Facade [recall]
> هل `Cache::get()` دالة Static حقيقية؟

> [!answer]- اعرض الجواب
> لا. الـ Facade يجيب الخدمة من الـ Container وينادي الـ Method عليها، فتقدر تستبدلها بالاختبار.

---

## Question 5 - map مقابل filter [recall]
> شنو الفرق بين `map` و`filter` بالـ Collection؟

> [!answer]- اعرض الجواب
> `map` **يحوّل** كل عنصر (نفس العدد). `filter` **يختار** العناصر اللي تطابق الشرط (العدد ممكن يقل).

---

## Question 6 - remember / put / forget [recall]
> شنو الفرق بين `Cache::remember` و`put` و`forget`؟

> [!answer]- اعرض الجواب
> `remember`: يرجع المخزّن، وإذا ماكو ينفّذ ويخزّن. `put`: يخزّن مباشرة. `forget`: يحذف القيمة (Invalidation).

---

## Question 7 - ربط Interface [application]
> عندك `StudentNotifier` Interface وتطبيق `LogStudentNotifier`. اكتب الـ binding وشلون يستلمه الـ Controller.

> [!answer]- اعرض الجواب
> بـ `AppServiceProvider::register()`: `$this->app->bind(StudentNotifier::class, LogStudentNotifier::class);`. وبالـ Controller: `public function __construct(private StudentNotifier $notifier) {}`.

---

## Question 8 - Cache لعدد الطلاب [application]
> تريد تخزّن عدد طلاب **كل مستخدم** 5 دقائق، وتبطله عند إضافة طالب. اكتب الفكرة.

> [!answer]- اعرض الجواب
> `Cache::remember("students-count:user:{$id}", now()->addMinutes(5), fn () => Student::where('user_id', $id)->count());`، وبعد `store` تسوي `Cache::forget("students-count:user:{$id}")`. الـ Key لازم يكون خاص بكل مستخدم.

---

## Question 9 - Collection أم Query [analysis]
> قارن: `Student::all()->where('stage', 'First')` مقابل `Student::where('stage', 'First')->paginate(20)` لجدول بيه 50,000 طالب.

> [!answer]- اعرض الجواب
> الأولى تسحب **50 ألف صف للذاكرة** وتفلتر بـ PHP، فهي بطيئة وتستهلك ذاكرة. الثانية تفلتر **بالـ SQL** وتجيب 20 بس. الثانية أفضل بكثير.

---

## Question 10 - متى DI؟ [analysis]
> زميلك يريد Interface + Binding لكل عملية CRUD بسيطة. حلّل: متى DI مع Interface يفيد، ومتى يكون مبالغة؟

> [!answer]- اعرض الجواب
> يفيد لما عندك **أكثر من تطبيق محتمل** (Log ثم Email) أو تحتاج **Fake بالاختبار** أو خدمة خارجية. لـ CRUD بسيط يزيد ملفات بلا مكسب (ضد KISS).

---

> [!summary]- ملخص الأنماط (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | Cache مشترك بين المستخدمين | Key خاص بالمستخدم |
> | آلاف الصفوف | فلتر بالـ Query |
> | 429 | Rate limit |
> | DI ≠ Facade | طريقتين للوصول للخدمة |
