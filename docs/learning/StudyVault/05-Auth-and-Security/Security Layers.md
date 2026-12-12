---
source_pdf: MASTER-REFERENCE.md#ch22, error-log.md#preventive-notes
part: 22
keywords: security, least privilege, xss, sql injection, mass assignment
---

# Security — طبقات الحماية بتطبيق Laravel (★★★)

#auth-security #security #concept

> **حالة الدراسة:** 📘 / ⬜ (مطابقة كل Routes للـ Policy لسّه)

## الفكرة
الأمان **طبقات** مو دالة وحدة. مبدأ **Least Privilege**: كل مستخدم ياخذ أقل صلاحية يحتاجها.
```
Request ─► [auth] ─► [CSRF] ─► [Validation] ─► [Policy] ─► [Query Binding] ─► [Escape {{ }}] ─► Response
           هوية     مصدر Form   شكل البيانات   صلاحية       SQL آمن            HTML آمن
```

## جدول المخاطر
| الموضع | الخطر | الإجراء | الملاحظة |
|---|---|---|---|
| Routes | ضيف يوصل لصفحة خاصة | `auth` | [[Middleware]] |
| Controller | تغيير ID بالرابط | `authorize()` على السجل الحقيقي | [[Policies and Gates]] |
| Store | تزوير `user_id` | من `$request->user()->id` | [[Authentication]] |
| Mass Assignment | حقول غير متوقعة | `validated()` مو `all()` | [[Validation and Form Requests]] |
| Query | SQL Injection | Binding / Query Builder + Allowlist للأعمدة | [[Query Builder and Transactions]] |
| Blade | **XSS** | `{{ }}` وتجنّب `{!! !!}` | [[Blade]] |
| Form | CSRF | `@csrf` | [[Sessions and CSRF]] |
| Upload | ملفات خبيثة | `image`, `mimes`, `max`، والـ Disk الصحيح | [[File Storage]] |
| API | Token مسرّب | انتهاء صلاحية + إلغاء + abilities | [[Sanctum]] |
| Production | تسريب تفاصيل | `APP_DEBUG=false`، حماية `.env` | [[Deployment]] |

> [!important] 403 مو دليل كامل
> إذا `edit` يرجع 403 لغير المالك، هذا ما يعني إن `show` و`index` محميات. افحص **كل** Route.

> [!warning] `viewAny/view = true` مع `index`
> يعرض **كل** الطلاب لكل المستخدمين. إذا الخصوصية مطلوبة فلتر بـ `where('user_id', ...)`.

## Test Matrix (تمرين LAB-10)
| الدور ↓ / الفعل → | index | show | edit | update | delete |
|---|---|---|---|---|---|
| Guest | 302 login | 302 | 302 | 302 | 302 |
| Owner | 200 | 200 | 200 | 302 ✅ | 302 ✅ |
| Non-owner | حسب التصميم | 403 | 403 | 403 | 403 |
| Blocked | 403 | 403 | 403 | 403 | 403 |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| حماية واجهة مقابل حماية سيرفر | الواجهة **تخفي**، السيرفر **يمنع** |
| اسم مستخدم بيه `<script>` | `{{ }}` يهربه → ما ينفّذ |
| `orderBy` من Input المستخدم | **Allowlist** |

## Related Notes
- [[Policies and Gates]] · [[Policy before]] · [[Error Handling and Debugging]] · [[Deployment]]
- تدريب: [[Auth and Security Practice]] · [[Exam Traps]]
