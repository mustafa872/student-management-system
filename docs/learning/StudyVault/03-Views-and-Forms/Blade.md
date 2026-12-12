---
source_pdf: MASTER-REFERENCE.md#ch11, error-log.md#ERR-010
part: 11
keywords: blade, layout, component, slot, escaping
---

# Blade — القوالب والـ Layouts والـ Components (★★★)

#views-forms #blade #concept

> **حالة الدراسة:** ✅

## نظرة سريعة
| الصيغة | الوظيفة |
|---|---|
| `{{ $x }}` | طباعة **مع Escape** (آمن من XSS) |
| `{!! $x !!}` | طباعة HTML **بدون** Escape (خطر مع مدخلات المستخدم) |
| `@if / @foreach / @forelse ... @empty` | شروط وتكرار |
| `@csrf` | Token حماية الـ Form → [[Sessions and CSRF]] |
| `@method('PUT')` | Method Spoofing |
| `@error('name') {{ $message }} @enderror` | رسالة Validation |
| `old('name')` | القيمة السابقة بعد فشل Validation |
| `@can('update', $student)` | إخفاء/إظهار بالواجهة بس |
| `{{ $students->links() }}` | روابط Pagination |
| `@vite([...])` | تحميل CSS/JS → [[Frontend and Vite]] |

## نمطين للـ Layout، لا تخلطهم
| | Component Layout | Inheritance Layout |
|---|---|---|
| بالـ View | `<x-app-layout> ... </x-app-layout>` | `@extends('layouts.app')` |
| المحتوى | `{{ $slot }}` و`<x-slot name="header">` | `@section('content')` + `@yield('content')` |

> [!danger] خطأ ERR-010 بمشروعك
> Layout بيه `{{ $slot }}` استدعيته بـ `@extends` فطلع **`Undefined variable $slot`**. الحل: **اختار نمط واحد** وخليه ثابت.

## مثال
```blade
<x-app-layout>
    <x-slot name="header"><h2>Students</h2></x-slot>
    @forelse ($students as $student)
        <div>{{ $student->name }}</div>
        @can('update', $student)
            <a href="{{ route('students.edit', $student) }}">Edit</a>
        @endcan
    @empty
        <p>No students</p>
    @endforelse
    {{ $students->links() }}
</x-app-layout>
```

## Form تحديث
```blade
<form method="POST" action="{{ route('students.update', $student) }}">
    @csrf
    @method('PUT')
    <input name="name" value="{{ old('name', $student->name) }}">
    @error('name') <small>{{ $message }}</small> @enderror
</form>
```
`old('name', $student->name)`: إذا فشلت Validation يرجع اللي كتبه المستخدم، وإلا القيمة الحالية.

> [!warning] `@can` مو حماية
> يخفي الزر بس. الرابط المباشر يبقى يشتغل إذا الـ Controller ما بيه `authorize` → [[Policies and Gates]].

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| اسم الطالب بيه `<b>` | `{{ }}` يعرضه **كنص** |
| `@csrf` مقابل `@method` | الأول **حماية**، الثاني **نوع الطلب** |
| `Undefined variable $slot` | **خلط** Component مع `@extends` |

## Related Notes
- [[Validation and Form Requests]] · [[Sessions and CSRF]] · [[Controllers and Responses]]
- [[Security Layers]] (XSS) · تدريب: [[Views and Forms Practice]] · [[Exam Traps]]
