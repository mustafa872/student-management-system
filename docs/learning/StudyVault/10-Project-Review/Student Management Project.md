---
source_pdf: MASTER-REFERENCE.md#ch42, OUR-LEARNING-HISTORY.md#13, CURRICULUM.md
part: 42
keywords: project, data flow, protected create, protected update, quality checklist
---

# Student Management System — مخطط المشروع (★★★)

#project-review #project #concept

> **حالة الدراسة:** ✅ الأساس · ⬜ الاختبارات الآلية والنشر

## الهيكل المرجعي
```
app/Models/{Student, User, Card, Book, Course}.php
app/Http/Controllers/StudentController.php
app/Http/Controllers/Api/StudentController.php   ← الغرفة 16
app/Policies/StudentPolicy.php
resources/views/students/{index, create, edit, show}.blade.php
routes/web.php · routes/api.php
database/migrations/
```
> [!warning] تخطيط مرجعي
> هذا مو تأكيد إن كل الملفات بنفس الصيغة بجهازك. ارجع للملفات الحقيقية.

## مسار الإنشاء المحمي
```
1. GET  /students/create ─► Form
2. POST /students        ─► Middleware (auth)
3. Policy create (إذا قررنا)
4. Validation
5. user_id = $request->user()->id   ← مو من Request
6. تخزين الصورة (مع إدارة الفشل)
7. Student::create + العلاقات
8. Redirect + Flash
```

## مسار التعديل المحمي
```
GET /students/5/edit ─► Binding (404؟) ─► authorize('update') (403؟) ─► Form
PUT /students/5      ─► Binding ─► authorize('update') ─► validate ─► save ─► redirect
```

## مسار الحذف
`authorize('delete', $student)` ─► حذف الصورة ─► `$student->delete()` ─► Redirect

## مسار الـ API (جاري)
`GET /api/students` ─► `auth:sanctum` + `not.blocked` ─► `viewAny` ─► طلاب المستخدم ─► JSON + Pagination

## خريطة الغرف
| الغرفة | الموضوع | الحالة |
|---|---|---|
| 01–11 | PHP, MySQL, PDO, أساسيات Laravel | ✅ |
| 12 | Authorization | ✅ |
| 13 | File Storage | ✅ |
| 14 | Query Builder | ✅ (6/6) |
| 15 | Automated Testing | ⏭️ متجاوزة |
| **16** | **API & JSON** | 🟡 **جارية** |
| 17 | Service Container & DI | ⬜ |
| 18 | Events & Listeners | ⬜ |
| 19 | Jobs & Queues | ⬜ |
| 20 | Notifications & Mail | ⬜ |

## قائمة جودة المشروع
| البند | الملاحظة |
|---|---|
| Pagination | [[Eager Loading and Performance]] |
| Eager Loading | `with('user', 'card')` |
| Validation + Foreign Keys | [[Validation and Form Requests]] · [[Migrations]] |
| `user_id` من السيرفر | [[Authentication]] |
| Layout موحّد | [[Blade]] |
| Policy على كل Route | [[Security Layers]] |
| عدم استخدام بيانات إنتاج بالتجارب | [[Factories and Seeders]] |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| تجاوز زر Edit وفتح الرابط مباشرة | الحماية بـ **`authorize` بالـ Controller** |
| أول خطوة بـ `update()` | **`authorize`** |

## Related Notes
- [[Confusing Pairs]] · [[Policies and Gates]] · [[REST API and Resources]] · [[Sanctum]]
- تدريب: [[Project Review Practice]]
