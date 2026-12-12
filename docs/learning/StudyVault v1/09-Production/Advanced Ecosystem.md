---
source_pdf: MASTER-REFERENCE.md#ch41
part: 41
keywords: ecosystem, redis, horizon, telescope, passport
---

# Advanced Laravel Ecosystem — أدوات حسب الحاجة (★)

#production #ecosystem #concept

> **حالة الدراسة:** ⬜ خريطة مرجعية

## الخريطة
| الأداة | وظيفتها | متى تحتاجها |
|---|---|---|
| **Redis** | Backend للـ Cache والـ Queue | ارتفاع الحمل |
| **Horizon** | مراقبة Redis Queues | Queues كثيفة |
| **Telescope** | Debug: Queries، Requests، Jobs | تشخيص محلي |
| **Pulse** | مراقبة أداء بالإنتاج | تحسين الأداء |
| **Reverb** / Broadcasting | تحديثات فورية (WebSockets) | لوحة حية |
| **Scout** | بحث نصي متخصص | بيانات كبيرة |
| **Pennant** | Feature Flags | تفعيل ميزات تدريجياً |
| **Socialite** | Login بـ Google/GitHub | حسابات طرف ثالث |
| **Passport** | OAuth2 Server كامل | تفويض API معقد لتطبيقات ثانية |
| **Cashier** | اشتراكات ومدفوعات | تطبيق تجاري |
| **Octane** | خادم تطبيقات عالي الأداء | **بعد** القياس والحاجة |
| **Dusk** | اختبار متصفح حقيقي | تدفقات UI معقدة |
| **Pint** | تنسيق كود PHP | توحيد الـ Style |

## Sanctum مقابل Passport
| | Sanctum | Passport |
|---|---|---|
| مناسب لـ | API لتطبيقك، SPA، Mobile | **OAuth2** لتطبيقات طرف ثالث |
| التعقيد | بسيط | أعقد |
| بمشروعك | ✅ → [[Sanctum]] | ما تحتاجه حالياً |

> [!important] طريقة التعلم الصحيحة
> لا تبدأ بـ Octane قبل ما تثبّت Controllers وPolicies وTests. ولا تضيف Package لأنه مشهور. اقرأ الهدف والمتطلبات والكلفة التشغيلية أولاً.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| Login بـ Google | **Socialite** |
| مراقبة Queues على Redis | **Horizon** |
| Debug محلي للـ Queries | **Telescope** |
| تطبيقات خارجية تطلب صلاحية من مستخدميك | **Passport** (OAuth2) |

## Related Notes
- [[Sanctum]] · [[Jobs and Queues]] · [[Cache and Rate Limiting]] · [[Deployment]]
- تدريب: [[Production Practice]]
