---
source_pdf: MASTER-REFERENCE.md#ch19, OUR-LEARNING-HISTORY.md#9, PRACTICE-LABS.md#LAB-05
part: 19
keywords: file storage, public disk, storage link, upload, image cleanup
---

# File Storage ورفع الصور (★★★)

#database #file-storage #concept

> **حالة الدراسة:** ✅ الغرفة 13 مكتملة

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Disk** | مساحة تخزين منطقية (`local`, `public`, `s3`) |
| `public` disk | ملفات منشورة بـ `storage/app/public` |
| `storage:link` | رابط `public/storage` ← `storage/app/public` |
| `store('students', 'public')` | يحفظ باسم عشوائي آمن ويرجع المسار |

## الرفع
```php
$request->validate(['image' => ['nullable', 'image', 'max:2048']]);

if ($request->hasFile('image')) {
    $path = $request->file('image')->store('students', 'public');
    $student->update(['image' => $path]);   // students/abc123.jpg
}
```
```blade
@if ($student->image)
    <img src="{{ asset('storage/' . $student->image) }}" alt="Student image">
@endif
```
| | `asset('storage/'.$path)` | `Storage::url($path)` |
|---|---|---|
| يعتمد على | الرابط الرمزي `public/storage` | إعداد الـ Disk (يشتغل حتى مع S3) |

## الاستبدال: الترتيب الآمن
```
1. خزّن الصورة الجديدة ───► $newPath
2. حدّث الـ DB ───────────► image = $newPath
3. نجح؟ ──► احذف القديمة: Storage::disk('public')->delete($oldPath)
   فشل؟ ──► احذف الجديدة (لا تخلي ملف يتيم) والقديمة تبقى
```
> [!important] الملفات مو داخل Transaction
> `DB::transaction` ما يرجع ملف انرفع. فكّر بفشل كل خطوة → [[Query Builder and Transactions]].

## الحذف
```php
$this->authorize('delete', $student);
if ($student->image) {
    Storage::disk('public')->delete($student->image);
}
$student->delete();
```
> [!warning] `$student->delete()` ما يحذف الصورة
> يحذف سجل DB بس. حذف الملف عملية منفصلة.

> [!danger] ملفات حساسة
> وثائق الهوية **ما تنحط** بـ `public` disk. استخدم `local` وقدّمها عبر Route محمي.

## تشخيص
| المشكلة | افحص |
|---|---|
| الصورة ما تظهر | `php artisan storage:link` والمسار والـ Disk |
| ملف غير صورة انقبل | قاعدة `image` / `mimes:jpg,png` |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| الصور ما تظهر بالمتصفح | **`storage:link`** |
| تحديث صورة | خزّن الجديدة → DB → احذف القديمة |
| حذف طالب وصورته | **`Storage::delete` + `delete()`** |

## Related Notes
- [[Validation and Form Requests]] · [[Policies and Gates]] · [[Security Layers]]
- تدريب: [[Database Practice]] · [[Exam Traps]]
