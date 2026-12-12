---
source_pdf: MASTER-REFERENCE.md#ch34, session-log.md#2026-12-12, progress.md#room-16
part: 34
keywords: sanctum, personal access token, bearer, auth sanctum, install api
---

# API Authentication وSanctum (★★★)

#api-testing #sanctum #concept

> **حالة الدراسة:** 🟡 الإعداد اكتمل. أول Endpoint ما انعتمد نجاحه بعد

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Sanctum** | حزمة مصادقة لـ APIs وSPAs |
| **Personal Access Token** | سرّ يمثل المستخدم، ينرسل بالـ Header |
| **Bearer Token** | `Authorization: Bearer <token>` |
| `HasApiTokens` | Trait بالـ User يضيف `createToken()` و`tokens()` |
| `personal_access_tokens` | جدول التوكنات (ينحفظ **Hash** مو القيمة) |
| `auth:sanctum` | Middleware يتحقق من التوكن |

## خطوات الإعداد (اللي سويتها ✅)
```
1. php artisan install:api      ─► يثبت Sanctum + routes/api.php + migration
2. bootstrap/app.php            ─► ربط api routes
3. User: use HasApiTokens;
4. php artisan migrate          ─► جدول personal_access_tokens
5. Tinker: $user->createToken('postman')->plainTextToken
6. Route: GET /api/students  [auth:sanctum, not.blocked]
```
```php
$token = $user->createToken('postman', ['students:read'])->plainTextToken;
```
> [!danger] التوكن يظهر مرة وحدة
> `plainTextToken` يطلع **بس عند الإنشاء**. لا تحفظه بملفات التعلم ولا ترسله بالمحادثة.

## Cookie مقابل Bearer Token
| | Session Cookie | Bearer Token |
|---|---|---|
| مَن يستخدمه | المتصفح | Postman، Mobile، تطبيق ثاني |
| ينرسل تلقائياً؟ | نعم | لا، **يدوياً بالـ Header** |
| خطر CSRF | نعم | لا |
| الخطر الأساسي | سرقة الجلسة | تسريب التوكن |

## المشكلة الحالية: 200 بس Body = صفحة Login HTML
```
Postman: GET /api/students  (بدون Accept: application/json)
   │
   ▼
auth:sanctum: ما تعرّفت على المستخدم (توكن ناقص أو غلط؟)
   │ الطلب ما "يتوقع JSON" ─► Redirect 302 لـ /login
   ▼
Postman يتبع الـ Redirect تلقائياً ─► GET /login ─► 200 + HTML  ← هذا اللي شفته
```
> [!important] الـ 200 هنا مضلل
> الـ 200 مال صفحة **login**، مو مال `/api/students`. التشخيص المتفق عليه:
> 1. فعّل `Accept: application/json` بـ Headers.
> 2. أعد الطلب: إذا طلع **401 `Unauthenticated`**، المشكلة بالتوكن/Authorization.
> 3. افحص تبويب Authorization: النوع **Bearer Token**، والقيمة كاملة بدون مسافات.
> 4. **لا تغيّر كود Laravel** قبل نتيجة هذا الفحص.

## Authentication ≠ Ownership
```php
public function index(Request $request)
{
    $this->authorize('viewAny', Student::class);
    return StudentResource::collection(
        Student::where('user_id', $request->user()->id)->paginate(10)
    );
}
```
> [!warning] `auth:sanctum` وحده ما يكفي
> يثبت **مَن** أنت. للملكية لازم Policy على السجل + فلترة `user_id`.

## Token Abilities وإلغاء التوكن
```php
$request->user()->tokenCan('students:read');      // فحص صلاحية التوكن
$request->user()->currentAccessToken()->delete(); // Logout للتوكن الحالي
$user->tokens()->delete();                        // إلغاء كل التوكنات
```
انتهاء الصلاحية: `config/sanctum.php` → `expiration` (بالدقائق).

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| API بدون توكن + `Accept: application/json` | **401** |
| بدون `Accept` | **302 → login** (Postman يعرض 200 HTML) |
| مسجّل بالتوكن يعدّل طالب غيره | **403** (Policy) |
| وين يكون التوكن بالطلب؟ | **`Authorization: Bearer`** |

## Related Notes
- [[REST API and Resources]] · [[Authentication]] · [[Policies and Gates]] · [[Sessions and CSRF]]
- [[HTTP and the Web]] (302) · تدريب: [[API and Testing Practice]] · [[Exam Traps]]
