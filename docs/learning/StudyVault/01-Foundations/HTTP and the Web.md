---
source_pdf: MASTER-REFERENCE.md#ch01
part: 01
keywords: http, request, response, status codes, client server
---

# HTTP والويب — Client/Server (★★★)

#foundations #http #concept

> **حالة الدراسة:** ✅ مطبق (CURRICULUM: الفصل 01)

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Client** | المتصفح أو Postman، اللي يرسل الطلب |
| **Server** | الجهاز اللي يشغّل PHP/Laravel |
| **HTTP Request** | طلب: Method + URL + Headers + Body |
| **HTTP Response** | رد: Status Code + Headers + Body |
| **URL** | عنوان المورد، مثل `/students/5` |

## HTTP Methods
| الطريقة | الاستخدام | مثال |
|---|---|---|
| GET | قراءة / فتح صفحة | `/students` |
| POST | إنشاء | إرسال طالب جديد |
| PUT/PATCH | تعديل | تحديث بيانات الطالب |
| DELETE | حذف | حذف طالب |

> [!warning] استثناء
> الـ HTML Forms تدعم بس GET وPOST. حتى نرسل PUT أو DELETE من Form نستخدم `@method('PUT')` (Method Spoofing) → [[Blade]].

## مسار الطلب
```
Browser ──► public/index.php ──► Laravel boot ──► Middleware ──► Route ──► Controller ──► DB/Service
   ▲                                                  │ (auth/authorize ممكن يوقفه)          │
   └──────────────────────── Response (HTML / JSON / Redirect / 403) ◄──────────────────────┘
```
المسار ممكن يخلص بوقت مبكر إذا فشل `auth` أو `authorize`.

## Status Codes
| Code | المعنى | متى نشوفه |
|---|---|---|
| **200** | OK | صفحة أو JSON رجعت بنجاح |
| **201** | Created | API أنشأت سجل |
| **204** | No Content | حذف بنجاح بلا Body |
| **302** | Redirect | بعد `store` أو تحويل الضيف لصفحة login |
| **401** | Unauthenticated | API بدون Token صالح |
| **403** | Forbidden | مسجّل دخول بس ما عنده صلاحية |
| **404** | Not Found | Route أو سجل غير موجود |
| **422** | Unprocessable | فشل Validation (شائع بالـ API) |
| **500** | Server Error | خطأ برمجي |

> [!important] 302 مو هو الصفحة النهائية
> المتصفح وPostman يتبعون الـ Redirect تلقائياً، فممكن تشوف **200** للصفحة الأخيرة (مثل login) رغم إن الطلب الأصلي انرفض → [[Sanctum]].

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| "مسجّل بس ما يملك السجل" | **403** |
| "الطالب رقم 999 ما موجود" | **404** |
| "بيانات Form غلط بالـ API" | **422** |
| "إخفاء زر التعديل يكفي؟" | **لا**، الرابط المباشر يبقى يشتغل → [[Policies and Gates]] |

## Related Notes
- [[Routing]] · [[Middleware]] · [[Controllers and Responses]]
- [[REST API and Resources]] · [[Exam Traps]]
- تدريب: [[Foundations Practice]]
