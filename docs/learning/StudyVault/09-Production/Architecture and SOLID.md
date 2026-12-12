---
source_pdf: MASTER-REFERENCE.md#ch40
part: 40
keywords: architecture, solid, services, separation of concerns, dry
---

# Architecture وSOLID وأنماط التطبيق (★★)

#production #architecture #concept

> **حالة الدراسة:** ⬜

## الطبقات
```
HTTP Request
  ─► Middleware / Auth
  ─► Form Request       (Validation + authorize)
  ─► Controller         (تنسيق الطلب + Authorization)
  ─► Service            (منطق مركّب، عند الحاجة)
  ─► Eloquent / DB      (داخل Transaction إذا عدة عمليات)
  ─► Event / Job        (آثار لاحقة: بريد، Audit)
  ─► View / API Resource
```

## SOLID
| الحرف | المبدأ | بمشروعك |
|---|---|---|
| **S** | Single Responsibility: كل وحدة إلها مسؤولية وحدة | Controller ما يرسل بريد بنفسه |
| **O** | Open/Closed: مفتوح للإضافة، مغلق للتعديل | قناة إشعار جديدة بدون تعديل القديم |
| **L** | Liskov: أي تطبيق للـ Interface يشتغل بمكان الثاني | `LogNotifier` و`MailNotifier` |
| **I** | Interface Segregation: Interfaces صغيرة ومحددة | ما تجبر كلاس على Methods ما يحتاجها |
| **D** | Dependency Inversion: اعتمد على Interface مو كلاس | → [[Service Container and DI]] |

## مبادئ عامة
| المبدأ | المعنى |
|---|---|
| **DRY** | لا تكرر نفس المنطق |
| **KISS** | خلّ الحل بسيط |
| **Separation of Concerns** | Blade ما تتخذ قرارات أمان |

## مثال: تسجيل طالب مركّب
```
store()
  ├─ authorize + validate
  ├─ DB::transaction: create student + card + attach courses
  └─ event(StudentRegistered) ─► Listener (Queue): بريد + Audit
```
إذا هذا كله صار بـ `store()` بلا ترتيب، انقله لـ `StudentRegistrationService`.

> [!warning] لا تبالغ
> CRUD بسيط **ما يحتاج** Service وInterface وRepository. افصل لما تشوف **مكسب حقيقي**: تكرار، أو تعقيد، أو اختبار صعب.

> [!tip] الاستعلام بالـ Controller مو دائماً غلط
> يعتمد على التعقيد. `Student::paginate()` بالـ Controller تمام.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| منطق تسجيل طويل بالـ Controller | **Service** + Transaction + Event |
| الاعتماد على Interface | **Dependency Inversion** |
| Interface لكل كلاس CRUD؟ | **لا** |

## Related Notes
- [[Service Container and DI]] · [[Controllers and Responses]] · [[Events and Listeners]]
- [[Validation and Form Requests]] · تدريب: [[Production Practice]]
