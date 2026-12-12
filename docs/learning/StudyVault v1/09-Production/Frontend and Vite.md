---
source_pdf: MASTER-REFERENCE.md#ch37
part: 37
keywords: frontend, vite, bootstrap, livewire, inertia
---

# Frontend — Vite وBootstrap وLivewire/Inertia (★)

#production #frontend #concept

> **حالة الدراسة:** ✅ HTML وAssets وUI · ⬜ Livewire/Inertia

## نظرة سريعة
| الأداة | الوظيفة |
|---|---|
| **Vite** | يبني ملفات CSS/JS ويحدّث الصفحة فوراً بالتطوير |
| **Bootstrap** | مكتبة CSS وComponents جاهزة |
| **Tailwind** | Utility CSS (يجي مع Breeze) |
| **Livewire** | تفاعل ديناميكي بـ PHP بدون كتابة JS |
| **Inertia** | جسر بين Laravel وReact/Vue/Svelte |

## Vite
```blade
{{-- داخل الـ Layout --}}
@vite(['resources/css/app.css', 'resources/js/app.js'])
```
| الأمر | البيئة | النتيجة |
|---|---|---|
| `npm install` | مرة وحدة | يثبت `node_modules` |
| `npm run dev` | **تطوير** | يراقب التعديلات (لازم يبقى شغّال) |
| `npm run build` | **إنتاج** | ينتج Assets مضغوطة بـ `public/build` |

> [!warning] الصفحة بدون تنسيق
> إذا `npm run dev` مطفي وماكو `build`، الـ `@vite` ما يلقى الملفات وتطلع الصفحة بلا CSS، أو يطلع خطأ "Vite manifest not found".

> [!tip] بمشروعك
> عندك Breeze/Tailwind مع واجهات Bootstrap وIcons. انتبه لتضارب التنسيقات وتكرار مصادر الـ CSS.

## اختيار التقنية
```
Blade + Bootstrap (أتقنه أول) ─► تحتاج تفاعل أكثر؟
                                    ├─ تريد تبقى بـ PHP ─► Livewire
                                    └─ تريد React/Vue  ─► Inertia
```
> [!important] لا تعيد البناء بدون سبب
> ذكر تقنية جديدة مو سبب لإعادة بناء المشروع.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| `npm run build` ينشئ جداول؟ | **لا**، بس Assets |
| أثناء التطوير | **`npm run dev`** |
| قبل النشر | **`npm run build`** |

## Related Notes
- [[Blade]] · [[Deployment]] · [[Advanced Ecosystem]]
- تدريب: [[Production Practice]]
