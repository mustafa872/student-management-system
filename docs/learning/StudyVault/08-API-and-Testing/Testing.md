---
source_pdf: MASTER-REFERENCE.md#ch35, PRACTICE-LABS.md#LAB-07
part: 35
keywords: testing, feature test, unit test, assertions, actingAs
---

# Testing — Unit وFeature واختبار الصلاحيات (★★)

#api-testing #testing #concept

> **حالة الدراسة:** ⏭️ الغرفة 15 متجاوزة بطلب المتعلم. هنا للمرجع بس، ما راح نعيد فتحها كغرفة

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Unit Test** | يفحص وحدة معزولة (دالة، كلاس) |
| **Feature Test** | يفحص تدفق كامل: Route → Controller → DB → Policy |
| **Assertion** | توقّع: `assertForbidden()` |
| **Arrange / Act / Assert** | جهّز / نفّذ / تحقق |
| `RefreshDatabase` | يعزل بيانات كل اختبار |
| `actingAs($user)` | يسجّل دخول مستخدم داخل الاختبار |

## مثال: غير المالك ما يعدّل
```php
class StudentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_owner_cannot_edit_student(): void
    {
        // Arrange
        $owner   = User::factory()->create();
        $other   = User::factory()->create();
        $student = Student::factory()->for($owner)->create();

        // Act + Assert
        $this->actingAs($other)
             ->get(route('students.edit', $student))
             ->assertForbidden();
    }
}
```
```bash
php artisan make:test StudentAuthorizationTest
php artisan test --filter=StudentAuthorizationTest
```

## Assertions الشائعة
| Assertion | الحالة |
|---|---|
| `assertOk()` | 200 |
| `assertCreated()` | 201 |
| `assertRedirect('/login')` | 302 لعنوان معين |
| `assertForbidden()` | 403 |
| `assertNotFound()` | 404 |
| `assertUnprocessable()` | 422 |
| `assertJson([...])` / `assertJsonPath('data.0.id', 5)` | محتوى JSON |
| `assertDatabaseHas('students', [...])` | السجل موجود |
| `assertSessionHasErrors('name')` | خطأ Validation (Web) |

## مصفوفة الاختبار الضرورية
| الحالة | المتوقع |
|---|---|
| Guest | Redirect login |
| Owner | 200 |
| Non-owner | 403 |
| Student غير موجود | 404 |
| بيانات غلط | Errors / 422 |
| `store` | `user_id` = المستخدم الحالي |
| حذف ممنوع | السجل **يبقى** |

## API Test
```php
Sanctum::actingAs($user);
$this->getJson('/api/students')->assertOk()->assertJsonStructure(['data', 'links', 'meta']);
```
> [!tip] `getJson` تضيف `Accept: application/json` تلقائياً
> وهذا يحل بالاختبار نفس مشكلة Postman → [[Sanctum]].

> [!danger] قاعدة الاختبار
> `RefreshDatabase` **يمسح** البيانات. تأكد إن `phpunit.xml` يستخدم قاعدة منفصلة (مثل SQLite بالذاكرة) قبل التشغيل.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| `assertForbidden` مقابل `assertNotFound` | **403** / **404** |
| تسجيل دخول بالاختبار | **`actingAs`** |
| عزل البيانات | **`RefreshDatabase`** |

## Related Notes
- [[Factories and Seeders]] · [[Policies and Gates]] · [[Security Layers]] · [[Sanctum]]
- تدريب: [[API and Testing Practice]]
