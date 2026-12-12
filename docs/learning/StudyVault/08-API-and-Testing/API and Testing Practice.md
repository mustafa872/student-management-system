---
source_pdf: MASTER-REFERENCE.md#ch33-36, session-log.md#2026-12-12, PRACTICE-LABS.md#LAB-07-08
part: 33-36
keywords: practice, rest api, sanctum, testing, factories
---

# تدريب API والاختبارات (10 أسئلة)

#practice #api-testing

## Related Concepts
- [[REST API and Resources]] · [[Sanctum]] · [[Testing]] · [[Factories and Seeders]]

> [!hint]- الأنماط الأساسية (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | إنشاء ناجح | 201 |
> | بدون توكن (JSON) | 401 |
> | Header الـ JSON | `Accept: application/json` |
> | شكل الرد | API Resource |

---

## Question 1 - Web مقابل API [recall]
> اذكر 3 فروق بين `routes/web.php` و`routes/api.php`.

> [!answer]- اعرض الجواب
> الـ API يرد **JSON** مو HTML، ويصادق بـ **Token** مو Session (فما يحتاج CSRF)، ومساراته عليها البادئة **`/api`**. وفشل الـ Validation بيه يرجع 422 JSON.

---

## Question 2 - Status codes بالـ REST [recall]
> شنو الـ Status المناسب لكل من: إنشاء ناجح، حذف ناجح، طالب غير موجود، بيانات غير صالحة؟

> [!answer]- اعرض الجواب
> **201** و**204** و**404** و**422**.

---

## Question 3 - API Resource [recall]
> شنو فائدة `StudentResource`؟ وهل يضيف Authorization؟

> [!answer]- اعرض الجواب
> يحدد **الحقول اللي تظهر** بالـ JSON، فما يكشف حقول داخلية مثل `user_id`. **ما يضيف** Authorization.

---

## Question 4 - plainTextToken [recall]
> متى تقدر تشوف قيمة الـ Token الكاملة؟ وشنو ينحفظ بالـ DB؟

> [!answer]- اعرض الجواب
> **مرة وحدة بس** عند `createToken()->plainTextToken`. الـ DB يحفظ **Hash** للتوكن بجدول `personal_access_tokens`.

---

## Question 5 - assertForbidden [recall]
> شنو الفرق بين `assertForbidden()` و`assertNotFound()`؟

> [!answer]- اعرض الجواب
> `assertForbidden` يتوقع **403** (ممنوع)، و`assertNotFound` يتوقع **404** (غير موجود).

---

## Question 6 - make مقابل create [recall]
> شنو الفرق بين `Student::factory()->make()` و`->create()`؟

> [!answer]- اعرض الجواب
> `make` ينشئ Model **بالذاكرة** بدون حفظ. `create` يحفظه بالـ DB.

---

## Question 7 - index API [application]
> اكتب فكرة `index()` بالـ API تتحقق من `viewAny`، وترجع طلاب المستخدم الحالي بس، بـ JSON مع Pagination.

> [!answer]- اعرض الجواب
> `$this->authorize('viewAny', Student::class);` ثم `return StudentResource::collection(Student::where('user_id', $request->user()->id)->paginate(10));`

---

## Question 8 - Feature Test [application]
> اكتب بالكلمات (Arrange/Act/Assert) اختبار يمنع غير المالك من حذف طالب.

> [!answer]- اعرض الجواب
> **Arrange**: مستخدمين + طالب للأول بـ Factory. **Act**: `actingAs($other)->delete(route('students.destroy', $student))`. **Assert**: `assertForbidden()` + `assertDatabaseHas('students', ['id' => $student->id])`.

---

## Question 9 - 200 مع HTML [analysis]
> بـ Postman، `GET /api/students` مع Bearer Token رجع **200** بس الـ Body صفحة Login HTML. حلّل شنو صار فعلياً، وشنو أول خطوة تشخيص.

> [!answer]- اعرض الجواب
> `auth:sanctum` ما تعرّف على المستخدم. ولأن الطلب ما بيه `Accept: application/json`، Laravel رجّع **302 → /login**، وPostman تبع الـ Redirect، فالـ 200 هو مال صفحة login. أول خطوة: فعّل `Accept: application/json`. إذا طلع **401**، افحص قيمة التوكن ونوع الـ Authorization (Bearer). وما نغيّر كود Laravel قبل هذا الفحص.

---

## Question 10 - auth:sanctum والملكية [analysis]
> زميلك يقول: "`auth:sanctum` يكفي لحماية `PATCH /api/students/5`". حلّل الخطأ.

> [!answer]- اعرض الجواب
> `auth:sanctum` يثبت **الهوية** بس. أي مستخدم عنده توكن صالح يقدر يعدّل طالب غيره إذا ماكو `$this->authorize('update', $student)`. لازم Policy على السجل، وممكن كمان فحص Token Abilities.

---

> [!summary]- ملخص الأنماط (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | `apiResource` | بدون create/edit |
> | `getJson` بالاختبار | يضيف Accept تلقائياً |
> | `RefreshDatabase` | قاعدة اختبار منفصلة |
> | `for($user)` | Factory لمالك محدد |
