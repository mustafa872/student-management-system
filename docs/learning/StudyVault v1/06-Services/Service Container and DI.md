---
source_pdf: MASTER-REFERENCE.md#ch24, CURRICULUM.md#room-17
part: 24
keywords: service container, dependency injection, bind, singleton, interface
---

# Service Container وDependency Injection وContracts (★★★)

#services #container #concept

> **حالة الدراسة:** ⬜ الغرفة 17، لم تبدأ كغرفة متكاملة

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Service Container** | مدير ينشئ Objects ويوصّل تبعياتها تلقائياً |
| **Dependency Injection (DI)** | الكلاس **يستلم** اللي يحتاجه من برّا بدل ما ينشئه بنفسه |
| **Contract / Interface** | عقد يحدد شنو لازم يتنفّذ، بدون ربط بتطبيق واحد |
| **Binding** | قاعدة: "إذا أحد طلب X، أعطيه Y" |
| **Auto-resolution** | Laravel ينشئ كلاس عادي تلقائياً بدون binding |

## بدون DI مقابل مع DI
```php
// ❌ مربوط بتطبيق واحد
class StudentController {
    public function store() { $n = new LogStudentNotifier(); ... }
}

// ✅ DI: يستلم Interface
class StudentController {
    public function __construct(private StudentNotifier $notifier) {}
}
```

## ربط Interface بـ Implementation
```php
interface StudentNotifier { public function notify(int $studentId): void; }

class LogStudentNotifier implements StudentNotifier {
    public function notify(int $studentId): void {
        logger()->info('Student updated', ['student_id' => $studentId]);
    }
}

// AppServiceProvider::register()
$this->app->bind(StudentNotifier::class, LogStudentNotifier::class);
```
```
Controller يطلب StudentNotifier
        │
        ▼
Container: عندي binding؟ ──yes──► new LogStudentNotifier() ──► يحقنه بالـ constructor
```

## `bind` مقابل `singleton` مقابل `scoped`
| | `bind` | `singleton` | `scoped` |
|---|---|---|---|
| كل طلب للخدمة | **نسخة جديدة** | **نفس النسخة** طول التطبيق | نفس النسخة داخل Request/Job واحد |
| مثال | Service بدون حالة | اتصال، Client مكلف | بيانات خاصة بالطلب |

## وين يصير الحقن؟
- Constructor الـ Controller أو Job أو Listener.
- Method بالـ Controller: `public function index(Request $request, StudentService $service)`.
- يدوياً: `app(StudentNotifier::class)` أو `app()->make(...)`.

## ليش يهم؟
| الفائدة | مثال |
|---|---|
| تبديل التطبيق بسطر واحد | Log ← Email بتغيير الـ binding |
| الاختبار | تحقن نسخة Fake |
| فصل المسؤوليات | Controller ما يعرف تفاصيل الإرسال |

> [!warning] لا تبالغ
> CRUD بسيط **ما يحتاج** Interface لكل Class. استخدمه لما عندك أكثر من تطبيق محتمل أو تحتاج Fake بالاختبار → [[Architecture and SOLID]].

> [!tip] DI ≠ Facade
> DI يمرّر الخدمة بالـ constructor. الـ Facade يوصلها بصيغة Static. الاثنين يمرّون من الـ Container → [[Service Providers and Facades]].

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| كل مرة نسخة جديدة | **`bind`** |
| نسخة وحدة مشتركة | **`singleton`** |
| Controller يطلب Interface | لازم **binding** بالـ Provider |
| `new` بكل مكان مقابل binding | Binding = تغيير **بمكان واحد** |

## Related Notes
- [[Service Providers and Facades]] · [[PHP OOP]] · [[Architecture and SOLID]] · [[Testing]]
- تدريب: [[Services Practice]]
