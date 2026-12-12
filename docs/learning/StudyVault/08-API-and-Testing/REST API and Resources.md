---
source_pdf: MASTER-REFERENCE.md#ch33, session-log.md#2026-12-12, PRACTICE-LABS.md#LAB-08
part: 33
keywords: rest api, json, api resource, apiResource, status codes
---

# REST APIs وJSON وAPI Resources (★★★)

#api-testing #rest-api #concept

> **حالة الدراسة:** 🟡 الغرفة 16 جارية. الشرح النظري مكتمل، والتطبيق العملي مستمر

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **API** | واجهة تخلي تطبيق ثاني يوصل لبياناتك حسب عقد |
| **JSON** | صيغة تبادل بيانات: `{"id": 1, "name": "Ali"}` |
| **Endpoint** | Method + URL محدد: `GET /api/students` |
| **REST** | Resources + HTTP Methods + Status Codes منطقية |
| **API Resource** | كلاس يحدد **شنو يظهر** بالـ JSON |
| **Postman** | أداة ترسل HTTP Requests وتفحص الرد |

## Web App مقابل API
| | Web (`routes/web.php`) | API (`routes/api.php`) |
|---|---|---|
| الرد | HTML | JSON |
| المصادقة | Session + Cookie | Token (Bearer) |
| CSRF | نعم | لا |
| البادئة | — | `/api` تلقائياً |
| فشل Validation | Redirect + errors | **422** JSON |

## REST Endpoints
| العملية | URL | Method | الرد |
|---|---|---|---|
| قائمة | `/api/students` | GET | 200 |
| واحد | `/api/students/5` | GET | 200 / 404 |
| إنشاء | `/api/students` | POST | **201** / 422 |
| تعديل | `/api/students/5` | PUT/PATCH | 200 / 403 / 422 |
| حذف | `/api/students/5` | DELETE | **204** / 403 |

```php
Route::middleware(['auth:sanctum', 'not.blocked'])->group(function () {
    Route::apiResource('students', Api\StudentController::class);
});
```

## API Resource
```bash
php artisan make:resource StudentResource
```
```php
public function toArray(Request $request): array
{
    return [
        'id'    => $this->id,
        'name'  => $this->name,
        'stage' => $this->stage,
        // email, user_id, image ... ما تنكشف إلا إذا تريدها
    ];
}
```
```php
// واحد:
return new StudentResource($student);
// قائمة مع Pagination:
return StudentResource::collection(
    Student::where('user_id', $request->user()->id)->paginate(10)
);
```
```json
{
  "data":  [ { "id": 5, "name": "Ali", "stage": "First" } ],
  "links": { "first": "...", "next": "..." },
  "meta":  { "current_page": 1, "per_page": 10, "total": 23 }
}
```
> [!important] Resource ≠ Authorization
> الـ Resource يغيّر **شكل** البيانات بس. الصلاحية لازم بالـ Policy: `$this->authorize('view', $student)`.

> [!tip] إنشاء بـ 201
> `return (new StudentResource($student))->response()->setStatusCode(201);`

## Headers المهمة
| Header | ليش |
|---|---|
| `Accept: application/json` | يخلي Laravel يرجع **JSON** للأخطاء (401/422) بدل Redirect/HTML |
| `Authorization: Bearer <token>` | المصادقة → [[Sanctum]] |
| `Content-Type: application/json` | إذا ترسل Body بصيغة JSON |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| إخفاء `user_id` من الرد | **API Resource** |
| `apiResource` مقابل `resource` | بدون **create/edit** |
| إنشاء ناجح | **201** |
| حذف ناجح | **204** |

## Related Notes
- [[Sanctum]] · [[HTTP and the Web]] · [[Routing]] · [[Policies and Gates]] · [[Validation and Form Requests]]
- تدريب: [[API and Testing Practice]] · [[Exam Traps]]
