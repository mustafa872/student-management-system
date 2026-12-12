---
source_pdf: MASTER-REFERENCE.md#ch20, OUR-LEARNING-HISTORY.md#11
part: 20
keywords: authentication, auth middleware, ownership, hashing, verified
---

# Authentication وPassword Hashing وEmail Verification (★★★)

#auth-security #authentication #concept

> **حالة الدراسة:** ✅ auth وownership · ⬜ Email Verification بالتفصيل

## نظرة سريعة
| السؤال | المفهوم | الأداة |
|---|---|---|
| "**مَن** أنت؟" | **Authentication** | `auth` middleware، Login |
| "شنو **مسموح** لك تسوي؟" | **Authorization** | Policy / Gate → [[Policies and Gates]] |

## المستخدم الحالي
| الكود | يرجع |
|---|---|
| `$request->user()` | User Model أو `null` |
| `Auth::user()` / `auth()->user()` | نفس الشي |
| `Auth::id()` / `auth()->id()` | ID المستخدم أو `null` |
| `Auth::check()` | `true` إذا مسجّل |

## الملكية عند الإنشاء
```php
Route::middleware('auth')->group(function () {
    Route::resource('students', StudentController::class);
});

// store():
$validated = $request->validate([...]);
$validated['user_id'] = $request->user()->id;   // ✅ من السيرفر
Student::create($validated);
```
```
❌ <input type="hidden" name="user_id" value="1">   ← المستخدم يقدر يغيّره بـ DevTools
✅ $request->user()->id                             ← من الجلسة الموثقة
```

## Password Hashing
| | Hash | Encryption |
|---|---|---|
| الاتجاه | **أحادي** (ما يرجع) | قابل للفك بمفتاح |
| الدوال | `Hash::make()` / `Hash::check()` | `Crypt::encryptString()` / `decryptString()` |
| للباسوردات؟ | ✅ | ❌ |

```php
$hash = Hash::make($password);
Hash::check($entered, $hash);   // true / false
```

> [!tip] Starter Kits
> Breeze وأمثاله يجهزون Login والـ Sessions. لا تكتب نظام تسجيل دخول من الصفر بدون داعي.

## Email Verification
> [!warning] `verified` مو تلقائي
> مسار عليه `auth` بس يقبل مستخدم `email_verified_at = null`. لازم تضيف `verified` على المسارات اللي تريد تقيّدها، والـ User Model يطبّق `MustVerifyEmail`.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| ضيف يفتح صفحة محمية | **Redirect لـ login** |
| مصدر `user_id` عند الإنشاء | **`$request->user()->id`** |
| ممكن نرجّع الباسورد من الـ Hash؟ | **لا** |
| `auth` يضمن الملكية؟ | **لا** |

## Related Notes
- [[Middleware]] · [[Policies and Gates]] · [[Sanctum]] · [[Eloquent Models]]
- تدريب: [[Auth and Security Practice]]
