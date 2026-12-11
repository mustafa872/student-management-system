
@extends('layouts.app')

@section('title', 'لوحة إدارة النظام')
@section('page-title', 'لوحة الإدارة')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">لوحة تحكم المسؤول</h4>
    <p class="text-muted">
        هذه الصفحة متاحة للمسؤولين فقط.
    </p>
</div>

<div class="row g-3">

    <div class="col-md-6">
        <div class="stat-card">
            <h6>إجمالي الطلاب</h6>

            <h2 class="fw-bold">
                {{ $totalStudents }}
            </h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="stat-card">
            <h6>طلاب المرحلة الأولى</h6>

            <h2 class="fw-bold">
                {{ $firstStageStudents }}
            </h2>
        </div>
    </div>

</div>

@endsection
