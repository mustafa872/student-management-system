---
source_pdf: MASTER-REFERENCE.md#ch10, OUR-LEARNING-HISTORY.md#6.3
part: 10
keywords: controller, request, response, redirect, view, json
---

# Controllers وRequest وResponses (★★★)

#laravel-core #controllers #concept

> **حالة الدراسة:** ✅

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Controller** | كلاس ينسّق معالجة الطلب |
| **Request** | البيانات الواردة (`$request->input()`, `$request->user()`) |
| **Response** | اللي يرجع: View أو Redirect أو JSON |

## مثال
```php
class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::query()->paginate(5);
        return view('students.index', compact('students'));
    }
}
```
- `Student::query()` يبدأ استعلام · `paginate(5)` يجيب صفحة من 5.
- `compact('students')` = `['students' => $students]`.

## أنواع Response
| الكود | النتيجة | متى |
|---|---|---|
| `return view('students.edit', ...)` | HTML مباشرة | عرض صفحة |
| `return redirect()->route('students.index')` | **302**، المتصفح يطلب رابط جديد | بعد الحفظ |
| `return back()->withErrors(...)` | يرجع للصفحة السابقة | فشل يدوي |
| `return response()->json([...], 201)` | JSON | API → [[REST API and Resources]] |

## نمط POST-Redirect-GET (PRG)
```
POST /students ─► store() يحفظ ─► redirect()->route('students.index')
                                        │ 302
                                        ▼
                              GET /students ─► index() ─► HTML
```
> [!important] ليش Redirect مو View بعد الحفظ؟
> إذا رجعت `view()` بعد POST، الـ Refresh (F5) **يعيد إرسال الـ Form** ويكرر الطالب. الـ Redirect يحوّل آخر طلب إلى GET.

## Controller خفيف
| الـ Controller مسؤول عن | ما لازم يسوي |
|---|---|
| استلام Request، Validation، Authorization | حسابات معقدة وطويلة |
| استدعاء Model أو Service | HTML أو SQL خام |
| إرجاع Response | منطق مكرر بعدة أماكن → [[Architecture and SOLID]] |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| `edit()` شنو تسوي؟ | **تعرض Form** التعديل |
| `update()` شنو تسوي؟ | **تحفظ** التعديل ثم Redirect |
| بعد `store` ناجح | **`redirect()->route(...)`** مع flash |

## Related Notes
- [[Routing]] · [[Blade]] · [[Validation and Form Requests]] · [[Sessions and CSRF]]
- تدريب: [[Laravel Core Practice]] · [[Exam Traps]]
